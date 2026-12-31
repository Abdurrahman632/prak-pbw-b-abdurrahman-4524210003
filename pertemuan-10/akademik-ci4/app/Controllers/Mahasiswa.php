<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    private function validationRules(?int $ignoreId = null): array
    {
        $uniqueRule = $ignoreId !== null
            ? "is_unique[mahasiswa.nim,id,{$ignoreId}]"
            : 'is_unique[mahasiswa.nim]';

        return [
            'nim'      => "required|numeric|min_length[5]|max_length[15]|{$uniqueRule}",
            'nama'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|max_length[120]',
            'prodi'    => 'required|min_length[2]|max_length[100]',
            'angkatan' => 'required|integer|greater_than_equal_to[2000]|less_than_equal_to[2030]',
            'ipk'      => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[4]',
        ];
    }

    private function validationMessages(): array
    {
        return [
            'nim' => [
                'required'   => 'NIM wajib diisi.',
                'numeric'    => 'NIM hanya boleh berisi angka.',
                'min_length' => 'NIM minimal 5 digit.',
                'max_length' => 'NIM maksimal 15 digit.',
                'is_unique'  => 'NIM sudah terdaftar pada database.',
            ],
            'nama' => [
                'required'   => 'Nama mahasiswa wajib diisi.',
                'min_length' => 'Nama minimal 3 karakter.',
                'max_length' => 'Nama maksimal 100 karakter.',
            ],
            'email' => [
                'required'    => 'Email wajib diisi.',
                'valid_email' => 'Format email tidak valid.',
                'max_length'  => 'Email maksimal 120 karakter.',
            ],
            'prodi' => [
                'required'   => 'Program Studi wajib diisi.',
                'min_length' => 'Program Studi minimal 2 karakter.',
                'max_length' => 'Program Studi maksimal 100 karakter.',
            ],
            'angkatan' => [
                'required'              => 'Angkatan wajib diisi.',
                'integer'               => 'Angkatan harus berupa tahun (angka bulat).',
                'greater_than_equal_to' => 'Angkatan minimal tahun 2000.',
                'less_than_equal_to'    => 'Angkatan maksimal tahun 2030.',
            ],
            'ipk' => [
                'required'              => 'IPK wajib diisi.',
                'decimal'               => 'IPK harus berupa angka desimal (contoh: 3.75).',
                'greater_than_equal_to' => 'IPK tidak boleh kurang dari 0.00.',
                'less_than_equal_to'    => 'IPK tidak boleh lebih dari 4.00.',
            ],
        ];
    }

    private function extractPostData(): array
    {
        return [
            'nim'      => trim((string) $this->request->getPost('nim')),
            'nama'     => trim((string) $this->request->getPost('nama')),
            'email'    => trim((string) $this->request->getPost('email')),
            'prodi'    => trim((string) $this->request->getPost('prodi')),
            'angkatan' => (int) $this->request->getPost('angkatan'),
            'ipk'      => round((float) $this->request->getPost('ipk'), 2),
        ];
    }

    public function index()
    {
        $model   = new MahasiswaModel();
        $keyword = trim((string) ($this->request->getGet('q') ?? ''));

        if ($keyword !== '') {
            $model->groupStart()
                ->like('nim', $keyword)
                ->orLike('nama', $keyword)
                ->orLike('email', $keyword)
                ->orLike('prodi', $keyword)
                ->groupEnd();
        }

        $mahasiswa = $model->orderBy('id', 'ASC')->findAll();

        return view('mahasiswa/index', [
            'mahasiswa'  => $mahasiswa,
            'keyword'    => $keyword,
            'activeMenu' => 'mahasiswa',
            'pageTitle'  => 'Data Mahasiswa - Bootstrap 5',
        ]);
    }

    public function create()
    {
        return view('mahasiswa/create', [
            'activeMenu' => 'tambah',
            'pageTitle'  => 'Tambah Mahasiswa - Bootstrap 5',
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->validationRules(), $this->validationMessages())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $model = new MahasiswaModel();
        $model->insert($this->extractPostData());

        return redirect()->to('/mahasiswa')
            ->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $model = new MahasiswaModel();
        $mhs   = $model->find($id);

        if (! $mhs) {
            return redirect()->to('/mahasiswa')
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        return view('mahasiswa/edit', [
            'mhs'        => $mhs,
            'activeMenu' => 'mahasiswa',
            'pageTitle'  => 'Edit Mahasiswa - Bootstrap 5',
        ]);
    }

    public function update(int $id)
    {
        $model = new MahasiswaModel();
        if (! $model->find($id)) {
            return redirect()->to('/mahasiswa')
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        if (! $this->validate($this->validationRules($id), $this->validationMessages())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $model->update($id, $this->extractPostData());

        return redirect()->to('/mahasiswa')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $model = new MahasiswaModel();
        $mhs   = $model->find($id);

        if (! $mhs) {
            return redirect()->to('/mahasiswa')
                ->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        $model->delete($id);

        return redirect()->to('/mahasiswa')
            ->with('success', 'Data mahasiswa (' . $mhs['nama'] . ') berhasil dihapus.');
    }
}
