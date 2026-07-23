<?php

namespace App\Data;

final readonly class ExamData
{
    public function __construct(public string $title, public array $pages) {}
}
