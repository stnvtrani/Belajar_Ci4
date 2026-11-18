<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    protected $table = 'dosen';

    protected $primaryKey = 'NIDN';

    protected $allowedFields = [
        'NIDN',
        'nama_dosen',
        'program_studi'
    ];

    protected $returnType = 'array';

    protected $useTimestamps = false;

public function getAll()
{
    return $this->findAll();
}
public function getById($id)
{
    return $this->find($id);
}
public function getDataMahasiswa()
{
    return $this->db
        ->table('dosen')
        ->get()
        ->getResultArray();
}
public function getByProdi($prodi)
{
    return $this->db
        ->table('dosen')
        ->where('program_studi', $prodi)
        ->get()
        ->getResultArray();
}
public function getDataUrut()
{
    return $this->db
        ->table('dosen')
        ->orderBy('nama_dosen', 'ASC')
        ->get()
        ->getResultArray();
}

}
