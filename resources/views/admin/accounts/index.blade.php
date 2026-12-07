@extends('layouts.admin')

@section('title', 'Kelola Akun - SIMPEL')

@section('content')

<div class="topbar">
    <div>
        <h1>Kelola Akun</h1>
        <p>
            Kelola akun pengguna RSUD PASAMAN BARAT.
        </p>
    </div>
</div>


<div class="account-management-card">

    <!-- HEADER -->
    <div class="account-management-header">

        <div>
            <h2>Daftar Akun Pengguna</h2>

            <p>
                Menampilkan seluruh akun yang telah terdaftar.
            </p>
        </div>

    </div>


    <!-- FILTER -->
    <form method="GET"
          action="{{ route('admin.users.index') }}"
          class="account-filter">

        <div class="search-box">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari berdasarkan NIP atau nama pegawai..."
            >

        </div>


        <div class="role-box">

            <select name="role">

                <option value="">Semua Role</option>

                <option value="user"
                    {{ request('role') == 'user' ? 'selected' : '' }}>
                    User
                </option>

                <option value="admin"
                    {{ request('role') == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>

            </select>

        </div>


        <button type="submit" class="btn-search">
            Cari
        </button>


        @if(request('search') || request('role'))

            <a href="{{ route('admin.users.index') }}"
               class="btn-reset">
                Reset
            </a>

        @endif

    </form>


    <!-- TOTAL -->
    <div class="account-total">

        Total akun:
                <strong>{{ $totalAkun }}</strong>

    </div>


    <!-- TABLE -->
    <div class="table-wrapper">

        <table class="account-table">

            <thead>

                <tr>

                    <th width="60">No</th>

                    <th>NIP / Username</th>

                    <th>Nama Pegawai</th>

                    <th>Ruangan Penempatan</th>
                    <th>Penanganan</th>

                    <th width="120">Role</th>

                    <th width="120">Status</th>

                    <th width="150">Aksi</th>

                </tr>

            </thead>


            <tbody>

                @forelse($accounts as $index => $account)

                    <tr>

                        <td>
                            {{ $accounts->firstItem() + $index }}
                        </td>


                        <td>
                            <strong>
                                {{ $account->username }}
                            </strong>
                        </td>


                        <td>

                            {{ $account->pegawai->nama ?? $account->name }}

                        </td>

                        <td>{{ $account->ruangan?->nama_ruangan ?? '-' }}</td>
                        <td>{{ $account->role === 'user' && $account->ruangan_id ? 'Sesuai ruangan' : '-' }}</td>


                        <td>

                            @if($account->role === 'admin')

                                <span class="role-badge role-admin">
                                    Admin
                                </span>

                            @else

                                <span class="role-badge role-user">
                                    User
                                </span>

                            @endif

                        </td>


                        <td>

                            <span class="status-badge">
                                Aktif
                            </span>

                        </td>


                        <td>

                            <a href="{{ route('admin.users.password.edit', $account->id) }}"
                               class="btn-reset-password">
                                Reset Password
                            </a>
                            <a href="{{ route('admin.users.access.edit', $account->id) }}" class="btn-reset-password">Ruangan Penempatan</a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8" class="empty-table">

                            Tidak ada akun pengguna yang ditemukan.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
    @include('partials.pagination', ['paginator' => $accounts])

</div>

@endsection
