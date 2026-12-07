<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\HistoriLetakBarang;
use App\Models\KategoriBarang;
use App\Models\SubkategoriBarang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use LogicException;

class MasterBarangRsudSeeder extends Seeder
{
    private const SAMPLE_CODES = [
        'CONTOH-IT-001', 'CONTOH-IT-002', 'CONTOH-IT-003',
        'CONTOH-MED-001', 'CONTOH-MED-002', 'CONTOH-MEB-001', 'CONTOH-MEB-002',
    ];

    public function run(): void
    {
        $source = database_path('seeders/data/master_barang_rsud.json');
        $master = json_decode(file_get_contents($source), true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($master): void {
            $sampleItems = Barang::query()->whereIn('kode_barang', self::SAMPLE_CODES)->get();
            $sampleIds = $sampleItems->modelKeys();

            if ($sampleIds !== []) {
                if (DB::table('reports')->whereIn('barang_id', $sampleIds)->exists()
                    || DB::table('histori_perbaikan_barang')->whereIn('barang_id', $sampleIds)->exists()) {
                    throw new LogicException('Data contoh barang telah digunakan laporan atau histori perbaikan, sehingga tidak dapat dihapus otomatis.');
                }

                HistoriLetakBarang::query()->whereIn('barang_id', $sampleIds)->delete();
                Barang::query()->whereIn('id', $sampleIds)->delete();
            }

            $categoryIds = [];
            foreach ($master['categories'] as $categoryData) {
                $category = KategoriBarang::query()->firstOrCreate(
                    ['nama_kategori' => $categoryData['name']],
                );
                $categoryIds[$categoryData['name']] = $category->id;
            }

            $subcategoryIds = [];
            foreach ($master['items'] as $itemData) {
                $categoryId = $categoryIds[$itemData['category']];
                $subcategory = SubkategoriBarang::query()->firstOrCreate([
                    'kategori_id' => $categoryId,
                    'nama_subkategori' => $itemData['subcategory'],
                ]);
                $subcategoryIds[$itemData['category'] . '|' . $itemData['subcategory']] = $subcategory->id;
            }

            foreach ($master['items'] as $itemData) {
                Barang::query()->firstOrCreate(
                    ['kode_barang' => $itemData['code']],
                    [
                        'nama_barang' => $itemData['name'],
                        'kategori_id' => $categoryIds[$itemData['category']],
                        'subkategori_id' => $subcategoryIds[$itemData['category'] . '|' . $itemData['subcategory']],
                    ],
                );
            }

            foreach (['Perangkat IT dan Jaringan', 'Peralatan Medis', 'Mebel dan Perlengkapan'] as $sampleCategoryName) {
                $sampleCategory = KategoriBarang::query()->where('nama_kategori', $sampleCategoryName)->first();
                if ($sampleCategory !== null && !$sampleCategory->barang()->exists() && !$sampleCategory->subkategori()->exists()) {
                    $sampleCategory->delete();
                }
            }
        });
    }
}
