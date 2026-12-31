<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $model     = new MahasiswaModel();
        $mahasiswa = $model->orderBy('id', 'ASC')->findAll();
        $total     = count($mahasiswa);
        $rataIpk   = $total > 0
            ? round(array_sum(array_column($mahasiswa, 'ipk')) / $total, 2)
            : 0.00;

        return view('dashboard', [
            'jumlahMahasiswa' => $total,
            'jumlahDosen'     => 25,
            'jumlahMK'        => 40,
            'jumlahKRS'       => 350,
            'rataIpk'         => $rataIpk,
            'mahasiswa'       => $mahasiswa,
            'activeMenu'      => 'dashboard',
            'pageTitle'       => 'Dashboard Akademik - Bootstrap 5',
        ]);
    }

    public function contohAwal()
    {
        $model = new MahasiswaModel();

        return view('contoh_awal', [
            'mahasiswa' => $model->orderBy('id', 'ASC')->findAll(),
        ]);
    }
}
