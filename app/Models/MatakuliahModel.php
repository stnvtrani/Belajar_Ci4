<?php

namespace App\Models;

use CodeIgniter\Model;

class MatakuliahModel extends Model
{
    protected $table = 'matakuliah';

    protected $primaryKey = 'kode';

    protected $allowedFields = [
        'kode',
        'nama_matkul',
        'SKS'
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
public function getDataMatakuliah()
{
    return $this->db
        ->table('matakuliah')
        ->get()
        ->getResultArray();
}
public function getDataUrut()
{
    return $this->db
        ->table('matakuliah')
        ->orderBy('SKS', 'ASC')
        ->get()
        ->getResultArray();
}

}
