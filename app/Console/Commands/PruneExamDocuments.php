<?php

namespace App\Console\Commands;

use App\Models\ExamDocument;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class PruneExamDocuments extends Command
{
    protected $signature = 'exams:prune';
    protected $description = 'Delete expired exam documents';

    public function handle(): int
    {
        $disk = Storage::disk(config('exams.disk'));
        ExamDocument::query()->where('created_at', '<', now()->subHours(config('exams.retention_hours')))->chunkById(100, function ($documents) use ($disk): void {
            foreach ($documents as $document) {
                $disk->delete(array_filter([$document->source_path, $document->output_path]));
                $document->delete();
            }
        });
        return self::SUCCESS;
    }
}
