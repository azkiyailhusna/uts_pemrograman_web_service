<?php

namespace Database\Seeders;

use App\Models\Biodata;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        Biodata::updateOrCreate(
            ['nim' => '24010110183'],
            [
                'nama' => 'Idayatul Azkiyailhusna',
                'peran' => 'master',
                'deskripsi' => 'memiliki tugas mengerjakan front-end pada UTS ini',
                'foto' => 'images/idayatul.png',
            ]
        );

        Biodata::updateOrCreate(
            ['nim' => '24010110166'],
            [
                'nama' => 'Ahmad Rasidi',
                'peran' => 'pegawai',
                'deskripsi' => 'memiliki tugas mengerjakan back-end pada UTS ini',
                'foto' => 'images/ahmad-rasidi.png',
            ]
        );
    }
}
