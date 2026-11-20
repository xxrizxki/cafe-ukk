<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\PesananItem;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class LaporanController extends Controller
{
    // Laporan HPP dan margin
    public function marginMenu()
    {
        $menus = Menu::with('daftarResep.bahan')
            ->orderBy('nama')
            ->get();

        foreach ($menus as $menu) {
            $hpp = 0;
            $hargaLengkap = true;

            if ($menu->daftarResep->isEmpty()) {
                $hargaLengkap = false;
            }

            foreach ($menu->daftarResep as $resep) {
                $bahan = $resep->bahan;

                if ($bahan->harga_per_satuan_dasar === null) {
                    $hargaLengkap = false;
                    break;
                }

                $hpp += (float) $resep->takaran
                    * (float) $bahan->harga_per_satuan_dasar;
            }

            if ($hargaLengkap) {
                $hpp = round($hpp, 2);

                $menu->hpp = $hpp;
                $menu->margin = round(
                    (float) $menu->harga_jual - $hpp,
                    2
                );

                $menu->status_hpp = 'Lengkap';
            } else {
                $menu->hpp = null;
                $menu->margin = null;
                $menu->status_hpp = 'Harga bahan belum lengkap';
            }
        }

        // Mengambil tanggal pembaruan harga bahan terakhir
        $tanggalHarga = Bahan::max('harga_diperbarui_pada');

        return view('laporan.margin-menu', compact(
            'menus',
            'tanggalHarga'
        ));
    }

    // Laporan penjualan per menu
    public function penjualanMenu(Request $request)
    {
        $data = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
        ]);

        $tanggalMulai = $data['tanggal_mulai']
            ?? now()->startOfMonth()->toDateString();

        $tanggalSelesai = $data['tanggal_selesai']
            ?? now()->toDateString();

        if ($tanggalMulai > $tanggalSelesai) {
            throw ValidationException::withMessages([
                'tanggal_selesai' =>
                    'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            ]);
        }

        $penjualans = PesananItem::query()
            ->select('menu_id')
            ->selectRaw('SUM(jumlah) as total_terjual')
            ->selectRaw('SUM(subtotal) as total_pendapatan')
            ->whereHas('pesanan', function ($query) use (
                $tanggalMulai,
                $tanggalSelesai
            ) {
                $query->whereBetween('created_at', [
                    $tanggalMulai . ' 00:00:00',
                    $tanggalSelesai . ' 23:59:59',
                ])
                    ->where('status', '!=', 'Dibatalkan');
            })
            ->with('menu')
            ->groupBy('menu_id')
            ->orderBy('menu_id')
            ->get();

        return view('laporan.penjualan-menu', compact(
            'penjualans',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }

    // Laporan stok bahan menipis
    public function stokMenipis()
    {
        $bahans = Bahan::whereColumn(
            'stok',
            '<=',
            'batas_minimum'
        )
            ->orderBy('nama')
            ->get();

        return view('laporan.stok-menipis', compact('bahans'));
    }
}
