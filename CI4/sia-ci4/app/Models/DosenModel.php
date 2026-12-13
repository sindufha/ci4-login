<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    protected $table = 'dosen';
    protected $primaryKey = 'NIDN';
    protected $useAutoIncrement = false;
    protected $allowedFields = [
        'NIDN',
        'nama_dosen',
        'prodi',
    ];
    protected $returnType = 'array';
    protected $useTimestamps = false;

    public function getAll()
    {
        return $this->findAll();
    }

    public function getByNidn($nidn)
    {
        return $this->find($nidn);
    }
}
