<?php

namespace App\Services;

use RuntimeException;
use TCPDF;

final class SecurePdfAssembler
{
    public function assemble(array $images, string $destination, string $title, string $ownerPassword): void
    {
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator(config('app.name'));
        $pdf->SetAuthor(config('app.name'));
        $pdf->SetTitle($title);
        $pdf->SetSubject('Rasterized examination document');
        $pdf->SetKeywords('');
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(0, 0, 0);
        $pdf->SetAutoPageBreak(false, 0);
        $permissions = config('exams.allow_print') ? ['print'] : [];
        $pdf->SetProtection($permissions, '', $ownerPassword, 3, null);

        foreach ($images as $image) {
            if (! is_file($image)) {throw new RuntimeException('A rendered page is missing.');}
            $pdf->AddPage();
            $pdf->Image($image, 0, 0, 210, 297, 'PNG', '', '', false, 300, '', false, false, 0, false, false, false);
        }

        $pdf->Output($destination, 'F');

        if (! is_file($destination) || filesize($destination) < 1024) {
            throw new RuntimeException('PDF assembly failed.');
        }
    }
}
