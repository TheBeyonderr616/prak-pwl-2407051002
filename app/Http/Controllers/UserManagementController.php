<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = [
            [
                'nama' => 'Syawal Putra Akbar',
                'npm' => '2407051002',
                'jurusan' => 'Ilmu Komputer',
                'prodi' => 'Manajemen Informatika'
            ],

            [
                'nama' => 'Fauzan Adzim',
                'npm' => '2407051014',
                'jurusan' => 'Ilmu Komputer',
                'prodi' => 'Manajemen Informatika'
            ],

            [
                'nama' => 'Ragah Mujahidin',
                'npm' => '2407051015',
                'jurusan' => 'Ilmu Komputer',
                'prodi' => 'Manajemen Informatika'
            ],

            [
                'nama' => 'Ilham Khoirul Saputra',
                'npm' => '2407051007',
                'jurusan' => 'Ilmu Komputer',
                'prodi' => 'Manajemen Informatika'
            ]
        ];
        return view ('user-management', compact('users'));
    }
}
