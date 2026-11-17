<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $this->buatAkun(
            'Manajer Kafe',
            'manajer@cafe-ukk.test',
            'KafeManajer#2026',
            'manajer'
        );

        $this->buatAkun(
            'Kasir Kafe',
            'kasir@cafe-ukk.test',
            'KafeKasir#2026',
            'kasir'
        );
    }

    private function buatAkun(
        string $nama,
        string $email,
        string $password,
        string $role
    ): void {
        $user = User::firstOrNew(['email' => $email]);

        $user->name = $nama;
        $user->password = Hash::make($password);
        $user->role = $role;

        $user->save();
    }
}