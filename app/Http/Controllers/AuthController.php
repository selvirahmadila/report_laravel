<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $credentials['username'])->first();

        if ($user && $this->verifyPassword($user, $credentials['password'])) {
            $destinations = [
                'user' => 'user.dashboard',
                'admin' => 'admin.dashboard',
            ];

            if (! isset($destinations[$user->role])) {
                Auth::logout();

                return back()->withErrors([
                    'username' => 'Peran akun tidak memiliki dashboard.',
                ])->onlyInput('username');
            }

            Auth::guard('web')->logout();
            Auth::guard($user->role)->login($user);
            $request->session()->migrate(true);

            $path = route($destinations[$user->role], absolute: false);

            return redirect()->to($request->getSchemeAndHttpHost().$path);
        }

        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }

    private function verifyPassword(User $user, string $password): bool
    {
        $storedPassword = (string) $user->password;

        if (password_verify($password, $storedPassword)) {
            return true;
        }

        if (! hash_equals($storedPassword, $password)) {
            return false;
        }

        $user->forceFill([
            'password' => Hash::make($password),
        ])->save();

        return true;
    }

    public function logout(Request $request): RedirectResponse
    {
        $role = $request->user()?->role;

        if (is_string($role) && array_key_exists($role, config('auth.guards'))) {
            Auth::guard($role)->logout();
        } else {
            Auth::logout();
        }

        Auth::guard('web')->logout();

        $request->session()->migrate(true);

        return redirect()->route('login');
    }
}
