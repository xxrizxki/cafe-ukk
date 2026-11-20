<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AkunController extends Controller
{
    public function formGantiPassword()
    {
        return view('akun.ganti-password');
    }

    public function gantiPassword(Request $request)
    {
        $request->validate([
            'password_lama' => [
                'required',
                'current_password',
            ],
            'password_baru' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'different:password_lama',
            ],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_lama.current_password' => 'Password lama tidak sesuai.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak sama.',
            'password_baru.different' => 'Password baru tidak boleh sama dengan password lama.',
        ]);

        $user = $request->user();

        $user->password = $request->input('password_baru');
        $user->save();

        return redirect()
            ->route('akun.password')
            ->with('success', 'Password berhasil diganti.');
    }
}
