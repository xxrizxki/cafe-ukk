<?php

namespace Database\Seeders;

use App\Models\Bahan;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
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

    public function run(): void
    {
        $folder = database_path('data/kafe');

        $bahanRows = $this->readCsv(
            $folder . '/Data_awal/bahan.csv'
        );

        $stokRows = $this->readCsv(
            $folder . '/Data_Seeder_CSV/seed_stok_demo.csv'
        );

        $diperbarui = 0;
        $dilewati = 0;

        foreach ($stokRows as $row) {
            $nama = trim($row['nama_bahan']);

            $bahan = Bahan::where('nama', $nama)->first();

            if (! $bahan) {
                $dilewati++;

                $this->command?->warn(
                    "Bahan tidak ditemukan: {$nama}"
                );

                continue;
            }

            $dataAwal = null;

            foreach ($bahanRows as $bahanRow) {
                if (
                    strtolower(trim($bahanRow['nama_bahan']))
                    === strtolower($nama)
                ) {
                    $dataAwal = $bahanRow;
                    break;
                }
            }

            if (! $dataAwal) {
                $dilewati++;
                continue;
            }

            try {
                $unitDemo = $this->normalizeUnit($row['satuan']);
                $unitAwal = $this->normalizeUnit($dataAwal['satuan']);
            } catch (\RuntimeException $e) {
                $dilewati++;

                $this->command?->warn($e->getMessage());

                continue;
            }

            if (
                $unitDemo['unit'] !== $bahan->satuan_dasar ||
                $unitAwal['unit'] !== $bahan->satuan_dasar
            ) {
                $dilewati++;

                $this->command?->warn(
                    "Satuan stok demo tidak cocok: {$nama}"
                );

                continue;
            }

            $stokAwal = (float) $dataAwal['stok_awal']
                * $unitAwal['factor'];

            // Jangan menimpa stok yang sudah berubah.
            if (
                abs((float) $bahan->stok - $stokAwal)
                > 0.000001
            ) {
                $dilewati++;

                $this->command?->warn(
                    "Stok {$nama} sudah berubah, demo dilewati."
                );

                continue;
            }

            $bahan->stok = (float) $row['jumlah']
                * $unitDemo['factor'];

            $bahan->save();

            $diperbarui++;
        }

        $this->command?->newLine();

        $this->command?->info(
            "Stok demo diperbarui: {$diperbarui}"
        );

        $this->command?->info(
            "Stok demo dilewati: {$dilewati}"
        );
    }
}
