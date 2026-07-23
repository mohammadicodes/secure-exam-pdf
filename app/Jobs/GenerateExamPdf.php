<?php

namespace App\Jobs;

use App\Contracts\PageRasterizer;
use App\Enums\DocumentStatus;
use App\Models\ExamDocument;
use App\Services\ExamJsonParser;
use App\Services\SecurePdfAssembler;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Throwable;

class GenerateExamPdf implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 300;
    public array $backoff = [10, 30, 90];

    public function __construct(public readonly string $documentId) {}

    public function handle(ExamJsonParser $parser, PageRasterizer $rasterizer, SecurePdfAssembler $assembler): void
    {
        $document = ExamDocument::query()->findOrFail($this->documentId);
        $document->update(['status' => DocumentStatus::Processing, 'error_message' => null]);
        $disk = Storage::disk(config('exams.disk'));
        $workingDirectory = storage_path('app/tmp/'.$document->id);
        File::ensureDirectoryExists($workingDirectory, 0700, true);
        $images = [];

        try {
            $exam = $parser->parse($disk->get($document->source_path));
            foreach ($exam->pages as $index => $page) {
                $html = Blade::render('documents.page', ['exam' => $exam, 'page' => $page, 'pageNumber' => $index + 1, 'pageCount' => count($exam->pages), 'fingerprint' => strtoupper(substr($document->fingerprint, 0, 16))]);
                $image = $workingDirectory.'/page-'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT).'.png';
                $rasterizer->render($html, $image);
                $images[] = $image;
            }

            $localPdf = $workingDirectory.'/document.pdf';
            $assembler->assemble($images, $localPdf, $exam->title, hash('sha256', config('app.key').$document->id));
            $outputPath = 'documents/'.$document->id.'/'.bin2hex(random_bytes(20)).'.pdf';
            $disk->put($outputPath, File::get($localPdf));
            $document->update(['title' => $exam->title, 'status' => DocumentStatus::Ready, 'output_path' => $outputPath, 'page_count' => count($images), 'completed_at' => now()]);
            if (! config('exams.retain_source')) {$disk->delete($document->source_path);}
        } finally {
            File::deleteDirectory($workingDirectory);
        }
    }

    public function failed(Throwable $exception): void
    {
        $document = ExamDocument::query()->find($this->documentId);
        if (! $document) {return;}
        $document->update(['status' => DocumentStatus::Failed, 'error_message' => mb_substr($exception->getMessage(), 0, 1000)]);
        if (! config('exams.retain_source')) {Storage::disk(config('exams.disk'))->delete($document->source_path);}
        File::deleteDirectory(storage_path('app/tmp/'.$document->id));
    }
}
