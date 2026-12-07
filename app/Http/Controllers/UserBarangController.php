<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\KategoriBarang;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserBarangController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'integer', 'exists:kategori_barang,id'],
            'subkategori' => ['nullable', 'integer', 'exists:subkategori_barang,id'],
        ]);

        $barang = Barang::with(['kategori', 'subkategori', 'penanggungJawab.pegawai'])
            ->where('kondisi', '!=', 'tidak_aktif')
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($itemQuery) use ($search): void {
                    $itemQuery->where('kode_barang', 'like', "%{$search}%")
                        ->orWhere('nama_barang', 'like', "%{$search}%")
                        ->orWhere('nomor_seri', 'like', "%{$search}%");
                });
            })
            ->when($filters['kategori'] ?? null, fn ($query, int $categoryId) => $query->where('kategori_id', $categoryId))
            ->when($filters['subkategori'] ?? null, fn ($query, int $subcategoryId) => $query->where('subkategori_id', $subcategoryId))
            ->orderBy('nama_barang')
            ->paginate(20)
            ->withQueryString();

        return view('user.inventory.index', [
            'barang' => $barang,
            'categories' => KategoriBarang::orderBy('nama_kategori')->get(),
            'subcategories' => \App\Models\SubkategoriBarang::with('kategori')->orderBy('nama_subkategori')->get(),
            'filters' => $filters,
        ]);
    }
}
