@extends('layouts.app')

@section('section_name', 'Riwayat Service Aset')

@section('content')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0">
                Riwayat service: <strong>{{ $asset->account_code }}</strong>
                <small class="text-muted d-block">{{ $asset->category->label() }} &middot; {{ $asset->unit?->value ?? '-' }} &middot; {{ $asset->location }}</small>
            </h3>
            <a href="{{ route('asset-management.index') }}" class="btn btn-sm btn-outline-secondary ml-auto">Kembali</a>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Dikerjakan oleh</th>
                        <th>PIC</th>
                        <th>Masalah</th>
                        <th>Pekerjaan</th>
                        <th>Biaya</th>
                        <th>Status</th>
                        <th>Foto</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-nowrap">{{ $log->date?->format('d M Y') }}</td>
                            <td>{{ $log->worker_name }}</td>
                            <td>{{ $log->pic }}</td>
                            <td>{{ $log->issue_description }}</td>
                            <td>{{ $log->working_description }}</td>
                            <td class="text-nowrap">{{ $log->cost_formatted }}</td>
                            <td>{{ $log->status?->value }}</td>
                            <td>
                                @forelse($log->maintenanceDocumentations as $photo)
                                    <a href="{{ $photo->url }}" target="_blank" rel="noopener">
                                        <img src="{{ $photo->url }}" alt="Foto {{ $loop->iteration }}" loading="lazy" style="width:72px;height:72px;object-fit:cover" class="img-thumbnail">
                                    </a>
                                @empty
                                    <span class="text-muted">Tidak ada foto</span>
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada riwayat service untuk aset ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
