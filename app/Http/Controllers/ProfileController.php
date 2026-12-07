<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user()->load('ruangan');

        return view($user->role . '.profile', [
            'user' => $user,
            'ruangan' => $user->role === 'user' ? Ruangan::options() : collect(),
            'selectedRoomId' => $user->role === 'user' && $user->ruangan_id !== null
                ? Ruangan::canonicalIdFor((int) $user->ruangan_id)
                : null,
        ]);
    }

    public function updatePlacement(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ruangan_id' => ['required', 'integer', 'exists:ruangan,id'],
        ]);

        $user = $request->user();
        $roomId = Ruangan::canonicalIdFor((int) $validated['ruangan_id']);
        $currentRoomId = $user->ruangan_id === null
            ? null
            : Ruangan::canonicalIdFor((int) $user->ruangan_id);

        if ($roomId !== $currentRoomId && $user->handledReports()->whereIn('status', ['menunggu', 'diproses'])->exists()) {
            return back()->withInput()->withErrors([
                'ruangan_id' => 'Selesaikan laporan yang sedang Anda tangani sebelum mengubah ruangan penempatan.',
            ]);
        }

        $user->update(['ruangan_id' => $roomId]);

        return redirect()
            ->route('user.profile')
            ->with('success', 'Ruangan penempatan berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();
        $user->forceFill([
            'password' => Hash::make($validated['password']),
        ])->save();

        return redirect()
            ->route($user->role . '.profile')
            ->with('success', 'Password berhasil diperbarui.');
    }
}
