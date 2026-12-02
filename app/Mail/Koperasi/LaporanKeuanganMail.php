<?php

namespace App\Mail\Koperasi;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class LaporanKeuanganMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $periode;
    public string $pdfData;
    public string $namaFile;

    public function __construct(string $periode, string $pdfData, string $namaFile)
    {
        $this->periode = $periode;
        $this->pdfData = $pdfData;
        $this->namaFile = $namaFile;
    }

    public function build()
    {
        return $this->subject('Laporan Keuangan Koperasi - ' . $this->periode)
            ->view('emails.koperasi.laporan-keuangan')
            ->with([
                'periode' => $this->periode,
                'namaFile' => $this->namaFile,
            ])
            ->attachData($this->pdfData, $this->namaFile, [
                'mime' => 'application/pdf',
            ]);
    }
}
