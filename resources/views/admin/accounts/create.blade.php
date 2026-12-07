@extends('layouts.admin')

@section('title', 'Pendaftaran Akun - SIMPEL')

@section('content')

<div class="topbar">

    <div>
        <h1>Pendaftaran Akun</h1>

        <p>
            Membuat akun pengguna berdasarkan data pegawai.
        </p>
    </div>

</div>


@if(session('success'))

    <div class="alert alert-success">
        {{ session('success') }}
    </div>

@endif


@if(session('error'))

    <div class="alert alert-error">
        {{ session('error') }}
    </div>

@endif


<div class="form-card">

    <h2>Form Pendaftaran Akun</h2>

    <p>
        Pilih pegawai, tentukan role akun, kemudian buat password.
    </p>


    <form
        action="{{ route('admin.users.store') }}"
        method="POST"
    >

        @csrf


        {{-- CARI PEGAWAI --}}
        <div class="form-group">

            <label for="search_pegawai">
                Cari Pegawai
            </label>

            <input
                type="text"
                id="search_pegawai"
                placeholder="Cari berdasarkan NIP atau nama pegawai..."
            >

        </div>


        {{-- PEGAWAI --}}
        <div class="form-group">

            <label for="pegawai_id">
                Pegawai
            </label>

            <select
                name="pegawai_id"
                id="pegawai_id"
                required
            >

                <option value="">
                    -- Pilih Pegawai --
                </option>

                @foreach($pegawai as $item)

                    <option
                        value="{{ $item->id }}"
                        data-search="{{ strtolower($item->nip . ' ' . $item->nama) }}"
                        {{ old('pegawai_id') == $item->id ? 'selected' : '' }}
                    >
                        {{ $item->nip }} - {{ $item->nama }}
                    </option>

                @endforeach

            </select>

            @error('pegawai_id')

                <small class="error-text">
                    {{ $message }}
                </small>

            @enderror

        </div>

        <div class="form-group" id="room-group">
            <label for="ruangan_id">Ruangan Penempatan</label>
            <select name="ruangan_id" id="ruangan_id">
                <option value="">-- Pilih Ruangan --</option>
                @foreach ($ruangan as $item)
                    <option value="{{ $item->id }}" {{ old('ruangan_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->nama_ruangan }}
                    </option>
                @endforeach
            </select>
            <small>User akan melihat dan dapat menangani laporan yang masuk ke ruangan penempatannya.</small>
            @error('ruangan_id')<small class="error-text">{{ $message }}</small>@enderror
        </div>

        {{-- ROLE --}}
        <div class="form-group">

            <label for="role">
                Role Akun
            </label>

            <select
                name="role"
                id="role"
                required
            >

                <option value="">
                    -- Pilih Role --
                </option>

                <option
                    value="user"
                    {{ old('role') == 'user' ? 'selected' : '' }}
                >
                    User
                </option>

                <option
                    value="admin"
                    {{ old('role') == 'admin' ? 'selected' : '' }}
                >
                    Admin
                </option>

            </select>

            @error('role')

                <small class="error-text">
                    {{ $message }}
                </small>

            @enderror

        </div>


        {{-- PASSWORD --}}
        <div class="form-group">

            <label for="password">
                Password
            </label>

            <input
                type="password"
                name="password"
                id="password"
                required
                minlength="8"
                placeholder="Masukkan password"
            >

            @error('password')

                <small class="error-text">
                    {{ $message }}
                </small>

            @enderror

        </div>


        {{-- KONFIRMASI PASSWORD --}}
        <div class="form-group">

            <label for="password_confirmation">
                Konfirmasi Password
            </label>

            <input
                type="password"
                name="password_confirmation"
                id="password_confirmation"
                required
                minlength="8"
                placeholder="Ulangi password"
            >

        </div>


        {{-- ACTION --}}
        <div class="form-actions">

            <a
                href="{{ route('admin.dashboard') }}"
                class="btn-secondary"
            >
                Batal
            </a>

            <button
                type="submit"
                class="btn-submit"
            >
                Buat Akun
            </button>

        </div>

    </form>

</div>


<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('search_pegawai');
    const selectPegawai = document.getElementById('pegawai_id');
    const roleSelect = document.getElementById('role');
    const roomGroup = document.getElementById('room-group');

    function updateRoleFields() {
        roomGroup.hidden = roleSelect.value !== 'user';
    }

    roleSelect.addEventListener('change', updateRoleFields);
    updateRoleFields();

    searchInput.addEventListener('input', function () {

        const keyword = this.value.toLowerCase().trim();

        const options = selectPegawai.querySelectorAll('option');

        options.forEach(function (option) {

            if (!option.value) {
                option.style.display = '';
                return;
            }

            const text = option.dataset.search || '';

            option.style.display =
                text.includes(keyword)
                    ? ''
                    : 'none';

        });

    });

});

</script>

@endsection
