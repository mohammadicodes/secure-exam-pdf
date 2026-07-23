<?php

namespace Tests\Unit;

use App\Services\ExamJsonParser;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ExamJsonParserTest extends TestCase
{
    public function test_parser_returns_normalized_data(): void
    {
        $exam = app(ExamJsonParser::class)->parse('{"title":" Sample ","pages":[{"questions":[{"text":"Question"}]}]}');
        $this->assertSame('Sample', $exam->title);
        $this->assertCount(1, $exam->pages);
    }

    public function test_parser_rejects_malformed_json(): void
    {
        $this->expectException(ValidationException::class);
        app(ExamJsonParser::class)->parse('{broken');
    }
}
