<?php

namespace Database\Seeders;

use App\Models\User;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Shift;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Perangkat', 'slug' => 'perangkat'],
            ['name' => 'Jaringan', 'slug' => 'jaringan'],
            ['name' => 'Sistem/Aplikasi', 'slug' => 'sistem-aplikasi'],
            ['name' => 'Proses Operasional', 'slug' => 'proses-operasional'],
            ['name' => 'Keselamatan', 'slug' => 'keselamatan'],
            ['name' => 'Lainnya', 'slug' => 'lainnya'],
        ] as $category) {
            Category::query()->firstOrCreate(['slug' => $category['slug']], $category);
        }

        foreach ([
            ['name' => 'Pagi', 'code' => 'PAGI', 'starts_at' => '07:00:00', 'ends_at' => '15:00:00'],
            ['name' => 'Sore', 'code' => 'SORE', 'starts_at' => '15:00:00', 'ends_at' => '23:00:00'],
            ['name' => 'Malam', 'code' => 'MALAM', 'starts_at' => '23:00:00', 'ends_at' => '07:00:00'],
        ] as $shift) {
            Shift::query()->firstOrCreate(['code' => $shift['code']], $shift);
        }

        $email = env('INITIAL_ADMIN_EMAIL');
        $password = env('INITIAL_ADMIN_PASSWORD');

        if (! filled($email) || ! filled($password)) {
            return;
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => env('INITIAL_ADMIN_NAME', 'Administrator'),
                'password' => $password,
                'role' => UserRole::Admin,
                'is_active' => true,
            ],
        );
    }
}
