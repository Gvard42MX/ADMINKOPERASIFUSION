@extends('koperasi.layouts.app')

@section('koperasi_content')
<div class="mb-4">
    <h2 class="h4 font-weight-bold mb-1">@yield('page-title', 'Portal Anggota Koperasi')</h2>
    <p class="text-muted small mb-0">@yield('page-description', 'SOY YPIK PAM JAYA - Koperasi')</p>
</div>
@yield('member_content')
@endsection
