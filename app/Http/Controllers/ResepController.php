<?php

namespace App\Http\Controllers;

use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Resep;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResepController extends Controller
{
    public function index()
    {
        $menus = Menu::withCount('daftarResep')
            ->orderBy('nama')
            ->get();

        return view('resep.index', compact('menus'));
    }

    public function show(Menu $menu)
    {
        $menu->load('daftarResep.bahan');

        $bahanTerpakai = $menu->daftarResep->pluck('bahan_id');

        $bahans = Bahan::whereNotIn('id', $bahanTerpakai)
            ->orderBy('nama')
            ->get();

        return view('resep.show', compact('menu', 'bahans'));
    }

    public function store(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'bahan_id' => [
                'required',
                'integer',
                'exists:bahan,id',
                Rule::unique('resep', 'bahan_id')
                    ->where('menu_id', $menu->id),
            ],
            'takaran' => ['required', 'numeric', 'gt:0'],
        ]);

        $menu->daftarResep()->create($data);

        return redirect()->route('resep.show', $menu);
    }

    public function update(
        Request $request,
        Menu $menu,
        Resep $resep
    ) {
        $resep = $menu->daftarResep()
            ->whereKey($resep->id)
            ->firstOrFail();

        $data = $request->validate([
            'bahan_id' => [
                'required',
                'integer',
                'exists:bahan,id',
                Rule::unique('resep', 'bahan_id')
                    ->where('menu_id', $menu->id)
                    ->ignore($resep->id),
            ],
            'takaran' => ['required', 'numeric', 'gt:0'],
        ]);

        $resep->update($data);

        return redirect()->route('resep.show', $menu);
    }

    public function destroy(Menu $menu, Resep $resep)
    {
        $resep = $menu->daftarResep()
            ->whereKey($resep->id)
            ->firstOrFail();

        $resep->delete();

        return redirect()->route('resep.show', $menu);
    }
}
