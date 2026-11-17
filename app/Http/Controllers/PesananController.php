<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Models\PesananItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    // Menampilkan daftar pesanan
    public function index()
    {
        $pesanans = Pesanan::with('user')
            ->orderByDesc('created_at')
            ->get();

        return view('pesanan.index', compact('pesanans'));
    }

    // Menampilkan form pembuatan pesanan
    public function create()
    {
        $menus = Menu::with('daftarResep.bahan')
            ->orderBy('nama')
            ->get();

        foreach ($menus as $menu) {
            if (!$menu->is_aktif) {
                $menu->status_ketersediaan = 'Nonaktif';
            } elseif ($menu->daftarResep->isEmpty()) {
                $menu->status_ketersediaan = 'Belum ada resep';
            } else {
                $tersedia = true;

                foreach ($menu->daftarResep as $resep) {
                    if (
                        (float) $resep->bahan->stok
                        < (float) $resep->takaran
                    ) {
                        $tersedia = false;
                        break;
                    }
                }

                $menu->status_ketersediaan = $tersedia
                    ? 'Tersedia'
                    : 'Habis';
            }

            $menu->bisa_dipesan =
                $menu->status_ketersediaan === 'Tersedia';
        }

        return view('pesanan.create', compact('menus'));
    }

    // Menyimpan pesanan dan mengurangi stok bahan
    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_meja' => [
                'nullable',
                'integer',
                'between:1,10',
            ],
            'metode_bayar' => [
                'required',
                'in:Tunai,QRIS',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.menu_id' => [
                'required',
                'integer',
                'distinct',
                'exists:menu,id',
            ],
            'items.*.jumlah' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $pesanan = DB::transaction(function () use ($data) {
            $menuIds = collect($data['items'])
                ->pluck('menu_id')
                ->all();

            $menus = Menu::whereIn('id', $menuIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $menus->load('daftarResep.bahan');

            $kebutuhanBahan = [];
            $rincianItem = [];

            foreach ($data['items'] as $item) {
                $menu = $menus->get($item['menu_id']);

                if (!$menu || !$menu->is_aktif) {
                    throw ValidationException::withMessages([
                        'items' => 'Menu tidak aktif atau tidak ditemukan.',
                    ]);
                }

                if ($menu->daftarResep->isEmpty()) {
                    throw ValidationException::withMessages([
                        'items' => 'Menu ' . $menu->nama
                            . ' belum memiliki resep.',
                    ]);
                }

                $jumlahPorsi = (int) $item['jumlah'];
                $snapshotBahan = [];

                foreach ($menu->daftarResep as $resep) {
                    $bahanId = $resep->bahan_id;

                    $jumlahBahan = round(
                        (float) $resep->takaran * $jumlahPorsi,
                        3
                    );

                    $kebutuhanBahan[$bahanId] = round(
                        ($kebutuhanBahan[$bahanId] ?? 0)
                        + $jumlahBahan,
                        3
                    );

                    $snapshotBahan[] = [
                        'bahan_id' => $bahanId,
                        'nama' => $resep->bahan->nama,
                        'jumlah' => $jumlahBahan,
                        'satuan' => $resep->bahan->satuan_dasar,
                    ];
                }

                $rincianItem[] = [
                    'menu' => $menu,
                    'jumlah' => $jumlahPorsi,
                    'rincian_bahan' => $snapshotBahan,
                ];
            }

            // Mengunci stok bahan agar tidak berubah saat transaksi
            $bahans = Bahan::whereIn(
                'id',
                array_keys($kebutuhanBahan)
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $kekurangan = [];

            foreach ($kebutuhanBahan as $bahanId => $jumlahDibutuhkan) {
                $bahan = $bahans->get($bahanId);

                if (
                    !$bahan ||
                    (float) $bahan->stok + 0.000001 < $jumlahDibutuhkan
                ) {
                    if ($bahan) {
                        $kekurangan[] = $bahan->nama
                            . ' (butuh ' . $jumlahDibutuhkan
                            . ' ' . $bahan->satuan_dasar
                            . ', tersedia ' . $bahan->stok
                            . ' ' . $bahan->satuan_dasar . ')';
                    } else {
                        $kekurangan[] = 'Bahan dengan ID '
                            . $bahanId . ' tidak ditemukan';
                    }
                }
            }

            if (!empty($kekurangan)) {
                throw ValidationException::withMessages([
                    'items' => 'Stok bahan tidak mencukupi: '
                        . implode(', ', $kekurangan),
                ]);
            }

            // Menghitung subtotal, service, pajak, dan total
            $subtotal = 0;

            foreach ($rincianItem as $item) {
                $harga = (float) $item['menu']->harga_jual;

                $subtotal += round(
                    $harga * $item['jumlah'],
                    2
                );
            }

            $subtotal = round($subtotal, 2);
            $biayaService = round($subtotal * 0.05, 2);
            $pajak = round(
                ($subtotal + $biayaService) * 0.10,
                2
            );

            $total = round(
                $subtotal + $biayaService + $pajak,
                2
            );

            // Membuat data pesanan
            $pesanan = Pesanan::create([
                'user_id' => auth()->id(),
                'nomor_meja' => $data['nomor_meja'] ?? null,
                'metode_bayar' => $data['metode_bayar'],
                'status' => 'Baru',
                'subtotal' => $subtotal,
                'biaya_service' => $biayaService,
                'pajak' => $pajak,
                'total' => $total,
            ]);

            // Menyimpan item dan snapshot bahan
            foreach ($rincianItem as $item) {
                $menu = $item['menu'];

                PesananItem::create([
                    'pesanan_id' => $pesanan->id,
                    'menu_id' => $menu->id,
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $menu->harga_jual,
                    'subtotal' => round(
                        (float) $menu->harga_jual * $item['jumlah'],
                        2
                    ),
                    'rincian_bahan' => $item['rincian_bahan'],
                ]);
            }

            // Mengurangi stok bahan
            foreach ($kebutuhanBahan as $bahanId => $jumlah) {
                $bahans->get($bahanId)->decrement('stok', $jumlah);
            }

            return $pesanan;
        });

        return redirect()
            ->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    // Menampilkan struk pesanan
    public function show(Pesanan $pesanan)
    {
        $pesanan->load([
            'user',
            'daftarItem.menu',
        ]);

        return view('pesanan.show', compact('pesanan'));
    }

    // Mengubah status pesanan
    public function updateStatus(Pesanan $pesanan)
    {
        DB::transaction(function () use ($pesanan) {
            $pesanan = Pesanan::whereKey($pesanan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pesanan->status === 'Baru') {
                $pesanan->status = 'Diproses';
            } elseif ($pesanan->status === 'Diproses') {
                $pesanan->status = 'Selesai';
            } else {
                throw ValidationException::withMessages([
                    'status' => 'Status pesanan tidak bisa diubah lagi.',
                ]);
            }

            $pesanan->save();
        });

        return redirect()
            ->route('pesanan.index')
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    // Membatalkan pesanan dan mengembalikan stok
    public function cancel(Pesanan $pesanan)
    {
        DB::transaction(function () use ($pesanan) {
            $pesanan = Pesanan::with('daftarItem')
                ->whereKey($pesanan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($pesanan->status !== 'Baru') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pesanan Baru yang bisa dibatalkan.',
                ]);
            }

            $kebutuhanBahan = [];

            foreach ($pesanan->daftarItem as $item) {
                $rincian = $item->rincian_bahan;

                if (!is_array($rincian)) {
                    throw ValidationException::withMessages([
                        'status' => 'Data rincian bahan pesanan tidak ditemukan.',
                    ]);
                }

                foreach ($rincian as $bahan) {
                    $id = $bahan['bahan_id'];

                    $kebutuhanBahan[$id] = (
                        $kebutuhanBahan[$id] ?? 0
                    ) + (float) $bahan['jumlah'];
                }
            }

            $bahans = Bahan::whereIn(
                'id',
                array_keys($kebutuhanBahan)
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            foreach ($kebutuhanBahan as $id => $jumlah) {
                $bahan = $bahans->get($id);

                if (!$bahan) {
                    throw ValidationException::withMessages([
                        'status' =>
                            'Bahan untuk mengembalikan stok tidak ditemukan.',
                    ]);
                }

                $bahan->increment('stok', $jumlah);
            }

            $pesanan->status = 'Dibatalkan';
            $pesanan->save();
        });

        return redirect()
            ->route('pesanan.index')
            ->with(
                'success',
                'Pesanan berhasil dibatalkan dan stok dikembalikan.'
            );
    }
}
