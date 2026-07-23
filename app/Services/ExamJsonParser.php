<?php

namespace App\Services;

use App\Data\ExamData;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use JsonException;

final class ExamJsonParser
{
    public function parse(string $contents): ExamData
    {
        try {
            $data = json_decode($contents, true, 64, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            throw ValidationException::withMessages(['document' => 'فایل JSON معتبر نیست.']);
        }

        Validator::make($data, [
            'title' => ['required', 'string', 'max:150'],
            'pages' => ['required', 'array', 'min:1', 'max:'.config('exams.max_pages')],
            'pages.*.questions' => ['required', 'array', 'min:1', 'max:'.config('exams.max_questions_per_page')],
            'pages.*.questions.*.text' => ['required', 'string', 'max:2000'],
            'pages.*.questions.*.options' => ['nullable', 'array', 'max:10'],
            'pages.*.questions.*.options.*' => ['string', 'max:500'],
        ])->validate();

        return new ExamData(trim($data['title']), $data['pages']);
    }
}
