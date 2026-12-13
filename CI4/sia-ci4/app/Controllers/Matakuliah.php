<?php

namespace App\Controllers;

use App\Models\MatakuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Matakuliah extends BaseController
{
    protected $matakuliahModel;

    public function __construct()
    {
        $this->matakuliahModel = new MatakuliahModel();
    }

    // READ: Menampilkan seluruh data mata kuliah
    public function index()
    {
        $data = [
            'title'      => 'Data Mata Kuliah',
            'matakuliah' => $this->matakuliahModel->getAll(),
        ];

        return view('matakuliah/index', $data);
    }

    // Menampilkan formulir tambah mata kuliah
    public function create()
    {
        helper('form');

        return view('matakuliah/create', [
            'title' => 'Tambah Mata Kuliah',
        ]);
    }

    // CREATE: Menyimpan data mata kuliah baru
    public function store()
    {
        $data = [
            'kode'        => trim((string) $this->request->getPost('kode')),
            'nama_matkul' => trim((string) $this->request->getPost('nama_matkul')),
            'sks'         => trim((string) $this->request->getPost('sks')),
        ];

        if ($data['kode'] === '' || $data['nama_matkul'] === '' || $data['sks'] === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        if ($this->matakuliahModel->getByKode($data['kode'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Kode mata kuliah sudah terdaftar.');
        }

        $this->matakuliahModel->insert($data);

        return redirect()->to('/mata-kuliah')
            ->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    // Menampilkan formulir edit mata kuliah
    public function edit($kode)
    {
        helper('form');
        $mk = $this->matakuliahModel->getByKode($kode);

        if (! $mk) {
            throw PageNotFoundException::forPageNotFound('Data mata kuliah tidak ditemukan.');
        }

        return view('matakuliah/edit', [
            'title' => 'Edit Mata Kuliah',
            'mk'    => $mk,
        ]);
    }

    // UPDATE: Memperbarui data mata kuliah
    public function update($kode)
    {
        $mk = $this->matakuliahModel->getByKode($kode);

        if (! $mk) {
            throw PageNotFoundException::forPageNotFound('Data mata kuliah tidak ditemukan.');
        }

        $data = [
            'nama_matkul' => trim((string) $this->request->getPost('nama_matkul')),
            'sks'         => trim((string) $this->request->getPost('sks')),
        ];

        if ($data['nama_matkul'] === '' || $data['sks'] === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        $this->matakuliahModel->update($kode, $data);

        return redirect()->to('/mata-kuliah')
            ->with('success', 'Data mata kuliah berhasil diperbarui.');
    }

    // DELETE: Menghapus data mata kuliah
    public function delete($kode)
    {
        $mk = $this->matakuliahModel->getByKode($kode);

        if (! $mk) {
            throw PageNotFoundException::forPageNotFound('Data mata kuliah tidak ditemukan.');
        }

        $this->matakuliahModel->delete($kode);

        return redirect()->to('/mata-kuliah')
            ->with('success', 'Data mata kuliah berhasil dihapus.');
    }
}
