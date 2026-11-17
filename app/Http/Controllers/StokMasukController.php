<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\StokMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokMasukController extends Controller
{
    public function index()
    {
        $stokMasuks = StokMasuk::with('bahan')
            ->orderByDesc('tanggal')
            ->get();

        return view('stok-masuk.index', compact('stokMasuks'));
    }

    public function create()
    {
        $bahans = Bahan::orderBy('nama')->get();

        return view('stok-masuk.create', compact('bahans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'bahan_id' => ['required', 'exists:bahan,id'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
        ]);

        DB::transaction(function () use ($data) {
            $bahan = Bahan::whereKey($data['bahan_id'])
                ->lockForUpdate()
                ->firstOrFail();

            StokMasuk::create($data);

            $bahan->increment('stok', $data['jumlah']);
        });

        return redirect()->route('stok-masuk.index');
    }
}