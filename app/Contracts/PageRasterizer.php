<?php

namespace App\Contracts;

interface PageRasterizer
{
    public function render(string $html, string $destination): void;
}
