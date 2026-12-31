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
            'nim'   => "required|numeric|min_length[5]|max_length[15]|{$uniqueRule}",
            'nama'  => 'required|min_length[3]|max_length[100]',
            'prodi' => 'required|min_length[2]|max_length[100]',
            'ipk'   => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[4]',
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
            'prodi' => [
                'required'   => 'Program Studi wajib diisi.',
                'min_length' => 'Program Studi minimal 2 karakter.',
                'max_length' => 'Program Studi maksimal 100 karakter.',
            ],
            'ipk' => [
                'required'              => 'IPK wajib diisi.',
                'decimal'               => 'IPK harus berupa angka desimal (contoh: 3.75).',
                'greater_than_equal_to' => 'IPK tidak boleh kurang dari 0.00.',
                'less_than_equal_to'    => 'IPK tidak boleh lebih dari 4.00.',
            ],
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
                ->orLike('prodi', $keyword)
                ->groupEnd();
        }

        $mahasiswa = $model->orderBy('id', 'ASC')->findAll();
        $total     = count($mahasiswa);
        $rataIpk   = $total > 0
            ? round(array_sum(array_column($mahasiswa, 'ipk')) / $total, 2)
            : 0.00;

        return view('mahasiswa/index', [
            'mahasiswa' => $mahasiswa,
            'keyword'   => $keyword,
            'total'     => $total,
            'rataIpk'   => $rataIpk,
        ]);
    }

    public function create()
    {
        return view('mahasiswa/create');
    }

    public function store()
    {
        if (! $this->validate($this->validationRules(), $this->validationMessages())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $model = new MahasiswaModel();
        $model->insert([
            'nim'   => trim((string) $this->request->getPost('nim')),
            'nama'  => trim((string) $this->request->getPost('nama')),
            'prodi' => trim((string) $this->request->getPost('prodi')),
            'ipk'   => round((float) $this->request->getPost('ipk'), 2),
        ]);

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

        return view('mahasiswa/edit', ['mhs' => $mhs]);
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

        $model->update($id, [
            'nim'   => trim((string) $this->request->getPost('nim')),
            'nama'  => trim((string) $this->request->getPost('nama')),
            'prodi' => trim((string) $this->request->getPost('prodi')),
            'ipk'   => round((float) $this->request->getPost('ipk'), 2),
        ]);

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
