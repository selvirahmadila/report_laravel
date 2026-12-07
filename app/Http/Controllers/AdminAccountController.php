<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Ruangan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminAccountController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Kelola Akun
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | Pendaftaran Akun
    |--------------------------------------------------------------------------
    */

    public function create(): View
    {
        $pegawai = Pegawai::whereDoesntHave('user')
            ->orderBy('nama')
            ->get();

        return view('admin.accounts.create', [
            'pegawai' => $pegawai,
            'ruangan' => Ruangan::options(),
        ]);
    }


    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'pegawai_id' => 'required|exists:pegawai,id',
            'role' => 'required|in:user,admin',
            'ruangan_id' => [
                'nullable',
                Rule::requiredIf($request->input('role') === 'user'),
                'exists:ruangan,id',
            ],
            'password' => 'required|string|min:8|confirmed',
        ]);

        $pegawai = Pegawai::findOrFail($validated['pegawai_id']);

        // Pastikan pegawai belum memiliki akun
        if ($pegawai->user) {
            return back()
                ->withInput()
                ->with('error', 'Pegawai tersebut sudah memiliki akun.');
        }

        User::create([
            'pegawai_id' => $pegawai->id,
            'ruangan_id' => isset($validated['ruangan_id'])
                ? Ruangan::canonicalIdFor((int) $validated['ruangan_id'])
                : null,
            'username' => $pegawai->nip,
            'password' => Hash::make($validated['password']),
            'name' => $pegawai->nama,
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('admin.users.create')
            ->with(
                'success',
                'Akun berhasil dibuat untuk ' . $pegawai->nama . '.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Form Reset Password
    |--------------------------------------------------------------------------
    */

    public function resetPasswordForm(int $id): View
    {
        $account = User::with('pegawai')->findOrFail($id);

        return view('admin.accounts.reset', [
            'account' => $account,
        ]);
    }

    public function editAccess(int $id): View
    {
        $account = User::with(['pegawai', 'ruangan'])->findOrFail($id);

        return view('admin.accounts.access', [
            'account' => $account,
            'selectedRoomId' => $account->ruangan_id === null
                ? null
                : Ruangan::canonicalIdFor((int) $account->ruangan_id),
            'ruangan' => Ruangan::options(),
        ]);
    }

    public function updateAccess(Request $request, int $id): RedirectResponse
    {
        $account = User::findOrFail($id);
        $validated = $request->validate([
            'ruangan_id' => [
                'nullable',
                Rule::requiredIf($account->role === 'user'),
                'exists:ruangan,id',
            ],
        ]);

        $roomId = $account->role === 'user' && isset($validated['ruangan_id'])
            ? Ruangan::canonicalIdFor((int) $validated['ruangan_id'])
            : null;

        if ($roomId !== $account->ruangan_id && $account->handledReports()->whereIn('status', ['menunggu', 'diproses'])->exists()) {
            return back()->withInput()->withErrors(['ruangan_id' => 'Selesaikan laporan yang sedang ditangani sebelum mengubah ruangan penempatan.']);
        }

        $account->update(['ruangan_id' => $roomId]);

        return redirect()->route('admin.users.index')->with('success', 'Ruangan penempatan akun berhasil diperbarui.');
    }


    /*
    |--------------------------------------------------------------------------
    | Reset Password
    |--------------------------------------------------------------------------
    */

    public function resetPassword(Request $request, int $id): RedirectResponse
    {
        $account = User::findOrFail($id);

        $validated = $request->validate([
            'password' => 'required|string|min:8|confirmed',
        ]);

        $account->password = Hash::make($validated['password']);
        $account->save();

        return redirect()
            ->route('admin.users.index')
            ->with(
                'success',
                'Password akun ' . $account->username . ' berhasil direset.'
            );
    }
}
