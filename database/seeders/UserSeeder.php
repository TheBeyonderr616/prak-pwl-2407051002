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
        $users = [
            [
                'name' => 'Syawal Putra Akbar',
                'npm' => '2407051002',
                'kelas_id' => Kelas::where('D3 Manajemen Informatika', 'A')->first()->id
            ]
        ];

        foreach ($users as $user) {
            UserModel::create($user);
        }
    }
}
