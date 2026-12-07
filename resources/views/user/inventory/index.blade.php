@extends('layouts.user')

@section('title', 'Daftar Barang - SIMPEL')

@section('content')
<div class="dashboard-topbar"><div><h1>Daftar Barang</h1><p>Pilih barang yang sesuai saat membuat laporan. Data inventaris dikelola admin.</p></div></div>

<section class="dashboard-reports user-inventory-card">
    <div class="dashboard-reports-header"><div><h2>Barang Rumah Sakit</h2><p>Barang aktif yang dapat dikaitkan dengan laporan kerusakan.</p></div><a href="{{ route('user.reports.create') }}" class="dashboard-create-button">+ Buat Laporan</a></div>
    <form method="GET" action="{{ route('user.inventory.index') }}" class="account-filter user-report-filter">
        <input type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari kode atau nama barang">
        <select name="kategori"><option value="">Semua kategori</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(($filters['kategori'] ?? '') == $category->id)>{{ $category->nama_kategori }}</option>@endforeach</select>
        <select name="subkategori"><option value="">Semua subkategori</option>@foreach ($subcategories as $subcategory)<option value="{{ $subcategory->id }}" @selected(($filters['subkategori'] ?? '') == $subcategory->id)>{{ $subcategory->kategori?->nama_kategori }} · {{ $subcategory->nama_subkategori }}</option>@endforeach</select>
        <button type="submit" class="btn-search">Cari Barang</button>
        @if (($filters['search'] ?? '') !== '' || ($filters['kategori'] ?? '') !== '' || ($filters['subkategori'] ?? '') !== '')<a href="{{ route('user.inventory.index') }}" class="btn-reset">Reset</a>@endif
    </form>

    <div class="table-wrapper"><table class="account-table inventory-table">
        <thead><tr><th>Kode</th><th>Barang</th><th>Kategori</th><th>Subkategori</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($barang as $item)
            <tr>
                <td>{{ $item->kode_barang }}</td>
                <td><strong>{{ $item->nama_barang }}</strong>@if ($item->merek || $item->model)<br><small>{{ trim(($item->merek ?? '') . ' ' . ($item->model ?? '')) }}</small>@endif</td>
                <td>{{ $item->kategori?->nama_kategori ?? '-' }}</td>
                <td>{{ $item->subkategori?->nama_subkategori ?? '-' }}</td>
                <td><a class="btn-detail" href="{{ route('user.reports.create', ['barang_id' => $item->id]) }}">Laporkan</a></td>
            </tr>
        @empty
            <tr><td colspan="5" class="inventory-empty">Belum ada barang yang sesuai. Admin dapat menambahkan barang dan kategorinya melalui menu inventaris.</td></tr>
        @endforelse
        </tbody>
    </table></div>
    @include('partials.pagination', ['paginator' => $barang])
</section>
@endsection
