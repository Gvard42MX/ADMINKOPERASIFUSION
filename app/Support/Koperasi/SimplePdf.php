<?php

namespace App\Support\Koperasi;

class SimplePdf
{
    public static function table(string $title, array $headers, array $rows, array $footers = []): string
    {
        if (class_exists(\Dompdf\Dompdf::class)) {
            $html = self::renderHtml($title, $headers, $rows, $footers);
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html, 'UTF-8');
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return $dompdf->output();
        }

        return self::buildFallbackPdf($title, $headers, $rows, $footers);
    }

    private static function renderHtml(string $title, array $headers, array $rows, array $footers): string
    {
        $html = '<!DOCTYPE html><html><head><meta charset="utf-8"><title>' . htmlspecialchars($title) . '</title>'
            . '<style>body{font-family:Arial,sans-serif;color:#1e293b;font-size:11px;margin:20px;}'
            . 'h1{text-align:center;font-size:18px;color:#0f172a;margin-bottom:20px;text-transform:uppercase;}'
            . 'table{width:100%;border-collapse:collapse;margin-bottom:20px;}'
            . 'th,td{border:1px solid #e2e8f0;padding:8px;text-align:left;}'
            . 'th{background-color:#f1f5f9;color:#475569;font-weight:bold;font-size:10px;text-transform:uppercase;}'
            . '.footer{margin-top:20px;padding-top:12px;border-top:2px solid #e2e8f0;font-size:10px;color:#64748b;}</style>'
            . '</head><body><h1>' . htmlspecialchars($title) . '</h1><table><thead><tr>';

        foreach ($headers as $header) {
            $html .= '<th>' . htmlspecialchars((string) $header) . '</th>';
        }
        $html .= '</tr></thead><tbody>';

        foreach ($rows as $row) {
            $html .= '<tr>';
            foreach ($row as $cell) {
                $html .= '<td>' . htmlspecialchars((string) $cell) . '</td>';
            }
            $html .= '</tr>';
        }

        $html .= '</tbody></table>';
        if (!empty($footers)) {
            $html .= '<div class="footer">';
            foreach ($footers as $footer) {
                $html .= '<div><strong>' . htmlspecialchars((string) $footer) . '</strong></div>';
            }
            $html .= '</div>';
        }
        $html .= '</body></html>';

        return $html;
    }

    private static function buildFallbackPdf(string $title, array $headers, array $rows, array $footers): string
    {
        $lines = [strtoupper($title), str_repeat('-', 75)];
        if (!empty($headers)) {
            $lines[] = implode(' | ', array_map(fn ($h) => (string) $h, $headers));
            $lines[] = str_repeat('-', 75);
        }
        foreach ($rows as $row) {
            $lines[] = implode(' | ', array_map(fn ($c) => (string) $c, $row));
        }
        if (!empty($footers)) {
            $lines[] = str_repeat('-', 75);
            foreach ($footers as $footer) {
                $lines[] = (string) $footer;
            }
        }

        $pages = array_chunk($lines, 44);
        if (empty($pages)) {
            $pages = [[$title]];
        }

        $objects = [];
        $pageObjectIds = [];
        $fontId = 3;
        $nextId = 4;

        foreach ($pages as $pageLines) {
            $contentId = $nextId++;
            $pageId = $nextId++;
            $pageObjectIds[] = $pageId;

            $stream = "BT\n/F1 9 Tf\n";
            $y = 795;
            foreach ($pageLines as $line) {
                $clean = preg_replace('/[^\x20-\x7E]/', ' ', substr($line, 0, 110));
                $escaped = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], (string) $clean);
                $stream .= sprintf("1 0 0 1 36 %.2F Tm (%s) Tj\n", $y, $escaped);
                $y -= 16;
            }
            $stream .= "ET";

            $objects[$contentId] = "<< /Length " . strlen($stream) . " >>\nstream\n{$stream}\nendstream";
            $objects[$pageId] = "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 {$fontId} 0 R >> >> /Contents {$contentId} 0 R >>";
        }

        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
        $objects[2] = "<< /Type /Pages /Kids [" . implode(' ', array_map(fn ($id) => "{$id} 0 R", $pageObjectIds)) . "] /Count " . count($pageObjectIds) . " >>";
        $objects[$fontId] = "<< /Type /Font /Subtype /Type1 /BaseFont /Courier >>";

        ksort($objects);
        $pdf = "%PDF-1.4\n";
        $offsets = [];
        $maxId = max(array_keys($objects));
        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= "{$id} 0 obj\n{$body}\nendobj\n";
        }
        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n0 " . ($maxId + 1) . "\n0000000000 65535 f \n";
        for ($i = 1; $i <= $maxId; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i] ?? 0);
        }
        $pdf .= "trailer\n<< /Size " . ($maxId + 1) . " /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }
}
