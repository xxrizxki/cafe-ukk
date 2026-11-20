<?php

namespace App\Console\Commands;

use App\Models\Bahan;
use App\Models\KategoriMenu;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportKafeCsv extends Command
{
    protected $signature = 'app:import-kafe-csv';

    protected $description = 'Import data awal kafe dari file CSV';

    private function readCsv(string $path): array
    {
        if (! file_exists($path)) {
            throw new \RuntimeException("File tidak ditemukan: {$path}");
        }

        $file = fopen($path, 'r');

        if (! $file) {
            throw new \RuntimeException("File gagal dibuka: {$path}");
        }

        $header = fgetcsv($file);

        if (! $header) {
            fclose($file);
            throw new \RuntimeException("File CSV kosong: {$path}");
        }

        $header = array_map(
            fn ($value) => strtolower(trim($value)),
            $header
        );

        $rows = [];

        while (($data = fgetcsv($file)) !== false) {
            if (count($data) !== count($header)) {
                continue;
            }

            $rows[] = array_combine($header, $data);
        }

        fclose($file);

        return $rows;
    }

    private function normalizeName(string $nama): string
    {
        $nama = Str::ascii($nama);
        $nama = strtolower(trim($nama));

        return preg_replace('/[^a-z0-9]/', '', $nama) ?? '';
    }

    // Pencarian persis untuk master bahan dari CSV.
    private function cariBahanPersis(string $nama): ?Bahan
    {
        $namaCari = $this->normalizeName($nama);

        if ($namaCari === '') {
            return null;
        }

        foreach (Bahan::all() as $bahan) {
            if ($this->normalizeName($bahan->nama) === $namaCari) {
                return $bahan;
            }
        }

        return null;
    }

    // Fuzzy matching hanya untuk nama bahan dalam CSV resep.
    private function cariBahan(string $nama): ?Bahan
    {
        $namaCari = $this->normalizeName($nama);

        if ($namaCari === '') {
            return null;
        }

        $daftarBahan = Bahan::all();

        // Prioritaskan nama yang cocok setelah normalisasi.
        foreach ($daftarBahan as $bahan) {
            if ($this->normalizeName($bahan->nama) === $namaCari) {
                return $bahan;
            }
        }

        $terbaik = null;
        $skorTerbaik = 0;
        $skorKedua = 0;

        foreach ($daftarBahan as $bahan) {
            $namaPembanding = $this->normalizeName($bahan->nama);

            if ($namaPembanding === '') {
                continue;
            }

            // Angka harus sama agar ukuran atau varian tidak tertukar.
            $angkaCari = preg_replace('/\D/', '', $namaCari);
            $angkaPembanding = preg_replace('/\D/', '', $namaPembanding);

            if ($angkaCari !== $angkaPembanding) {
                continue;
            }

            $panjang = max(
                strlen($namaCari),
                strlen($namaPembanding)
            );

            $jarak = levenshtein($namaCari, $namaPembanding);

            $skor = (1 - ($jarak / $panjang)) * 100;

            if ($skor > $skorTerbaik) {
                $skorKedua = $skorTerbaik;
                $skorTerbaik = $skor;
                $terbaik = $bahan;
            } elseif ($skor > $skorKedua) {
                $skorKedua = $skor;
            }
        }

        // Harus cukup mirip dan tidak boleh ambigu.
        if (
            $skorTerbaik >= 88 &&
            ($skorTerbaik - $skorKedua) >= 5
        ) {
            return $terbaik;
        }

        return null;
    }

    private function importKategori(array $rows): int
    {
        $count = 0;

        foreach ($rows as $row) {
            KategoriMenu::updateOrCreate(
                ['nama' => trim($row['nama_kategori'])],
                ['kode' => trim($row['kode_kategori'])]
            );

            $count++;
        }

        return $count;
    }

    private function normalizeUnit(string $unit): array
    {
        return match (strtolower(trim($unit))) {
            'kg' => ['unit' => 'g', 'factor' => 1000],
            'liter', 'l' => ['unit' => 'ml', 'factor' => 1000],
            'g', 'gr' => ['unit' => 'g', 'factor' => 1],
            'ml' => ['unit' => 'ml', 'factor' => 1],
            'pcs' => ['unit' => 'pcs', 'factor' => 1],
            default => throw new \RuntimeException(
                "Satuan tidak dikenal: {$unit}"
            ),
        };
    }

    private function importBahan(array $rows): array
    {
        $baru = 0;
        $diperbarui = 0;

        foreach ($rows as $row) {
            $kode = trim($row['kode']);
            $nama = trim($row['nama_bahan']);

            $stokAwal = (float) $row['stok_awal'];
            $hargaAwal = (float) $row['harga_per_satuan'];

            $normalisasi = $this->normalizeUnit($row['satuan']);

            $faktor = $normalisasi['factor'];

            $stokDasar = $stokAwal * $faktor;
            $hargaDasar = $hargaAwal / $faktor;

            // Cari berdasarkan kode terlebih dahulu.
            $bahan = Bahan::where('kode', $kode)->first();

            // Jika kode tidak ditemukan, cari nama secara persis.
            if (! $bahan) {
                $bahan = $this->cariBahanPersis($nama);
            }

            $isNew = ! $bahan;

            if ($isNew) {
                $bahan = new Bahan();
                $bahan->batas_minimum = 0;
                $baru++;
            } else {
                $diperbarui++;
            }

            $isiStokAwal = $isNew || ! $bahan->kode;

            $bahan->kode = $kode;
            $bahan->nama = $nama;
            $bahan->satuan_dasar = $normalisasi['unit'];
            $bahan->harga_per_satuan_dasar = $hargaDasar;

            if ($isiStokAwal) {
                $bahan->stok = $stokDasar;
            }

            $bahan->save();
        }

        return [
            'baru' => $baru,
            'diperbarui' => $diperbarui,
        ];
    }

    private function importMenu(array $rows): array
    {
        $baru = 0;
        $diperbarui = 0;
        $dilewati = 0;

        foreach ($rows as $row) {
            $kode = trim($row['kode']);
            $nama = trim($row['nama_menu']);
            $namaKategori = trim($row['kategori']);

            $kategori = KategoriMenu::where(
                'nama',
                $namaKategori
            )->first();

            if (! $kategori) {
                $dilewati++;
                $this->warn("Kategori tidak ditemukan: {$namaKategori}");
                continue;
            }

            $menu = Menu::where('kode', $kode)->first();

            if (! $menu) {
                $menu = Menu::where('nama', $nama)->first();
            }

            $isNew = ! $menu;

            if ($isNew) {
                $menu = new Menu();
                $menu->is_aktif = true;
                $baru++;
            } else {
                $diperbarui++;
            }

            $menu->kode = $kode;
            $menu->nama = $nama;
            $menu->kategori_menu_id = $kategori->id;
            $menu->harga_jual = (float) $row['harga_jual'];

            $menu->save();
        }

        return [
            'baru' => $baru,
            'diperbarui' => $diperbarui,
            'dilewati' => $dilewati,
        ];
    }

    private function importResep(array $rows): array
    {
        $baru = 0;
        $diperbarui = 0;
        $dilewati = 0;

        foreach ($rows as $row) {
            $kodeMenu = trim($row['kode_menu']);
            $namaBahan = trim($row['nama_bahan']);

            $menu = Menu::where('kode', $kodeMenu)->first();

            if (! $menu) {
                $dilewati++;
                $this->warn("Menu tidak ditemukan: {$kodeMenu}");
                continue;
            }

            // Fuzzy matching hanya digunakan di bagian resep.
            $bahan = $this->cariBahan($namaBahan);

            if (! $bahan) {
                $dilewati++;
                $this->warn(
                    "Bahan tidak ditemukan atau pencocokan ambigu: {$namaBahan} ({$kodeMenu})"
                );
                continue;
            }

            try {
                $normalisasi = $this->normalizeUnit($row['satuan']);
            } catch (\RuntimeException $e) {
                $dilewati++;
                $this->warn($e->getMessage());
                continue;
            }

            if ($normalisasi['unit'] !== $bahan->satuan_dasar) {
                $dilewati++;
                $this->warn("Satuan tidak cocok: {$namaBahan}");
                continue;
            }

            $takaran = (float) $row['takaran']
                * $normalisasi['factor'];

            $resep = Resep::where('menu_id', $menu->id)
                ->where('bahan_id', $bahan->id)
                ->first();

            if ($resep) {
                $resep->takaran = $takaran;
                $resep->save();

                $diperbarui++;
            } else {
                Resep::create([
                    'menu_id' => $menu->id,
                    'bahan_id' => $bahan->id,
                    'takaran' => $takaran,
                ]);

                $baru++;
            }
        }

        return [
            'baru' => $baru,
            'diperbarui' => $diperbarui,
            'dilewati' => $dilewati,
        ];
    }

    public function handle(): int
    {
        $folder = database_path('data/kafe');

        try {
            $bahan = $this->readCsv(
                $folder.'/Data_awal/bahan.csv'
            );

            $menu = $this->readCsv(
                $folder.'/Data_awal/menu.csv'
            );

            $resep = $this->readCsv(
                $folder.'/Data_awal/resep.csv'
            );

            $kategori = $this->readCsv(
                $folder.'/Data_Seeder_CSV/master_kategori_menu.csv'
            );
        } catch (\RuntimeException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $this->info('Semua file CSV berhasil dibaca.');

        $this->table(
            ['File', 'Jumlah Baris'],
            [
                ['bahan.csv', count($bahan)],
                ['menu.csv', count($menu)],
                ['resep.csv', count($resep)],
                ['master_kategori_menu.csv', count($kategori)],
            ]
        );

        $jumlahKategori = $this->importKategori($kategori);
        $hasilBahan = $this->importBahan($bahan);
        $hasilMenu = $this->importMenu($menu);
        $hasilResep = $this->importResep($resep);

        $this->newLine();

        $this->info("Kategori diproses: {$jumlahKategori}");

        $this->info("Bahan baru: {$hasilBahan['baru']}");
        $this->info("Bahan diperbarui: {$hasilBahan['diperbarui']}");

        $this->info("Menu baru: {$hasilMenu['baru']}");
        $this->info("Menu diperbarui: {$hasilMenu['diperbarui']}");
        $this->info("Menu dilewati: {$hasilMenu['dilewati']}");

        $this->info("Resep baru: {$hasilResep['baru']}");
        $this->info("Resep diperbarui: {$hasilResep['diperbarui']}");
        $this->info("Resep dilewati: {$hasilResep['dilewati']}");

        return self::SUCCESS;
    }
}
