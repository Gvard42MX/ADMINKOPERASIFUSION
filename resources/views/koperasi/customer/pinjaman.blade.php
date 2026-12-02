@extends('koperasi.customer.layouts.app')

@section('title', 'Pinjaman')

@section('page-title', 'Pinjaman Saya')

@section('page-description', 'Informasi pengajuan dan pinjaman Anda')

@section('member_content')

    <style>
        /* =========================
           SUMMARY
        ========================= */

        .loan-summary {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }

        .loan-card {
            background: #FFFFFF;
            border-radius: 14px;
            padding: 22px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .loan-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.08);
        }

        .loan-card.dark {
            background: linear-gradient(135deg, #1E40AF 0%, #2563EB 100%);
            color: white;
            border: none;
            box-shadow: 0 8px 24px rgba(37, 99, 235, 0.25);
        }

        .loan-card .label {
            font-size: 12px;
            font-weight: 600;
            color: #64748B;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .loan-card.dark .label {
            color: rgba(255, 255, 255, 0.85);
        }

        .loan-card .value {
            font-size: 23px;
            font-weight: 800;
            color: #1F2937;
        }

        .loan-card.dark .value {
            color: white;
        }


        /* =========================
           SECTION
        ========================= */

        .section {
            background: #FFFFFF;
            border-radius: 16px;
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.03);
        }

        .section-header {
            margin-bottom: 20px;
        }

        .section-header h2 {
            font-size: 18px;
            font-weight: 700;
            color: #1F2937;
            margin-bottom: 4px;
        }

        .section-header p {
            color: #64748B;
            font-size: 13px;
        }


        /* =========================
           HEADER ACTION
        ========================= */

        .section-title-row {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 20px;
        }

        .section-title-content {
            flex: 1;
        }

        .loan-actions {
            flex-shrink: 0;
        }

        .btn-primary {
            border: none;
            background: #2563EB;
            color: white;
            padding: 11px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s ease;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .btn-primary:hover {
            background: #1D4ED8;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.35);
        }


        /* =========================
           TABLE
        ========================= */

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #E2E8F0;
            background: #F8FAFC;
            color: #64748B;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #E2E8F0;
            font-size: 14px;
            color: #1F2937;
        }

        tbody tr:hover {
            background: #F8FAFC;
        }


        /* =========================
           BADGE
        ========================= */

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .badge-warning {
            background: rgba(245, 158, 11, 0.12);
            color: #D97706;
        }

        .badge-success {
            background: rgba(16, 185, 129, 0.12);
            color: #047857;
        }

        .badge-danger {
            background: rgba(239, 68, 68, 0.12);
            color: #B91C1C;
        }

        .badge-info {
            background: rgba(14, 165, 233, 0.12);
            color: #0284C7;
        }


        /* =========================
           EMPTY
        ========================= */

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748B;
            font-size: 14px;
        }


        /* =========================
           DETAIL
        ========================= */

        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .detail-item {
            background: #F8FAFC;
            padding: 16px;
            border-radius: 12px;
            border: 1px solid #F1F5F9;
        }

        .detail-item span {
            display: block;
            color: #64748B;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-item strong {
            font-size: 15px;
            font-weight: 700;
            color: #1F2937;
        }


        /* =========================
           ALERT
        ========================= */

        .loan-alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .loan-alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: #047857;
            border: 1px solid rgba(16, 185, 129, 0.25);
        }

        .loan-alert-error {
            background: rgba(239, 68, 68, 0.1);
            color: #B91C1C;
            border: 1px solid rgba(239, 68, 68, 0.25);
        }


        /* =========================
           MODAL
        ========================= */

        .loan-modal {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.65);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }

        .loan-modal.active {
            display: flex;
        }

        .loan-modal-box {
            width: 100%;
            max-width: 520px;
            background: #FFFFFF;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            border: 1px solid #E2E8F0;
        }

        .loan-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .loan-modal-header h3 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            color: #1F2937;
        }

        .loan-modal-header p {
            margin: 5px 0 0;
            font-size: 13px;
            color: #64748B;
        }

        .loan-modal-close {
            border: none;
            background: #F1F5F9;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            cursor: pointer;
            font-size: 18px;
            color: #64748B;
            transition: all 0.2s ease;
        }

        .loan-modal-close:hover {
            background: #E2E8F0;
            color: #1F2937;
        }


        /* =========================
           FORM
        ========================= */

        .loan-form-group {
            margin-bottom: 18px;
        }

        .loan-form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 7px;
            color: #1F2937;
        }

        .loan-form-group input,
        .loan-form-group select,
        .loan-form-group textarea {
            width: 100%;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 14px;
            outline: none;
            box-sizing: border-box;
            background: #F8FAFC;
            color: #1F2937;
            transition: all 0.2s ease;
        }

        .loan-form-group select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748B' stroke-width='2'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px 16px;
            padding-right: 40px;
            cursor: pointer;
        }

        /* =========================
           CUSTOM SELECT COMPONENT
        ========================= */
        .custom-select-wrapper {
            position: relative;
            width: 100%;
        }

        .custom-select-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 10px;
            font-size: 14px;
            font-family: inherit;
            color: #1F2937;
            cursor: pointer;
            outline: none;
            transition: all 0.2s ease;
            text-align: left;
        }

        .custom-select-trigger:hover {
            background: #F1F5F9;
            border-color: #CBD5E1;
        }

        .custom-select-trigger:focus,
        .custom-select-wrapper.is-open .custom-select-trigger {
            background: #FFFFFF;
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .custom-select-value {
            display: flex;
            align-items: center;
            font-weight: 500;
            color: #1F2937;
        }

        .custom-select-value.is-placeholder {
            color: #94A3B8;
            font-weight: 400;
        }

        .custom-select-arrow {
            color: #64748B;
            transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), color 0.2s ease;
            flex-shrink: 0;
        }

        .custom-select-wrapper.is-open .custom-select-arrow {
            transform: rotate(180deg);
            color: #2563EB;
        }

        .custom-select-dropdown {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 6px;
            box-shadow: 0 20px 30px -10px rgba(15, 23, 42, 0.15), 0 10px 15px -5px rgba(15, 23, 42, 0.08);
            z-index: 100;
            max-height: 240px;
            overflow-y: auto;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px) scale(0.98);
            transition: all 0.18s cubic-bezier(0.16, 1, 0.3, 1);
            pointer-events: none;
        }

        .custom-select-dropdown::-webkit-scrollbar {
            width: 6px;
        }

        .custom-select-dropdown::-webkit-scrollbar-thumb {
            background: #CBD5E1;
            border-radius: 4px;
        }

        .custom-select-wrapper.is-open .custom-select-dropdown {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }

        .custom-select-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
            border-radius: 9px;
            cursor: pointer;
            transition: all 0.15s ease;
            gap: 12px;
        }

        .custom-select-option:hover {
            background: #F1F5F9;
        }

        .custom-select-option.is-selected {
            background: #EFF6FF;
        }

        .custom-select-option-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .custom-select-option-title {
            font-size: 13.5px;
            font-weight: 600;
            color: #1E293B;
            transition: color 0.15s ease;
        }

        .custom-select-option.is-selected .custom-select-option-title {
            color: #2563EB;
        }

        .custom-select-check {
            width: 18px;
            height: 18px;
            color: #2563EB;
            opacity: 0;
            transform: scale(0.6);
            transition: all 0.15s ease;
            flex-shrink: 0;
        }

        .custom-select-option.is-selected .custom-select-check {
            opacity: 1;
            transform: scale(1);
        }

        .visually-hidden-select {
            position: absolute !important;
            opacity: 0 !important;
            width: 1px !important;
            height: 1px !important;
            top: 20px !important;
            left: 20px !important;
            pointer-events: none !important;
            clip: rect(0, 0, 0, 0) !important;
        }

        .loan-form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .loan-form-help {
            display: block;
            margin-top: 6px;
            color: #64748B;
            font-size: 11px;
        }

        .loan-error {
            color: #DC2626;
            font-size: 12px;
            margin-top: 5px;
        }

        /* =========================
           CURRENCY INPUT
        ========================= */
        .input-currency-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .input-currency-wrapper .currency-prefix {
            position: absolute;
            left: 14px;
            font-size: 14px;
            font-weight: 700;
            color: #64748B;
            pointer-events: none;
            user-select: none;
        }

        .input-currency-wrapper input {
            padding-left: 42px !important;
        }


        /* =========================
           MODAL FOOTER
        ========================= */

        .loan-modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 24px;
        }

        .btn-secondary {
            border: 1px solid #E2E8F0;
            background: #F8FAFC;
            color: #1F2937;
            padding: 11px 20px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-secondary:hover {
            background: #E2E8F0;
        }


        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 900px) {

            .loan-summary {
                grid-template-columns: 1fr;
            }

            .section-title-row {
                flex-direction: column;
            }

            .loan-actions {
                width: 100%;
            }

            .loan-actions .btn-primary {
                width: 100%;
            }

        }

        @media (max-width: 700px) {

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .loan-modal-box {
                padding: 20px;
            }

        }
    </style>


    {{-- =====================================================
    RINGKASAN PINJAMAN
    ===================================================== --}}

    @php

        $totalPinjaman = $pinjaman
            ->where('status', 'Aktif')
            ->sum('nominal_pinjaman');

        $totalSisaPinjaman = $pinjaman
            ->where('status', 'Aktif')
            ->sum('sisa_pinjaman');

        $jumlahPinjamanAktif = $pinjaman
            ->where('status', 'Aktif')
            ->count();

    @endphp

    @if($blokirPengajuan)
        <div class="loan-alert loan-alert-error" style="display:flex; justify-content:space-between; align-items:center; gap:15px; flex-wrap:wrap;">
            <span>{{ $blokirPengajuan }}</span>
            @if($utangAktif)
                <a href="{{ route('koperasi.member.pinjaman') }}" style="color:#B91C1C; font-weight:700; white-space:nowrap;">Lihat Pinjaman Berjalan</a>
            @elseif($suratKetentuan && ! $suratDisetujui)
                <a href="{{ route('koperasi.member.surat-ketentuan') }}" style="color:#B91C1C; font-weight:700; white-space:nowrap;">Baca dan Setujui Surat</a>
            @endif
        </div>
    @endif

    @if($suratKetentuan && $suratDisetujui && ! $utangAktif)
        <div class="loan-alert loan-alert-success">
            Surat ketentuan pinjaman telah Anda setujui. Anda dapat mengajukan pinjaman baru.
        </div>
    @endif


    <div class="loan-summary">


        {{-- TOTAL PINJAMAN --}}

        <div class="loan-card dark">

            <div class="label">
                Total Pinjaman Aktif
            </div>

            <div class="value">

                Rp{{ number_format(
        $totalPinjaman,
        0,
        ',',
        '.'
    ) }}

            </div>

        </div>


        {{-- SISA PINJAMAN --}}

        <div class="loan-card">

            <div class="label">
                Sisa Pinjaman
            </div>

            <div class="value">

                Rp{{ number_format(
        $totalSisaPinjaman,
        0,
        ',',
        '.'
    ) }}

            </div>

        </div>


        {{-- JUMLAH PINJAMAN --}}

        <div class="loan-card">

            <div class="label">
                Jumlah Pinjaman Aktif
            </div>

            <div class="value">

                {{ $jumlahPinjamanAktif }}

            </div>

        </div>


    </div>


    {{-- =====================================================
    DATA PINJAMAN
    ===================================================== --}}

    <div class="section">

        <div class="section-title-row">

            <div class="section-title-content">

                <div class="section-header">

                    <h2>
                        Daftar Pinjaman
                    </h2>

                    <p>
                        Daftar pengajuan dan pinjaman yang terhubung dengan akun Anda.
                    </p>

                </div>

            </div>


            {{-- BUTTON AJUKAN --}}

            <div class="loan-actions">

                <button type="button" class="btn-primary" @if($blokirPengajuan) disabled title="{{ $blokirPengajuan }}" style="opacity:0.55; cursor:not-allowed;" @else onclick="openLoanModal()" @endif>
                    + Ajukan Pinjaman
                </button>

            </div>

        </div>


        @if($pinjaman && $pinjaman->count() > 0)

            <div class="table-wrapper">

                <table>

                    <thead>

                        <tr>

                            <th>
                                Tanggal Pengajuan
                            </th>

                            <th>
                                Nominal
                            </th>

                            <th>
                                Tenor
                            </th>

                            <th>
                                Sisa Pinjaman
                            </th>

                            <th>
                                Status Pengajuan
                            </th>

                            <th>
                                Aksi
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($pinjaman as $loan)

                                    <tr>


                                        {{-- TANGGAL --}}

                                        <td>

                                            @if($loan->tanggal_pengajuan)

                                                            {{ \Carbon\Carbon::parse(
                                                    $loan->tanggal_pengajuan
                                                )->format('d-m-Y') }}

                                            @else

                                                -

                                            @endif

                                        </td>


                                        {{-- NOMINAL --}}

                                        <td>

                                            Rp{{ number_format(
                                $loan->nominal_pinjaman ?? 0,
                                0,
                                ',',
                                '.'
                            ) }}

                                        </td>


                                        {{-- TENOR --}}

                                        <td>

                                            {{ $loan->tenor ?? 0 }}
                                            bulan

                                        </td>


                                        {{-- SISA --}}

                                        <td>

                                                @if(
        $loan->status_persetujuan === 'Disetujui'
        && in_array($loan->status, ['Aktif', 'Menunggak', 'Lunas'])
    )
        Rp{{ number_format(
            $loan->sisa_pinjaman ?? 0,
            0,
            ',',
            '.'
        ) }}
    @else
        —
    @endif

                                        </td>


                                     {{-- STATUS PENGAJUAN GABUNGAN --}}
<td>
    @if($loan->status_persetujuan === 'Menunggu')
        <span class="badge badge-warning">
            Menunggu Persetujuan
        </span>
    @elseif($loan->status_persetujuan === 'Ditolak'
        || $loan->status === 'Ditolak')
        <span class="badge badge-danger">
            Ditolak
        </span>
    @elseif($loan->status_persetujuan === 'Disetujui')
        <span class="badge badge-success">
            Disetujui
        </span>
    @elseif($loan->status === 'Lunas')
        <span class="badge badge-info">
            Lunas
        </span>
    @else
        <span class="badge badge-success">
            {{ $loan->status ?? '-' }}
        </span>
    @endif
</td>

                                    {{-- AKSI BAYAR --}}
<td>
    @if($loan->status_persetujuan === 'Disetujui' && $loan->status !== 'Lunas' && $loan->sisa_pinjaman > 0)
        <button type="button" class="btn-primary" style="padding:6px 12px; font-size:11px;"
            onclick="openBayarModal({{ $loan->id }}, '{{ addslashes($loan->id_anggota ?? '') }}', {{ (int) $loan->sisa_pinjaman }}, {{ (int) $loan->tenor }}, {{ (int) $loan->jumlah_cicilan_dibayar }})">
            Bayar
        </button>
    @endif
</td>

                                    </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty">

                Belum ada pinjaman atau pengajuan pinjaman.

            </div>

        @endif


    </div>


    {{-- =====================================================
    DETAIL PINJAMAN TERBARU
    ===================================================== --}}

    @if($pinjaman && $pinjaman->count() > 0)

        @php

            $latestLoan = $pinjaman->first();

        @endphp


        <div class="section">

            <div class="section-header">

                <h2>
                    Detail Pinjaman Terbaru
                </h2>

                <p>
                    Informasi detail pinjaman terakhir Anda.
                </p>

            </div>


            <div class="detail-grid">


                {{-- NOMINAL --}}

                <div class="detail-item">

                    <span>
                        Nominal Pinjaman
                    </span>

                    <strong>

                        Rp{{ number_format(
                $latestLoan->nominal_pinjaman ?? 0,
                0,
                ',',
                '.'
            ) }}

                    </strong>

                </div>


                {{-- TENOR --}}

                <div class="detail-item">

                    <span>
                        Tenor
                    </span>

                    <strong>

                        {{ $latestLoan->tenor ?? 0 }}
                        bulan

                    </strong>

                </div>


                {{-- CICILAN --}}

                <div class="detail-item">

                    <span>
                        Cicilan Dibayar
                    </span>

                    <strong>

                        {{ $latestLoan->jumlah_cicilan_dibayar ?? 0 }}
                        kali

                    </strong>

                </div>


                {{-- SISA --}}

                <div class="detail-item">

                    <span>
                        Sisa Pinjaman
                    </span>

                    <strong>

                        Rp{{ number_format(
                $latestLoan->sisa_pinjaman ?? 0,
                0,
                ',',
                '.'
            ) }}

                    </strong>

                </div>


                {{-- STATUS --}}

                <div class="detail-item">

                    <span>
                        Status
                    </span>

                    <strong>

                        {{ $latestLoan->status ?? '-' }}

                    </strong>

                </div>


                {{-- APPROVAL --}}

                <div class="detail-item">

                    <span>
                        Status Approval
                    </span>

                    <strong>

                        {{ $latestLoan->status_persetujuan ?? 'Menunggu' }}

                    </strong>

                </div>


                {{-- METODE PENCAIRAN --}}

                <div class="detail-item">

                    <span>
                        Metode Pencairan
                    </span>

                    <strong>
                        {{ \App\Support\Koperasi\MetodePencairan::label($latestLoan->metode_pencairan, $latestLoan->nama_penyedia_pencairan) }}
                        @if($latestLoan->nomor_akun_pencairan)
                            <br>
                            <span style="font-size:13px; color:#64748B; font-weight:600;">
                                {{ $latestLoan->nomor_akun_pencairan }}
                            </span>
                        @endif
                    </strong>

                </div>

                {{-- KETERANGAN --}}

                @if($latestLoan->keterangan)

                    <div class="detail-item" style="grid-column: 1 / -1;">

                        <span>
                            Keterangan
                        </span>

                        <strong>
                            {{ $latestLoan->keterangan }}
                        </strong>

                    </div>

                @endif


                {{-- BUKTI TRANSFER --}}

                <div class="detail-item" style="grid-column: 1 / -1;">

                    <span>
                        Bukti Pembayaran Terakhir
                    </span>

                    @if($latestLoan->bukti_transfer)
                        <a href="{{ $latestLoan->buktiTransferUrl() }}" target="_blank">
                            <img src="{{ $latestLoan->buktiTransferUrl() }}" alt="Bukti Pembayaran"
                                style="max-height:220px; width:auto; border-radius:12px; border:1px solid #E2E8F0; margin-top:6px; cursor:zoom-in;">
                        </a>
                    @else
                        <strong style="color:#94A3B8;">
                            Belum ada bukti pembayaran
                        </strong>
                    @endif

                </div>


            </div>

        </div>

    @endif


    {{-- =====================================================
    MODAL AJUKAN PINJAMAN
    ===================================================== --}}

    <div id="loanModal" class="loan-modal" onclick="closeLoanModalOutside(event)">

        <div class="loan-modal-box" onclick="event.stopPropagation()">


            {{-- HEADER --}}

            <div class="loan-modal-header">

                <div>

                    <h3>
                        Ajukan Pinjaman
                    </h3>

                    <p>
                        Isi data pengajuan pinjaman Anda.
                    </p>

                </div>


                <button type="button" class="loan-modal-close" onclick="closeLoanModal()">
                    ×
                </button>

            </div>


            {{-- FORM --}}

            <form method="POST" action="{{ route('koperasi.member.pinjaman.store') }}">

                @csrf


                {{-- NOMINAL --}}

                <div class="loan-form-group">

                    <label for="nominal_pinjaman">
                        Nominal Pinjaman
                    </label>

                    <div class="input-currency-wrapper">
                        <span class="currency-prefix">Rp</span>
                        <input type="text" id="nominal_pinjaman" name="nominal_pinjaman" inputmode="numeric"
                            placeholder="Contoh: 5.000.000"
                            value="{{ old('nominal_pinjaman') ? number_format((int)preg_replace('/[^0-9]/', '', old('nominal_pinjaman')), 0, ',', '.') : '' }}"
                            oninput="this.value = this.value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, '.')"
                            required autocomplete="off">
                    </div>

                    <small class="loan-form-help">
                        Minimal pinjaman Rp1.000.
                    </small>


                    @error('nominal_pinjaman')

                        <div class="loan-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- TENOR --}}

                <div class="loan-form-group">

                    <label for="tenor">
                        Tenor
                    </label>

                    <div class="custom-select-wrapper" id="customTenorWrapper">

                        <select id="tenor" name="tenor" required class="visually-hidden-select" tabindex="-1">
                            <option value="">Pilih tenor</option>
                            @foreach([3, 6, 9, 12, 18, 24, 36, 48, 60] as $bulan)
                                <option value="{{ $bulan }}" {{ old('tenor') == $bulan ? 'selected' : '' }}>
                                    {{ $bulan }} bulan
                                </option>
                            @endforeach
                        </select>

                        <button type="button" class="custom-select-trigger" id="customTenorTrigger" aria-haspopup="listbox" aria-expanded="false">
                            <span class="custom-select-value {{ old('tenor') ? '' : 'is-placeholder' }}" id="customTenorValue">
                                {{ old('tenor') ? old('tenor') . ' bulan' : 'Pilih tenor' }}
                            </span>

                            <svg class="custom-select-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="6 9 12 15 18 9"></polyline>
                            </svg>
                        </button>

                        <div class="custom-select-dropdown" id="customTenorDropdown" role="listbox">
                            @foreach([3, 6, 9, 12, 18, 24, 36, 48, 60] as $bulan)
                                <div class="custom-select-option {{ old('tenor') == $bulan ? 'is-selected' : '' }}" data-value="{{ $bulan }}">
                                    <div class="custom-select-option-info">
                                        <span class="custom-select-option-title">{{ $bulan }} Bulan</span>
                                    </div>
                                    <svg class="custom-select-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="20 6 9 17 4 12"></polyline>
                                    </svg>
                                </div>
                            @endforeach
                        </div>

                    </div>


                    @error('tenor')

                        <div class="loan-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- KETERANGAN --}}

                <div class="loan-form-group">

                    <label for="keterangan">
                        Keterangan
                    </label>

                    <textarea id="keterangan" name="keterangan"
                        placeholder="Jelaskan keperluan pengajuan pinjaman...">{{ old('keterangan') }}</textarea>


                    @error('keterangan')

                        <div class="loan-error">
                            {{ $message }}
                        </div>

                    @enderror

                </div>


                {{-- METODE PENCAIRAN --}}

                <div class="loan-form-group">

                    <label for="metode_pencairan">
                        Metode Pencairan
                    </label>

                    <select id="metode_pencairan" name="metode_pencairan" required onchange="updatePencairanField()"
                        style="width:100%; padding:12px 14px; border:1px solid #E2E8F0; border-radius:10px; background:#FFFFFF; color:#1F2937; font-size:14px;">
                        @foreach(\App\Support\Koperasi\MetodePencairan::options() as $metode)
                            <option value="{{ $metode }}" {{ old('metode_pencairan') === $metode ? 'selected' : '' }}>{{ $metode }}</option>
                        @endforeach
                    </select>

                    @error('metode_pencairan')
                        <div class="loan-error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="loan-form-group" id="penyediaPencairanGroup" style="{{ in_array(old('metode_pencairan'), ['Bank', 'Lainnya'], true) ? '' : 'display:none;' }}">

                    <label for="nama_penyedia_pencairan" id="penyediaPencairanLabel">
                        Nama Bank
                    </label>

                    <input type="text" id="nama_penyedia_pencairan" name="nama_penyedia_pencairan"
                        value="{{ old('nama_penyedia_pencairan') }}" maxlength="100" list="daftarBankPencairan"
                        placeholder="Pilih atau ketik nama bank">

                    <datalist id="daftarBankPencairan">
                        @foreach(\App\Support\Koperasi\BankPencairan::options() as $bank)
                            <option value="{{ $bank }}"></option>
                        @endforeach
                    </datalist>

                    @if(auth()->user()->nama_bank && auth()->user()->no_rekening)
                        <button type="button" id="gunakanRekeningProfil"
                            data-bank="{{ auth()->user()->nama_bank }}"
                            data-rekening="{{ auth()->user()->no_rekening }}"
                            style="margin-top:8px; background:transparent; border:0; color:#2563EB; font-size:12px; font-weight:700; cursor:pointer;">
                            Gunakan rekening profil
                        </button>
                    @endif

                    @error('nama_penyedia_pencairan')
                        <div class="loan-error">{{ $message }}</div>
                    @enderror

                </div>

                <div class="loan-form-group">

                    <label for="nomor_akun_pencairan" id="nomorAkunPencairanLabel">
                        {{ \App\Support\Koperasi\MetodePencairan::accountLabel(old('metode_pencairan')) }}
                    </label>

                    <input type="text" id="nomor_akun_pencairan" name="nomor_akun_pencairan"
                        value="{{ old('nomor_akun_pencairan') }}" inputmode="numeric" maxlength="20" required
                        pattern="[0-9]{8,20}"
                        placeholder="{{ old('metode_pencairan') === 'Bank' ? 'Nomor rekening bank' : 'Nomor akun / HP e-wallet' }}">

                    <small class="loan-form-help" id="nomorAkunPencairanHelp">
                        Isi sesuai metode pencairan yang dipilih.
                    </small>

                    @error('nomor_akun_pencairan')
                        <div class="loan-error">{{ $message }}</div>
                    @enderror

                </div>

                {{-- FOOTER --}}

                <div class="loan-modal-footer">

                    <button type="button" class="btn-secondary" onclick="closeLoanModal()">
                        Batal
                    </button>

                    <button type="submit" class="btn-primary">
                        Ajukan Pinjaman
                    </button>

                </div>


            </form>

        </div>

    </div>


    {{-- =====================================================
    MODAL BAYAR CICILAN
    ===================================================== --}}

    <div id="bayarModal" class="loan-modal" onclick="closeBayarModalOutside(event)">

        <div class="loan-modal-box" onclick="event.stopPropagation()">

            <div class="loan-modal-header">

                <div>
                    <h3>
                        Bayar Cicilan
                    </h3>

                    <p>
                        Unggah bukti pembayaran Anda.
                    </p>

                </div>

                <button type="button" class="loan-modal-close" onclick="closeBayarModal()">
                    ×
                </button>

            </div>

            <form method="POST" action="" id="bayarForm" enctype="multipart/form-data">

                @csrf

                <input type="hidden" name="tipe" id="bayarTipe" value="cicilan">

                <div class="loan-form-group">
                    <label>Sisa Pinjaman</label>
                    <strong id="bayarSisa" style="font-size:16px;">Rp0</strong>
                </div>

                <div class="loan-form-group">
                    <label for="tanggal_pembayaran">Tanggal Pembayaran</label>
                    <input type="date" id="tanggal_pembayaran" name="tanggal_pembayaran"
                        value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="loan-form-group">
                    <label class="flex items-center gap-2" style="display:flex;align-items:center;gap:8px;">
                        <input type="checkbox" id="bayarPelunasan" onchange="toggleBayarPelunasan()"
                            style="width:auto;">
                        <span>Pelunasan Dipercepat (bayar semua sisa sekaligus)</span>
                    </label>
                </div>

                <div class="loan-form-group">
                    <label for="bukti_transfer">Bukti Pembayaran</label>
                    <input type="file" id="bukti_transfer" name="bukti_transfer"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
                    <small class="loan-form-help">
                        Format JPG, JPEG, PNG atau WEBP. Maksimal 2MB.
                    </small>
                    @error('bukti_transfer')
                        <div class="loan-error">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="loan-modal-footer">
                    <button type="button" class="btn-secondary" onclick="closeBayarModal()">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary">
                        Kirim Pembayaran
                    </button>
                </div>

            </form>

        </div>

    </div>


    {{-- =====================================================
    JAVASCRIPT
    ===================================================== --}}

    <script>

        const bayarUrl = @json(route('koperasi.member.pinjaman.bayar', ['pinjaman' => '__ID__']));

        function openBayarModal(id, kode, sisa, tenor, dibayar) {
            const form = document.getElementById('bayarForm');
            if (form) form.action = bayarUrl.replace('__ID__', id);

            const sisaEl = document.getElementById('bayarSisa');
            if (sisaEl) sisaEl.textContent = 'Rp' + new Intl.NumberFormat('id-ID').format(sisa);

            const check = document.getElementById('bayarPelunasan');
            const tipe = document.getElementById('bayarTipe');
            if (check) check.checked = false;
            if (tipe) tipe.value = 'cicilan';

            const file = document.getElementById('bukti_transfer');
            if (file) file.value = '';

            const modal = document.getElementById('bayarModal');
            if (modal) modal.classList.add('active');
        }

        function closeBayarModal() {
            const modal = document.getElementById('bayarModal');
            if (modal) modal.classList.remove('active');
        }

        function closeBayarModalOutside(event) {
            if (event.target.id === 'bayarModal') {
                closeBayarModal();
            }
        }

        function toggleBayarPelunasan() {
            const checked = document.getElementById('bayarPelunasan')?.checked ?? false;
            const tipe = document.getElementById('bayarTipe');
            if (tipe) tipe.value = checked ? 'pelunasan' : 'cicilan';
        }

        document.addEventListener('DOMContentLoaded', function () {
            const file = document.getElementById('bukti_transfer');
            if (!file) return;
            file.addEventListener('change', function () {
                const f = this.files[0];
                if (!f) return;
                if (f.size > 2 * 1024 * 1024) {
                    alert('Ukuran bukti pembayaran maksimal 2MB.');
                    this.value = '';
                    return;
                }
                const allowed = ['image/jpeg', 'image/png', 'image/webp'];
                if (!allowed.includes(f.type)) {
                    alert('Format bukti pembayaran harus JPG, JPEG, PNG atau WEBP.');
                    this.value = '';
                }
            });
        });

        function openLoanModal() {

            const modal = document.getElementById('loanModal');

            if (modal) {
                modal.classList.add('active');
            }

        }


        function closeLoanModal() {

            const modal = document.getElementById('loanModal');

            if (modal) {
                modal.classList.remove('active');
            }

            closeTenorSelect();

        }


        function closeTenorSelect() {

            const wrapper = document.getElementById('customTenorWrapper');
            const trigger = document.getElementById('customTenorTrigger');

            if (wrapper) wrapper.classList.remove('is-open');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');

        }


        function closeLoanModalOutside(event) {

            if (event.target.id === 'loanModal') {
                closeLoanModal();
            }

        }


        document.addEventListener('keydown', function (event) {

            if (event.key === 'Escape') {
                closeTenorSelect();
                closeLoanModal();
                closeBayarModal();
            }

        });


        document.addEventListener('DOMContentLoaded', function () {

            const wrapper = document.getElementById('customTenorWrapper');
            const select = document.getElementById('tenor');
            const trigger = document.getElementById('customTenorTrigger');
            const valueEl = document.getElementById('customTenorValue');
            const dropdown = document.getElementById('customTenorDropdown');

            if (wrapper && trigger && select && valueEl && dropdown) {

                trigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isOpen = wrapper.classList.toggle('is-open');
                    trigger.setAttribute('aria-expanded', isOpen);
                });

                const options = dropdown.querySelectorAll('.custom-select-option');
                options.forEach(function (opt) {
                    opt.addEventListener('click', function (e) {
                        e.stopPropagation();
                        const val = this.getAttribute('data-value');
                        const title = this.querySelector('.custom-select-option-title') ? this.querySelector('.custom-select-option-title').textContent.trim() : (val + ' bulan');

                        select.value = val;
                        valueEl.textContent = title;
                        valueEl.classList.remove('is-placeholder');

                        trigger.style.borderColor = '';
                        trigger.style.boxShadow = '';

                        options.forEach(function (o) { o.classList.remove('is-selected'); });
                        this.classList.add('is-selected');

                        closeTenorSelect();
                        select.dispatchEvent(new Event('change', { bubbles: true }));
                    });
                });

                document.addEventListener('click', function (e) {
                    if (!wrapper.contains(e.target)) {
                        closeTenorSelect();
                    }
                });

                // Auto format nominal pinjaman dengan titik ribuan
                const nominalPinjamanInput = document.getElementById('nominal_pinjaman');
                if (nominalPinjamanInput) {
                    nominalPinjamanInput.addEventListener('input', function () {
                        const clean = this.value.replace(/\D/g, '');
                        if (!clean) {
                            this.value = '';
                            return;
                        }
                        this.value = clean.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
                    });
                }

                const form = select.closest('form');
                if (form) {
                    form.addEventListener('submit', function (e) {
                        if (!select.value) {
                            e.preventDefault();
                            wrapper.classList.add('is-open');
                            trigger.setAttribute('aria-expanded', 'true');
                            trigger.style.borderColor = '#DC2626';
                            trigger.style.boxShadow = '0 0 0 3px rgba(220, 38, 38, 0.15)';
                            trigger.focus();
                            return;
                        }

                        if (nominalPinjamanInput) {
                            nominalPinjamanInput.value = nominalPinjamanInput.value.replace(/\D/g, '');
                        }
                    });
                }

            }

        });


        /*
         * Jika validasi Laravel gagal,
         * buka modal otomatis supaya user
         * bisa melihat error form.
         */

        function updatePencairanField() {
            const metode = document.getElementById('metode_pencairan');
            const label = document.getElementById('nomorAkunPencairanLabel');
            const help = document.getElementById('nomorAkunPencairanHelp');
            const input = document.getElementById('nomor_akun_pencairan');
            const group = document.getElementById('penyediaPencairanGroup');
            const penyediaLabel = document.getElementById('penyediaPencairanLabel');
            const penyedia = document.getElementById('nama_penyedia_pencairan');
            const btnProfil = document.getElementById('gunakanRekeningProfil');

            if (!metode || !label || !help || !input || !group) return;

            const nilai = metode.value;
            const bank = nilai === 'Bank';
            const lainnya = nilai === 'Lainnya';
            const butuhPenyedia = bank || lainnya;

            label.textContent = bank ? 'Nomor Rekening Bank' : 'Nomor Akun / HP';
            help.textContent = bank
                ? 'Isi nomor rekening 8-20 digit sesuai data profil Anda.'
                : 'Isi nomor akun atau nomor HP 8-20 digit yang terdaftar pada e-wallet.';
            input.placeholder = bank ? 'Nomor rekening bank' : 'Nomor akun / HP e-wallet';

            group.style.display = butuhPenyedia ? '' : 'none';
            if (penyedia) {
                penyedia.disabled = !butuhPenyedia;
                penyedia.required = butuhPenyedia;
                penyedia.placeholder = bank ? 'Pilih atau ketik nama bank' : 'Contoh: nama e-wallet lainnya';
            }
            if (penyediaLabel) {
                penyediaLabel.textContent = bank ? 'Nama Bank' : 'Nama Penyedia Pencairan';
            }
            if (btnProfil) {
                btnProfil.style.display = bank ? '' : 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            updatePencairanField();

            const btnProfil = document.getElementById('gunakanRekeningProfil');
            if (btnProfil) {
                btnProfil.addEventListener('click', function () {
                    document.getElementById('nama_penyedia_pencairan').value = this.dataset.bank;
                    document.getElementById('nomor_akun_pencairan').value = this.dataset.rekening;
                    updatePencairanField();
                });
            }
        });

        @if($errors->any() && ! $blokirPengajuan)

            document.addEventListener('DOMContentLoaded', function () {
                openLoanModal();
            });

        @endif

    </script>

@endsection