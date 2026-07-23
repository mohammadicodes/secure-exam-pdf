<?php

namespace App\Services;

use App\Contracts\PageRasterizer;
use RuntimeException;
use Spatie\Browsershot\Browsershot;

final class BrowserPageRasterizer implements PageRasterizer
{
    public function render(string $html, string $destination): void
    {
        $browser = Browsershot::html($html)
            ->windowSize(1240, 1754)
            ->deviceScaleFactor(config('exams.page_dpi') / 96)
            ->setScreenshotType('png')
            ->waitUntilNetworkIdle()
            ->timeout(60)
            ->setOption('args', ['--disable-dev-shm-usage', '--no-sandbox']);

        if (config('exams.chrome_path')) {$browser->setChromePath(config('exams.chrome_path'));}
        if (config('exams.node_path')) {$browser->setNodeBinary(config('exams.node_path'));}
        if (config('exams.npm_path')) {$browser->setNpmBinary(config('exams.npm_path'));}

        $browser->save($destination);

        if (! is_file($destination) || filesize($destination) < 1024) {
            throw new RuntimeException('Page rasterization produced an invalid image.');
        }
    }
}
