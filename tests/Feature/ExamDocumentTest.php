<?php

namespace Tests\Feature;

use App\Contracts\PageRasterizer;
use App\Enums\DocumentStatus;
use App\Jobs\GenerateExamPdf;
use App\Models\ExamDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExamDocumentTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_json_is_stored_privately_and_queued(): void
    {
        Storage::fake('local'); Queue::fake();
        $payload = json_encode(['title' => 'آزمون نمونه', 'pages' => [['questions' => [['text' => 'سوال اول؟', 'options' => ['الف', 'ب']]]]]], JSON_UNESCAPED_UNICODE);
        $response = $this->post(route('documents.store'), ['document' => UploadedFile::fake()->createWithContent('exam.json', $payload)]);
        $document = ExamDocument::query()->firstOrFail();
        $this->assertStringContainsString(route('documents.show', $document), $response->headers->get('Location'));
        Storage::disk('local')->assertExists($document->source_path);
        Queue::assertPushed(GenerateExamPdf::class, fn ($job) => $job->documentId === $document->id);
    }

    public function test_invalid_schema_is_rejected(): void
    {
        $this->post(route('documents.store'), ['document' => UploadedFile::fake()->createWithContent('exam.json', '{"pages":[]}')])->assertSessionHasErrors();
    }

    public function test_unsigned_download_is_rejected(): void
    {
        $document = ExamDocument::query()->create(['title' => 'Test', 'status' => DocumentStatus::Ready, 'source_path' => 'x', 'output_path' => 'x.pdf', 'fingerprint' => hash('sha256', 'x'), 'access_token' => bin2hex(random_bytes(32))]);
        $this->get(route('documents.download', $document))->assertForbidden();
    }
}
