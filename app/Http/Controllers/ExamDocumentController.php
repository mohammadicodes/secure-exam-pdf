<?php

namespace App\Http\Controllers;

use App\Enums\DocumentStatus;
use App\Http\Requests\StoreExamDocumentRequest;
use App\Jobs\GenerateExamPdf;
use App\Models\ExamDocument;
use App\Services\ExamJsonParser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Throwable;

class ExamDocumentController extends Controller
{
    public function create(): View {return view('documents.create');}

    public function store(StoreExamDocumentRequest $request, ExamJsonParser $parser): RedirectResponse
    {
        $file = $request->file('document');
        $contents = $file->get();
        $exam = $parser->parse($contents);
        $fingerprint = hash('sha256', $contents.random_bytes(32));
        $sourcePath = 'sources/'.bin2hex(random_bytes(24)).'.json';
        $disk = Storage::disk(config('exams.disk'));
        $disk->put($sourcePath, $contents);
        try {
            $accessToken = bin2hex(random_bytes(32));
            $document = ExamDocument::query()->create(['title' => $exam->title, 'status' => DocumentStatus::Pending, 'source_path' => $sourcePath, 'fingerprint' => $fingerprint, 'access_token' => $accessToken]);
            GenerateExamPdf::dispatch($document->id);
        } catch (Throwable $exception) {
            $disk->delete($sourcePath);
            throw $exception;
        }
        return redirect()->route('documents.show', ['document' => $document, 'token' => $accessToken]);
    }

    public function show(Request $request, ExamDocument $document): View
    {
        $accessToken = (string) $request->query('token');
        abort_unless($accessToken !== '' && hash_equals($document->access_token, $accessToken), 404);
        $downloadUrl = $document->status === DocumentStatus::Ready ? URL::temporarySignedRoute('documents.download', now()->addMinutes(config('exams.download_ttl')), ['document' => $document, 'token' => $accessToken]) : null;
        return view('documents.show', compact('document', 'downloadUrl'));
    }

    public function download(Request $request, ExamDocument $document): Response
    {
        $accessToken = (string) $request->query('token');
        abort_unless($accessToken !== '' && hash_equals($document->access_token, $accessToken), 404);
        abort_unless($document->status === DocumentStatus::Ready && $document->output_path, 404);
        $disk = Storage::disk(config('exams.disk'));
        abort_unless($disk->exists($document->output_path), 404);
        return response($disk->get($document->output_path), 200, ['Content-Type' => 'application/pdf', 'Content-Disposition' => 'attachment; filename="exam-'.$document->id.'.pdf"', 'Cache-Control' => 'private, no-store, max-age=0', 'Pragma' => 'no-cache', 'X-Content-Type-Options' => 'nosniff']);
    }
}
