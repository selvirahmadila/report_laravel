@extends('layouts.admin')

@section('title', 'Lihat Laporan - SIMPEL')

@section('content')
<div class="topbar">
    <div>
        <h1>{{ $barangRusakFilter ? 'Barang Rusak Dilaporkan' : 'Laporan' }}</h1>
        <p>{{ $barangRusakFilter ? 'Laporan barang yang masih menunggu atau sedang ditangani. Ruangan menunjukkan lokasi yang dipilih pelapor.' : 'Cari laporan dan lihat status, penanggung jawab, biaya, serta riwayat tindak lanjut.' }}</p>
    </div>
</div>

<section class="account-management-card">
    <form method="GET" action="{{ route('admin.reports.index') }}" class="account-filter report-filter">
        @if ($barangRusakFilter)
            <input type="hidden" name="barang_rusak" value="1">
        @endif
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari judul, deskripsi, atau pelapor">
        <select name="status">
            <option value="">Semua status</option>
            @foreach (['menunggu' => 'Menunggu', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <select name="jenis_laporan">
            <option value="">Semua jenis</option>
            <option value="pelayanan" @selected(request('jenis_laporan') === 'pelayanan')>Pelayanan</option>
            <option value="infrastruktur" @selected(request('jenis_laporan') === 'infrastruktur')>Infrastruktur</option>
        </select>
        <select name="ruangan">
            <option value="">Semua ruangan</option>
            <option value="unassigned" @selected(request('ruangan') === 'unassigned')>Ruangan belum ditentukan</option>
            @foreach ($ruanganOptions as $ruangan)
                <option value="{{ $ruangan }}" @selected(request('ruangan') === $ruangan)>{{ $ruangan }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-search">Terapkan</button>
        @if (request()->query())
            <a href="{{ route('admin.reports.index') }}">Reset</a>
        @endif
    </form>

    <p>Total hasil: <strong>{{ $reports->total() }}</strong></p>
    <div class="table-wrapper">
        <table class="account-table admin-report-table">
            @if ($barangRusakFilter)
                <thead><tr><th>ID</th><th>Barang</th><th>Ruangan Kerusakan</th><th>Laporan / Deskripsi</th><th>Pelapor</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr>
                            <td>#{{ $report->id }}</td>
                            <td>{{ $report->barang ? $report->barang->kode_barang . ' — ' . $report->barang->nama_barang : 'Barang tidak ditemukan' }}</td>
                            <td>{{ $report->room?->nama_ruangan ?? $report->ruangan }}</td>
                            <td><strong>{{ $report->judul }}</strong><br>{{ Str::limit($report->deskripsi, 80) }}</td>
                            <td>{{ $report->user?->name ?? 'Akun tidak ditemukan' }}</td>
                            <td>{{ ucfirst($report->status) }}</td>
                            <td>{{ $report->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '-' }}</td>
                            <td><a href="{{ route('admin.reports.show', $report->id) }}">Lihat detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="8">Belum ada laporan barang rusak yang aktif.</td></tr>
                    @endforelse
                </tbody>
            @else
            <thead><tr><th>ID</th><th>Judul</th><th>Deskripsi</th><th>Pelapor</th><th>Penempatan Pelapor</th><th>Jenis</th><th>Tujuan</th><th>Barang</th><th>Kondisi Barang</th><th>Penanggung Jawab</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($reports as $report)
                    <tr>
                        <td>#{{ $report->id }}</td>
                        <td>{{ $report->judul }}</td>
                        <td title="{{ $report->deskripsi }}">{{ Str::limit($report->deskripsi, 60) }}</td>
                        <td>{{ $report->user?->name ?? 'Akun tidak ditemukan' }}</td>
                        <td>{{ $report->user?->ruangan?->nama_ruangan ?? 'Belum ditetapkan' }}</td>
                        <td>{{ ucfirst($report->jenis_laporan) }}</td>
                        <td>{{ $report->room?->nama_ruangan ?? $report->ruangan }}</td>
                        <td>{{ $report->barang ? $report->barang->kode_barang . ' — ' . $report->barang->nama_barang : '-' }}</td>
                        <td>{{ $report->barang ? ['baik' => 'Baik', 'rusak' => 'Rusak', 'dalam_perbaikan' => 'Dalam Perbaikan', 'tidak_aktif' => 'Tidak Aktif'][$report->barang->kondisi] : '-' }}</td>
                        <td>{{ $report->handler?->pegawai?->nama ?? $report->handler?->name ?? 'Belum ditangani' }}</td>
                        <td>{{ ucfirst($report->status) }}</td>
                        <td>{{ $report->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i') ?? '-' }}</td>
                        <td><a href="{{ route('admin.reports.show', $report->id) }}">Lihat detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="13">Tidak ada laporan yang cocok dengan filter.</td></tr>
                @endforelse
            </tbody>
            @endif
        </table>
    </div>
    @include('partials.pagination', ['paginator' => $reports])
</section>
@endsection
