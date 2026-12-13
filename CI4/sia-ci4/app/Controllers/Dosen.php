<?php

namespace App\Controllers;

use App\Models\DosenModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Dosen extends BaseController
{
    protected $dosenModel;

    public function __construct()
    {
        $this->dosenModel = new DosenModel();
    }

    // READ: Menampilkan seluruh data dosen
    public function index()
    {
        $data = [
            'title' => 'Data Dosen',
            'dosen' => $this->dosenModel->getAll(),
        ];

        return view('dosen/index', $data);
    }

    // Menampilkan formulir tambah dosen
    public function create()
    {
        helper('form');

        return view('dosen/create', [
            'title' => 'Tambah Dosen',
        ]);
    }

    // CREATE: Menyimpan data dosen baru
    public function store()
    {
        $data = [
            'NIDN'       => trim((string) $this->request->getPost('NIDN')),
            'nama_dosen' => trim((string) $this->request->getPost('nama_dosen')),
            'prodi'      => trim((string) $this->request->getPost('prodi')),
        ];

        if ($data['NIDN'] === '' || $data['nama_dosen'] === '' || $data['prodi'] === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        if ($this->dosenModel->getByNidn($data['NIDN'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'NIDN sudah terdaftar.');
        }

        $this->dosenModel->insert($data);

        return redirect()->to('/dosen')
            ->with('success', 'Data dosen berhasil ditambahkan.');
    }

    // Menampilkan formulir edit dosen
    public function edit($nidn)
    {
        helper('form');
        $dsn = $this->dosenModel->getByNidn($nidn);

        if (! $dsn) {
            throw PageNotFoundException::forPageNotFound('Data dosen tidak ditemukan.');
        }

        return view('dosen/edit', [
            'title' => 'Edit Dosen',
            'dsn'   => $dsn,
        ]);
    }

    // UPDATE: Memperbarui data dosen
    public function update($nidn)
    {
        $dsn = $this->dosenModel->getByNidn($nidn);

        if (! $dsn) {
            throw PageNotFoundException::forPageNotFound('Data dosen tidak ditemukan.');
        }

        $data = [
            'nama_dosen' => trim((string) $this->request->getPost('nama_dosen')),
            'prodi'      => trim((string) $this->request->getPost('prodi')),
        ];

        if ($data['nama_dosen'] === '' || $data['prodi'] === '') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        $this->dosenModel->update($nidn, $data);

        return redirect()->to('/dosen')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    // DELETE: Menghapus data dosen
    public function delete($nidn)
    {
        $dsn = $this->dosenModel->getByNidn($nidn);

        if (! $dsn) {
            throw PageNotFoundException::forPageNotFound('Data dosen tidak ditemukan.');
        }

        $this->dosenModel->delete($nidn);

        return redirect()->to('/dosen')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}
