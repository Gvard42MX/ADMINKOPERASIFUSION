<?php

namespace App\Mail\Koperasi;

use App\Models\Koperasi\Pinjaman;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NotifikasiTagihanPinjamanMail extends Mailable
{
    use Queueable, SerializesModels;

    public Pinjaman $pinjaman;
    public int $nominalCicilan;
    public int $cicilanKe;
    public ?string $catatan;

    public function __construct(Pinjaman $pinjaman, int $nominalCicilan, int $cicilanKe, ?string $catatan = null)
    {
        $this->pinjaman = $pinjaman;
        $this->nominalCicilan = $nominalCicilan;
        $this->cicilanKe = $cicilanKe;
        $this->catatan = $catatan;
    }

    public function build()
    {
        $loanId = 'PJ-' . str_pad((string) $this->pinjaman->id, 5, '0', STR_PAD_LEFT);

        return $this->subject("Pengingat Pembayaran Cicilan Ke-{$this->cicilanKe} ({$loanId}) - SOY YPIK PAM JAYA")
            ->view('emails.koperasi.notifikasi-tagihan')
            ->with([
                'pinjaman' => $this->pinjaman,
                'nominalCicilan' => $this->nominalCicilan,
                'cicilanKe' => $this->cicilanKe,
                'catatan' => $this->catatan,
                'loanId' => $loanId,
            ]);
    }
}
