@extends('layouts.admin')

@section('title', 'Data Pegawai - SIMPEL')

@section('content')
<div class="topbar">
    <div><h1>Data Pegawai</h1><p>Daftar pegawai dan status akun akses SIMPEL.</p></div>
</div>

<section class="account-management-card">
    <form method="GET" action="{{ route('admin.pegawai.index') }}" class="account-filter pegawai-filter">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari NIP atau nama pegawai">
        <button type="submit" class="btn-search">Cari</button>
        @if (request()->filled('search'))
            <a href="{{ route('admin.pegawai.index') }}">Reset</a>
        @endif
    </form>
    <div class="table-wrapper">
        <table class="account-table">
            <thead><tr><th>No</th><th>NIP</th><th>Nama</th><th>Ruangan Penempatan</th><th>Username</th><th>Role</th><th>Status Akun</th></tr></thead>
            <tbody>
                @forelse ($pegawai as $index => $item)
                    <tr>
                        <td>{{ $pegawai->firstItem() + $index }}</td>
                        <td>{{ $item->nip }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->user?->ruangan?->nama_ruangan ?? '-' }}</td>
                        <td>{{ $item->user?->username ?? '-' }}</td>
                        <td>{{ $item->user ? ucfirst($item->user->role) : '-' }}</td>
                        <td>{{ $item->user ? 'Sudah memiliki akun' : 'Belum memiliki akun' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7">Data pegawai tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @include('partials.pagination', ['paginator' => $pegawai])
</section>
@endsection
