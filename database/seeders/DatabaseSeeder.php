<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Data master dan akun demo awal.
        $this->call([
            MasterDataSeeder::class,
        ]);

        // Master data tambahan untuk instalasi lokal.
        if (app()->environment('local')) {
            $this->call([
                SurabayaMasterDataSeeder::class,
            ]);
        }
    }
}
