<?php

namespace App\Services;

use App\Models\Bahan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use Throwable;

class SupplierService
{
    public function ambilHarga(): ?array
    {
        $url = config('services.supplier.url');
        $key = config('services.supplier.key');

        if (!$url || !$key) {
            return null;
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders([
                    'X-API-Key' => $key,
                ])
                ->timeout(10)
                ->get($url);

            if (!$response->successful()) {
                return null;
            }

            $data = $response->json();

            if (!isset($data['data']) || !is_array($data['data'])) {
                return null;
            }

            return $data;
        } catch (Throwable $e) {
            return null;
        }
    }

    public function sinkronkanHarga(): array
    {
        $hasil = $this->ambilHarga();

        if (!$hasil) {
            return [
                'berhasil' => false,
                'pesan' => 'Supplier API tidak dapat dihubungi.',
                'diperbarui' => 0,
                'dilewati' => 0,
            ];
        }

        $tanggal = $hasil['diperbarui'] ?? now()->toDateString();

        $jumlahDiperbarui = 0;
        $jumlahDilewati = 0;

        DB::transaction(function () use (
            $hasil,
            $tanggal,
            &$jumlahDiperbarui,
            &$jumlahDilewati
        ) {
            foreach ($hasil['data'] as $item) {
                if (
                    !isset($item['nama']) ||
                    !isset($item['satuan_dasar']) ||
                    !isset($item['harga_per_satuan']) ||
                    !is_numeric($item['harga_per_satuan']) ||
                    $item['harga_per_satuan'] < 0
                ) {
                    $jumlahDilewati++;
                    continue;
                }

                $nama = strtolower(trim($item['nama']));

                $bahan = Bahan::whereRaw(
                    'LOWER(TRIM(nama)) = ?',
                    [$nama]
                )->lockForUpdate()->first();

                if (!$bahan) {
                    $jumlahDilewati++;
                    continue;
                }

                $satuanDatabase = strtolower(trim($bahan->satuan_dasar));
                $satuanSupplier = strtolower(trim($item['satuan_dasar']));

                if (
                    $satuanDatabase === 'gr' &&
                    $satuanSupplier === 'g'
                ) {
                    $satuanDatabase = 'g';
                }

                if ($satuanDatabase !== $satuanSupplier) {
                    $jumlahDilewati++;
                    continue;
                }

                $bahan->harga_per_satuan_dasar = $item['harga_per_satuan'];
                $bahan->harga_diperbarui_pada = Carbon::parse($tanggal)->startOfDay();
                $bahan->save();

                $jumlahDiperbarui++;
            }
        });

        return [
            'berhasil' => true,
            'tanggal' => $tanggal,
            'diperbarui' => $jumlahDiperbarui,
            'dilewati' => $jumlahDilewati,
        ];
    }
}
