<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\UserModel;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public $UserModel;
    public $kelasModel;
    public function __construct()
    {
        $this->UserModel = new UserModel();
        $this->kelasModel = new Kelas();
    } 

    public function store(Request $request)
    {
        $this->UserModel->create([
            'nama' => $request->input('nama'),
            'npm' => $request->input('npm'),
            'kelas_id' => $request->input('kelas_id')
        ]);

        return redirect()->route('user-management.index');
    }
    public function index()
    {
        $users = $this->UserModel->getUser();
        return view('user-management', compact('users'));
    }
    

    public function create()
    {
        $kelasModel = new Kelas();
        $kelas = $kelasModel->getKelas();
        $data = [
            'judul' => 'Tambah User',
            'kelas' => $kelas
        ];
        return view('user-management-create', $data);
    }

    public function getUser()
    {
        return $this->join('kelas', 'kelas.id', '=', 'user.kelas_id')
            ->select('user.*', 'kelas.nama_kelas as nama_kelas')
            ->get();
    }
}
