<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BahanController extends Controller
{
    public function index()
    {
        $bahans = Bahan::orderBy('nama')->get();

        return view('bahan.index', compact('bahans'));
    }

    public function create()
    {
        return view('bahan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:bahan,nama'],
            'satuan_dasar' => ['required', 'string', 'max:3'],
            'stok' => ['required', 'numeric', 'min:0'],
            'batas_minimum' => ['required', 'numeric', 'min:0'],
            'harga_per_satuan_dasar' => ['nullable', 'numeric', 'min:0'],
        ]);

        Bahan::create($data);

        return redirect()->route('bahan.index');
    }

    public function edit(Bahan $bahan)
    {
        return view('bahan.edit', compact('bahan'));
    }

    public function update(Request $request, Bahan $bahan)
    {
        $data = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('bahan', 'nama')->ignore($bahan->id),
            ],
            'satuan_dasar' => ['required', 'string', 'max:3'],
            'stok' => ['required', 'numeric', 'min:0'],
            'batas_minimum' => ['required', 'numeric', 'min:0'],
            'harga_per_satuan_dasar' => ['nullable', 'numeric', 'min:0'],
        ]);

        $bahan->update($data);

        return redirect()->route('bahan.index');
    }

    public function destroy(Bahan $bahan)
    {
        $bahan->delete();

        return redirect()->route('bahan.index');
    }
}