<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('kategoriMenu')
            ->orderBy('nama')
            ->get();

        return view('menu.index', compact('menus'));
    }

    public function create()
    {
        $kategoriMenus = KategoriMenu::orderBy('nama')->get();

        return view('menu.create', compact('kategoriMenus'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'kode' => strtoupper(trim((string) $request->input('kode'))),
            'nama' => trim((string) $request->input('nama')),
        ]);

        $data = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:50',
                'unique:menu,kode',
            ],
            'nama' => [
                'required',
                'string',
                'max:255',
                'unique:menu,nama',
            ],
            'kategori_menu_id' => [
                'required',
                'integer',
                'exists:kategori_menu,id',
            ],
            'harga_jual' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        $data['is_aktif'] = $request->boolean('is_aktif', true);

        Menu::create($data);

        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        $kategoriMenus = KategoriMenu::orderBy('nama')->get();

        return view('menu.edit', compact('menu', 'kategoriMenus'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->merge([
            'kode' => strtoupper(trim((string) $request->input('kode'))),
            'nama' => trim((string) $request->input('nama')),
        ]);

        $data = $request->validate([
            'kode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('menu', 'kode')->ignore($menu->id),
            ],
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('menu', 'nama')->ignore($menu->id),
            ],
            'kategori_menu_id' => [
                'required',
                'integer',
                'exists:kategori_menu,id',
            ],
            'harga_jual' => [
                'required',
                'numeric',
                'min:0',
            ],
        ]);

        $data['is_aktif'] = $request->boolean('is_aktif');

        $menu->update($data);

        return redirect()
            ->route('menu.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }
}
