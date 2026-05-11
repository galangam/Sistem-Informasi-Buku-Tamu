<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cek apakah admin sudah ada
        $admin = User::where('email', 'perpustakaan@unsub.ac.id')->first();

        if (!$admin) {
            User::create([
                'name' => 'Admin Perpustakaan UNSUB',
                'email' => 'perpustakaan@unsub.ac.id',
                'password' => Hash::make('admin123'), // Ganti password ini sesuai kebutuhan
                'email_verified_at' => now(),
            ]);

            echo "Admin user berhasil dibuat!\n";
            echo "Email: perpustakaan@unsub.ac.id\n";
            echo "Password: admin123\n";
        } else {
            echo "Admin user sudah ada.\n";
        }
    }
}
