<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class PetugasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Petugas 1',
            'alamat' => 'Jl. Library No. 1',
            'telepon' => '083141310039',
            'email' => 'petugas1@gmail.com',
            'password' => Hash::make('petugas123'),
            'jenis' => 'petugas',
        ]);
    }
}

