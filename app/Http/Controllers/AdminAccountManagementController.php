<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAccountManagementController extends Controller
{
    public function kelola(Request $request): View
    {
        $request->validate([
            'search' => 'nullable|string|max:100',
            'role' => 'nullable|in:user,admin',
        ]);

        $query = User::query()
            ->with(['pegawai', 'ruangan']);

        /*
        |--------------------------------------------------------------------------
        | Pencarian
        |--------------------------------------------------------------------------
        */

        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where('username', 'like', '%' . $search . '%')
                    ->orWhere('name', 'like', '%' . $search . '%');

            });
        }


        /*
        |--------------------------------------------------------------------------
        | Filter Role
        |--------------------------------------------------------------------------
        */

        if ($request->filled('role')) {

            $query->where('role', $request->role);

        }


        /*
        |--------------------------------------------------------------------------
        | Urutan
        |--------------------------------------------------------------------------
        */

        $accounts = $query
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | Total
        |--------------------------------------------------------------------------
        */

        return view('admin.accounts.index', [
            'accounts' => $accounts,
            'totalAkun' => $accounts->total(),
        ]);
    }
}
