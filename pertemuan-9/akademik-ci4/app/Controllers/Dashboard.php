<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $model     = new MahasiswaModel();
        $mahasiswa = $model->orderBy('id', 'ASC')->findAll();

        $data = [
            'jumlahMahasiswa' => count($mahasiswa),
            'jumlahDosen'     => 25,
            'jumlahMK'        => 40,
            'jumlahKRS'       => 350,
            'mahasiswa'       => $mahasiswa,
        ];

        return view('dashboard', $data);
    }
}
