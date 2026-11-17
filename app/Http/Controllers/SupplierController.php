<?php

namespace App\Http\Controllers;

use App\Services\SupplierService;
use Illuminate\Http\RedirectResponse;

class SupplierController extends Controller
{
    public function sinkronkanHarga(
        SupplierService $supplier
    ): RedirectResponse {
        $hasil = $supplier->sinkronkanHarga();

        if (!$hasil['berhasil']) {
            return back()->with('error', $hasil['pesan']);
        }

        return back()->with(
            'success',
            'Sinkronisasi selesai. ' .
            $hasil['diperbarui'] . ' harga diperbarui, ' .
            $hasil['dilewati'] . ' data dilewati. ' .
            'Tanggal data Supplier: ' . $hasil['tanggal']
        );
    }
}
