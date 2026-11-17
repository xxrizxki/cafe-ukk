<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::orderBy('nama')->get();

        return view('menu.index', compact('menus'));
    }

    public function create()
    {
        return view('menu.create');
    }

    public function store(Request $request)
    {
        $request->merge([
            'nama' => trim((string) $request->input('nama')),
        ]);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255', 'unique:menu,nama'],
            'harga_jual' => ['required', 'numeric', 'min:0'],
        ]);

        $data['is_aktif'] = $request->boolean('is_aktif', true);

        Menu::create($data);

        return redirect()->route('menu.index');
    }

    public function edit(Menu $menu)
    {
        return view('menu.edit', compact('menu'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->merge([
            'nama' => trim((string) $request->input('nama')),
        ]);

        $data = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('menu', 'nama')->ignore($menu->id),
            ],
            'harga_jual' => ['required', 'numeric', 'min:0'],
        ]);

        $data['is_aktif'] = $request->boolean('is_aktif');

        $menu->update($data);

        return redirect()->route('menu.index');
    }
}
