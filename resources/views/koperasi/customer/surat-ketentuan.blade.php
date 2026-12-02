@extends('koperasi.customer.layouts.app')

@section('title', 'Surat Ketentuan Pinjaman')

@section('page-title', 'Surat Ketentuan Pinjaman')

@section('page-description', 'Baca dan setujui ketentuan pinjaman dari yayasan')

@section('member_content')
    <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; padding:25px; margin-bottom:25px;">
        <h2 style="font-size:18px; font-weight:700; color:#1F2937; margin:0 0 6px;">Ketentuan Pinjaman Yayasan</h2>
        <p style="color:#64748B; font-size:13px; margin:0;">
            Dokumen resmi berikut wajib dibaca dan disetujui sebelum Anda dapat mengajukan pinjaman.
        </p>

        @if($surat)
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:15px; margin-top:20px;">
                <div style="background:#F8FAFC; padding:16px; border-radius:12px; border:1px solid #F1F5F9;">
                    <span style="display:block; color:#64748B; font-size:12px; font-weight:600; margin-bottom:6px;">JUDUL DOKUMEN</span>
                    <strong style="font-size:14px; color:#1F2937;">{{ $surat->judul }}</strong>
                </div>
                <div style="background:#F8FAFC; padding:16px; border-radius:12px; border:1px solid #F1F5F9;">
                    <span style="display:block; color:#64748B; font-size:12px; font-weight:600; margin-bottom:6px;">NOMOR / VERSI</span>
                    <strong style="font-size:14px; color:#1F2937;">
                        {{ $surat->nomor_dokumen ?: '-' }}{{ $surat->versi ? ' / ' . $surat->versi : '' }}
                    </strong>
                </div>
                <div style="background:#F8FAFC; padding:16px; border-radius:12px; border:1px solid #F1F5F9;">
                    <span style="display:block; color:#64748B; font-size:12px; font-weight:600; margin-bottom:6px;">STATUS PERSETUJUAN</span>
                    @if($disetujui)
                        <strong style="font-size:14px; color:#047857;">Disetujui</strong>
                    @else
                        <strong style="font-size:14px; color:#D97706;">Belum Disetujui</strong>
                    @endif
                </div>
            </div>
        @else
            <div style="margin-top:20px; padding:16px; border-radius:12px; background:#FFF7ED; border:1px solid #FED7AA; color:#9A3412; font-size:14px;">
                Surat ketentuan pinjaman dari yayasan belum tersedia. Hubungi admin untuk mengunggah dokumen resminya.
            </div>
        @endif
    </div>

    @if($surat)
        <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; padding:25px; margin-bottom:25px;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:15px; flex-wrap:wrap; margin-bottom:16px;">
                <h2 style="font-size:18px; font-weight:700; color:#1F2937; margin:0;">Isi Dokumen</h2>
                <a href="{{ route('koperasi.member.surat-ketentuan.unduh') }}" target="_blank"
                    style="padding:9px 14px; border-radius:10px; background:#EFF6FF; border:1px solid #BFDBFE; color:#1D4ED8; font-size:13px; font-weight:700; text-decoration:none;">
                    Buka / Unduh Dokumen
                </a>
            </div>

            @if(in_array(strtolower((string) $surat->mime_type), ['application/pdf', 'pdf'], true))
                <iframe src="{{ $surat->fileUrl() }}" title="Surat Ketentuan Pinjaman"
                    style="width:100%; height:620px; border:1px solid #E2E8F0; border-radius:12px;"></iframe>
            @else
                <img src="{{ $surat->fileUrl() }}" alt="Surat Ketentuan Pinjaman"
                    style="max-width:100%; height:auto; border-radius:12px; border:1px solid #E2E8F0;">
            @endif
        </div>

        <div style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; padding:25px;">
            <h2 style="font-size:18px; font-weight:700; color:#1F2937; margin:0 0 6px;">Pernyataan Persetujuan</h2>
            <p style="color:#64748B; font-size:13px; margin:0 0 18px;">
                Saya telah membaca dan memahami surat ketentuan pinjaman versi ini serta menyetujuinya.
            </p>

            @if($disetujui)
                <div style="padding:14px 16px; border-radius:12px; background:#ECFDF5; border:1px solid #A7F3D0; color:#047857; font-size:14px; font-weight:600;">
                    Anda telah menyetujui dokumen ini pada {{ $persetujuan?->disetujui_at?->format('d F Y H:i') }}.
                </div>
            @else
                <form action="{{ route('koperasi.member.surat-ketentuan.setujui') }}" method="POST">
                    @csrf
                    <label style="display:flex; align-items:flex-start; gap:10px; font-size:14px; color:#1F2937; margin-bottom:16px;">
                        <input type="checkbox" name="konfirmasi" value="1" required style="margin-top:3px;">
                        <span>Saya menyetujui surat ketentuan pinjaman dari yayasan.</span>
                    </label>

                    @error('konfirmasi')
                        <div style="color:#B91C1C; font-size:13px; margin-bottom:12px;">{{ $message }}</div>
                    @enderror

                    <button type="submit"
                        style="border:none; background:#2563EB; color:#FFFFFF; padding:11px 20px; border-radius:10px; font-size:13px; font-weight:700; cursor:pointer;">
                        Setujui Surat Ketentuan
                    </button>
                </form>
            @endif
        </div>
    @endif
@endsection
