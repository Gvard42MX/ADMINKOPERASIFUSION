@extends('layouts.app')

@section('title', 'Koperasi')

@section('content')
<div class="koperasi-shell space-y-6 pb-8">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    @yield('koperasi_content')
</div>
@endsection

@push('component_js')
<style>
    /* AdminLTE mendefinisikan .text-xl/.text-lg dengan !important (2rem / 1.25rem) sehingga
       mengalahkan ukuran Tailwind yang dipakai halaman Koperasi; angka jadi terlalu besar dan terpotong. */
    .text-xl { font-size: 1.25rem !important; line-height: 1.75rem; }
    .text-lg { font-size: 1.125rem !important; line-height: 1.75rem; }
</style>
<script src="https://cdn.tailwindcss.com"></script>
<script>
    if (typeof tailwind !== 'undefined') {
        tailwind.config = {
            corePlugins: {
                preflight: false
            },
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif']
                    }
                }
            }
        };
    }
</script>
<script>
    // Escape teks dari database sebelum disisipkan ke template innerHTML (mencegah XSS tersimpan).
    window.kopEsc = function (value) {
        return String(value ?? '').replace(/[&<>"'`]/g, (ch) => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;', '`': '&#96;'}[ch]));
    };
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" crossorigin="anonymous"></script>
<script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js" crossorigin="anonymous"></script>
<script>
    if (typeof lucide === 'undefined') {
        document.write('<script src="{{ asset('js/lucide.min.js') }}"><\/script>');
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>
{{-- Modal, style, dan script halaman Koperasi. Sebelumnya @push('modals'), @section('styles')
     dan @section('scripts') tidak pernah dicetak, sehingga tabel/grafik/form tidak berfungsi. --}}
@stack('modals')
@yield('styles')
@stack('styles')
@yield('scripts')
@stack('scripts')
@endpush
