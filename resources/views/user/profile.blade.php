@extends('layouts.user')

@section('title', 'Profil Saya - SIMPEL')

@section('content')
<div class="dashboard-topbar"><div><h1>Profil Saya</h1><p>Informasi akun dan pengaturan password.</p></div></div>
<section class="report-card">
    <dl class="detail-list">
        <dt>Nama</dt><dd>{{ $user->pegawai?->nama ?? $user->name }}</dd>
        <dt>NIP / Username</dt><dd>{{ $user->pegawai?->nip ?? $user->username }}</dd>
        <dt>Ruangan penempatan</dt><dd>{{ $user->ruangan?->nama_ruangan ?? 'Belum ditetapkan' }}</dd>
        <dt>Role</dt><dd>{{ ucfirst($user->role) }}</dd>
    </dl>

    <form action="{{ route('user.profile.placement') }}" method="POST" class="profile-placement-form">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="ruangan_id">Atur ruangan penempatan</label>
            <select id="ruangan_id" name="ruangan_id" required>
                <option value="">-- Pilih ruangan penempatan --</option>
                @foreach ($ruangan as $room)
                    <option value="{{ $room->id }}" @selected(old('ruangan_id', $selectedRoomId) == $room->id)>
                        {{ $room->nama_ruangan }}
                    </option>
                @endforeach
            </select>
            @error('ruangan_id')<small class="error-text">{{ $message }}</small>@enderror
        </div>
        <button type="submit" class="btn-submit">Simpan Penempatan</button>
    </form>

    <h2>Ubah Password</h2>
    <form action="{{ route('user.profile.update') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group"><label for="current_password">Password saat ini</label><input id="current_password" name="current_password" type="password" required autocomplete="current-password"></div>
        <div class="form-group"><label for="password">Password baru</label><input id="password" name="password" type="password" required minlength="8" autocomplete="new-password">@error('password')<small>{{ $message }}</small>@enderror</div>
        <div class="form-group"><label for="password_confirmation">Ulangi password baru</label><input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password"></div>
        <button type="submit" class="btn-submit">Simpan Password</button>
    </form>
</section>
@endsection
