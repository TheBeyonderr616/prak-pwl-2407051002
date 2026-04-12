<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $dosen = UserModel::firstOrCreate([
            'name' => 'DosenIlkomp',
            'npm' => '1234567890',
            'kelas_id' => Kelas::where('nama_kelas', 'B')->first()->id,
            'password' => bcrypt('password'), 
            'email' => 'dosen@test.com',    
        ]);
        $dosen->assignRole('dosen'); 
        $mahasiswa = UserModel::firstOrCreate([
            'name' => 'MahasiswaIlkomp',
            'npm' => '1234567891',
            'kelas_id' => Kelas::where('nama_kelas', 'A')->first()->id,
            'password' => bcrypt('password'),
            'email' => 'mahasiswa@test.com',
        ]);
        $mahasiswa->assignRole('mahasiswa'); 
        UserModel::firstOrCreate([
            'name' => 'Syawal Putra Akbar',
            'npm' => '2407051002',
            'kelas_id' => Kelas::where('nama_kelas', 'A')->first()->id,
            'password' => bcrypt('password'),
            'email' => 'syawal@test.com',
        ])->assignRole('mahasiswa');
    }
}