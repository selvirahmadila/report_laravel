<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\HistoriPerbaikanBarang;
use App\Models\KategoriBarang;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminInventoryController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'integer', 'exists:kategori_barang,id'],
            'subkategori' => ['nullable', 'integer', 'exists:subkategori_barang,id'],
        ]);

        $barang = Barang::with(['kategori', 'subkategori'])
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

        return view('admin.inventory.index', [
            'barang' => $barang,
            'categories' => KategoriBarang::with('subkategori')->orderBy('nama_kategori')->get(),
            'subcategories' => \App\Models\SubkategoriBarang::with('kategori')->orderBy('nama_subkategori')->get(),
            'filters' => $filters,
            'totalBarang' => Barang::count(),
        ]);
    }

    public function create(): View
    {
        return view('admin.inventory.form', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBarang($request);
        $barang = Barang::create($validated);

        return redirect()->route('admin.inventory.show', $barang->id)->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(int $id): View
    {
        $barang = Barang::with([
            'kategori', 'subkategori',
            'historiPerbaikan.report', 'historiPerbaikan.penanggungJawab', 'historiPerbaikan.dicatatOleh',
            'reports.user', 'reports.handler.pegawai',
        ])->findOrFail($id);

        return view('admin.inventory.show', [
            'barang' => $barang,
        ]);
    }

    public function edit(int $id): View
    {
        $barang = Barang::findOrFail($id);

        return view('admin.inventory.form', $this->formData($barang));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $barang = Barang::findOrFail($id);
        $validated = $this->validateBarang($request, $barang);
        $barang->update($validated);

        return redirect()->route('admin.inventory.show', $barang->id)->with('success', 'Data barang berhasil diperbarui.');
    }

    public function maintenanceIndex(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:dilaporkan,dalam_perbaikan,selesai,tidak_dapat_diperbaiki'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);
        $recordsQuery = HistoriPerbaikanBarang::query()
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->whereHas('barang', function ($barangQuery) use ($search): void {
                    $barangQuery->where('kode_barang', 'like', "%{$search}%")
                        ->orWhere('nama_barang', 'like', "%{$search}%");
                });
            });

        $totalBiaya = (clone $recordsQuery)->sum('biaya_perbaikan');
        $records = $recordsQuery->with(['barang', 'report', 'penanggungJawab.pegawai'])
            ->latest('created_at')
            ->paginate(20)
            ->withQueryString();

        $reportRecords = Report::query()
            ->whereDoesntHave('historiPerbaikan')
            ->when($filters['status'] ?? null, function ($query, string $status): void {
                $reportStatuses = match ($status) {
                    'dilaporkan' => ['menunggu', 'dibatalkan'],
                    'dalam_perbaikan' => ['diproses'],
                    'selesai' => ['selesai'],
                    default => [],
                };

                $query->whereIn('status', $reportStatuses);
            })
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($reportQuery) use ($search): void {
                    $reportQuery->where('judul', 'like', "%{$search}%")
                        ->orWhereHas('barang', function ($barangQuery) use ($search): void {
                            $barangQuery->where('kode_barang', 'like', "%{$search}%")
                                ->orWhere('nama_barang', 'like', "%{$search}%");
                        });
                });
            })
            ->with(['barang', 'user', 'handler.pegawai', 'actions.user.pegawai'])
            ->latest('created_at')
            ->get();

        $reportCost = $reportRecords->sum(function (Report $report): float {
            $latestFinancialAction = $report->actions
                ->filter(fn ($action): bool => $action->biaya_perbaikan !== null || filled($action->sumber_dana))
                ->last();

            return (float) ($latestFinancialAction?->biaya_perbaikan ?? 0);
        });

        return view('admin.inventory.maintenance', [
            'records' => $records,
            'reportRecords' => $reportRecords,
            'filters' => $filters,
            'totalCatatan' => $records->total() + $reportRecords->count(),
            'totalBiaya' => $totalBiaya + $reportCost,
        ]);
    }

    public function storeMaintenance(Request $request, int $id): RedirectResponse
    {
        $barang = Barang::findOrFail($id);
        $validated = $request->validate([
            'report_id' => ['nullable', 'integer', 'exists:reports,id'],
            'deskripsi_kerusakan' => ['required', 'string', 'max:5000'],
            'status' => ['required', 'in:dilaporkan,dalam_perbaikan,selesai,tidak_dapat_diperbaiki'],
            'tanggal_lapor' => ['required', 'date'],
            'tanggal_perbaikan' => ['nullable', 'date', 'after_or_equal:tanggal_lapor'],
            'biaya_perbaikan' => ['nullable', 'numeric', 'min:0', 'max:9999999999999'],
            'sumber_dana' => ['nullable', 'string', 'max:150'],
            'penyedia_jasa' => ['nullable', 'string', 'max:150'],
            'penanggung_jawab_id' => ['nullable', 'integer', 'exists:users,id'],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ]);

        if (!empty($validated['report_id'])) {
            $report = Report::findOrFail($validated['report_id']);
            if ($report->barang_id !== null && (int) $report->barang_id !== $barang->id) {
                return back()->withInput()->withErrors(['report_id' => 'Laporan tersebut sudah terkait dengan barang lain.']);
            }
            if ($report->historiPerbaikan()->exists()) {
                return back()->withInput()->withErrors(['report_id' => 'Laporan tersebut sudah memiliki histori perbaikan. Perbarui catatan yang ada melalui menu Riwayat Perbaikan.']);
            }
        }

        if (($validated['status'] ?? null) === 'selesai' && empty($validated['tanggal_perbaikan'])) {
            $validated['tanggal_perbaikan'] = now();
        }

        if (!empty($validated['report_id']) && empty($validated['penanggung_jawab_id'])) {
            $validated['penanggung_jawab_id'] = Report::whereKey($validated['report_id'])->value('penindak_id');
        }

        DB::transaction(function () use ($barang, $validated, $request): void {
            if (!empty($validated['report_id'])) {
                Report::whereKey($validated['report_id'])->whereNull('barang_id')->update(['barang_id' => $barang->id]);
            }

            HistoriPerbaikanBarang::create([
                ...$validated,
                'barang_id' => $barang->id,
                'dicatat_oleh_id' => $request->user()->id,
            ]);

            $barang->update([
                'kondisi' => $this->conditionForMaintenanceStatus($validated['status']),
                'penanggung_jawab_id' => $validated['penanggung_jawab_id'] ?? $barang->penanggung_jawab_id,
            ]);
        });

        return redirect()->route('admin.inventory.show', $barang->id)->with('success', 'Histori kerusakan dan perbaikan berhasil dicatat.');
    }

    public function updateMaintenance(Request $request, int $recordId): RedirectResponse
    {
        $record = HistoriPerbaikanBarang::with('barang')->findOrFail($recordId);
        $validated = $request->validate([
            'status' => ['required', 'in:dilaporkan,dalam_perbaikan,selesai,tidak_dapat_diperbaiki'],
            'tanggal_perbaikan' => ['nullable', 'date', 'after_or_equal:' . $record->tanggal_lapor->format('Y-m-d')],
            'biaya_perbaikan' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'sumber_dana' => ['nullable', 'string', 'max:150'],
            'penyedia_jasa' => ['nullable', 'string', 'max:150'],
            'penanggung_jawab_id' => ['nullable', 'integer', 'exists:users,id'],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ]);

        if ($validated['status'] === 'selesai' && empty($validated['tanggal_perbaikan'])) {
            $validated['tanggal_perbaikan'] = now();
        }

        DB::transaction(function () use ($record, $validated): void {
            $isLatestRecord = (int) HistoriPerbaikanBarang::query()
                ->where('barang_id', $record->barang_id)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->value('id') === $record->id;

            $record->update($validated);

            if ($isLatestRecord) {
                $record->barang->update([
                    'kondisi' => $this->conditionForMaintenanceStatus($validated['status']),
                    'penanggung_jawab_id' => $validated['penanggung_jawab_id'] ?? null,
                ]);
            }
        });

        return redirect()->route('admin.inventory.maintenance')->with('success', 'Status dan biaya perbaikan berhasil diperbarui.');
    }

    public function categories(): View
    {
        return view('admin.inventory.categories', [
            'categories' => KategoriBarang::withCount('barang')
                ->with(['subkategori' => fn ($query) => $query->withCount('barang')])
                ->orderBy('nama_kategori')
                ->get(),
        ]);
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategori_barang,nama_kategori'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
        ]);
        KategoriBarang::create($validated);

        return back()->with('success', 'Kategori barang berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, int $id): RedirectResponse
    {
        $category = KategoriBarang::findOrFail($id);
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', Rule::unique('kategori_barang', 'nama_kategori')->ignore($category->id)],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
        ]);
        $category->update($validated);

        return back()->with('success', 'Kategori barang berhasil diperbarui.');
    }

    public function deleteCategory(int $id): RedirectResponse
    {
        $category = KategoriBarang::withCount(['barang', 'subkategori'])->findOrFail($id);
        if ($category->barang_count > 0 || $category->subkategori_count > 0) {
            return back()->with('error', 'Kategori yang masih memiliki barang atau subkategori tidak dapat dihapus.');
        }

        $category->delete();

        return back()->with('success', 'Kategori barang berhasil dihapus.');
    }

    public function storeSubcategory(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'integer', 'exists:kategori_barang,id'],
            'nama_subkategori' => ['required', 'string', 'max:150', Rule::unique('subkategori_barang', 'nama_subkategori')->where('kategori_id', $request->input('kategori_id'))],
        ]);
        \App\Models\SubkategoriBarang::create($validated);

        return back()->with('success', 'Subkategori berhasil ditambahkan.');
    }

    public function updateSubcategory(Request $request, int $id): RedirectResponse
    {
        $subcategory = \App\Models\SubkategoriBarang::findOrFail($id);
        $validated = $request->validate([
            'nama_subkategori' => ['required', 'string', 'max:150', Rule::unique('subkategori_barang', 'nama_subkategori')->where('kategori_id', $subcategory->kategori_id)->ignore($subcategory->id)],
        ]);
        $subcategory->update($validated);

        return back()->with('success', 'Subkategori berhasil diperbarui.');
    }

    public function deleteSubcategory(int $id): RedirectResponse
    {
        $subcategory = \App\Models\SubkategoriBarang::withCount('barang')->findOrFail($id);
        if ($subcategory->barang_count > 0) {
            return back()->with('error', 'Subkategori masih digunakan barang dan tidak dapat dihapus.');
        }
        $subcategory->delete();

        return back()->with('success', 'Subkategori berhasil dihapus.');
    }

    /** @return array<string, mixed> */
    private function formData(?Barang $barang = null): array
    {
        return [
            'barang' => $barang,
            'categories' => KategoriBarang::with('subkategori')->orderBy('nama_kategori')->get(),
        ];
    }

    private function validateBarang(Request $request, ?Barang $barang = null): array
    {
        return $request->validate([
            'kode_barang' => ['required', 'string', 'max:50', Rule::unique('barang', 'kode_barang')->ignore($barang?->id)],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori_id' => ['required', 'integer', 'exists:kategori_barang,id'],
            'subkategori_id' => ['required', 'integer', Rule::exists('subkategori_barang', 'id')->where('kategori_id', $request->input('kategori_id'))],
            'merek' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'nomor_seri' => ['nullable', 'string', 'max:150'],
            'spesifikasi' => ['nullable', 'string', 'max:5000'],
            'tanggal_perolehan' => ['nullable', 'date'],
            'harga_perolehan' => ['nullable', 'numeric', 'min:0', 'max:9999999999999'],
            'sumber_dana' => ['nullable', 'string', 'max:150'],
            'catatan' => ['nullable', 'string', 'max:5000'],
        ]);
    }

    private function conditionForMaintenanceStatus(string $status): string
    {
        return match ($status) {
            'dilaporkan' => 'rusak',
            'dalam_perbaikan' => 'dalam_perbaikan',
            'selesai' => 'baik',
            'tidak_dapat_diperbaiki' => 'tidak_aktif',
        };
    }
}
