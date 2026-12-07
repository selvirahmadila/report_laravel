@extends('layouts.admin')

@section('title', 'Penempatan Ruangan - SIMPEL')

@section('content')
<div class="topbar"><div><h1>Penempatan Ruangan</h1><p>{{ $account->pegawai?->nama ?? $account->name }} · {{ $account->username }}</p></div></div>

<section class="form-card">
    @if ($account->role === 'user')
        <p>User dengan penempatan ruangan dapat menangani laporan yang masuk ke ruangan tersebut.</p>
        <form method="POST" action="{{ route('admin.users.access.update', $account->id) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label for="ruangan_id">Ruangan penempatan</label>
                <select id="ruangan_id" name="ruangan_id" required>
                    <option value="">-- Pilih Ruangan --</option>
                    @foreach ($ruangan as $room)
                        <option value="{{ $room->id }}" @selected(old('ruangan_id', $selectedRoomId) == $room->id)>{{ $room->nama_ruangan }}</option>
                    @endforeach
                </select>
                @error('ruangan_id')<small class="error-text">{{ $message }}</small>@enderror
            </div>
            <div class="form-actions">
                <a href="{{ route('admin.users.index') }}" class="btn-secondary">Kembali</a>
                <button type="submit" class="btn-submit">Simpan Penempatan</button>
            </div>
        </form>
    @else
        <p>Akun admin mengelola seluruh sistem dan tidak memerlukan penempatan ruangan.</p>
        <a href="{{ route('admin.users.index') }}" class="btn-secondary">Kembali</a>
    @endif
</section>
@endsection
