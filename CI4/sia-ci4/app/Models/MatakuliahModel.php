<?php

namespace App\Models;

use CodeIgniter\Model;

class MatakuliahModel extends Model
{
    protected $table = 'matakuliah';
    protected $primaryKey = 'kode';
    protected $useAutoIncrement = false;
    protected $allowedFields = [
        'kode',
        'nama_matkul',
        'sks',
    ];
    protected $returnType = 'array';
    protected $useTimestamps = false;

    public function getAll()
    {
        return $this->findAll();
    }

    public function getByKode($kode)
    {
        return $this->find($kode);
    }
}
