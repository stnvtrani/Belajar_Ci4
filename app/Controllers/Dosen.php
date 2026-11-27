<?php

namespace App\Controllers;

use App\Models\DosenModel;

class Dosen extends BaseController
{
    protected $dosenModel;

    public function __construct()
    {
        $this->dosenModel = new DosenModel();
    }

    // READ: Menampilkan seluruh data
    public function index()
    {
        $data = [
            'title' => 'Data Dosen',
            'dosen' => $this->dosenModel->findAll()
        ];

        return view('dosen/index', $data);
    }

    // Menampilkan formulir tambah
    public function create()
    {
        helper('form');

        return view('dosen/create', [
            'title' => 'Tambah Dosen'
        ]);
    }

    // CREATE: Menyimpan data baru
    public function store()
    {
        $data = [
            'NIDN' => trim($this->request->getPost('NIDN') ?? ''),
            'nama_dosen' => trim($this->request->getPost('nama_dosen') ?? ''),
            'program_studi' => trim($this->request->getPost('program_studi') ?? '')
        ];

        if (
            $data['NIDN'] === '' ||
            $data['nama_dosen'] === '' ||
            $data['program_studi'] === ''
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        $this->dosenModel->insert($data);

        return redirect()->to('/dosen')
            ->with('success', 'Data Dosen berhasil ditambahkan.');
    }

    // Menampilkan formulir edit
    public function edit($id)
    {
        helper('form');

        $dsn = $this->dosenModel->find($id);

        if (!$dsn) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data Dosen tidak ditemukan.'
            );
        }

        return view('dosen/edit', [
            'title' => 'Edit Dosen',
            'dsn' => $dsn
        ]);
    }

    // UPDATE: Memperbarui data
    public function update($id)
    {
        $dsn = $this->dosenModel->find($id);

        if (!$dsn) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data Dosen tidak ditemukan.'
            );
        }

        $data = [
            'NIDN' => trim($this->request->getPost('NIDN') ?? ''),
            'nama_dosen' => trim($this->request->getPost('nama_dosen') ?? ''),
            'program_studi' => trim($this->request->getPost('program_studi') ?? '')
        ];

        if (
            $data['NIDN'] === '' ||
            $data['nama_dosen'] === '' ||
            $data['program_studi'] === ''
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        $this->dosenModel->update($id, $data);

        return redirect()->to('/dosen')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    // DELETE: Menghapus data
    public function delete($id)
    {
        $dsn = $this->dosenModel->find($id);

        if (!$dsn) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data dosen tidak ditemukan.'
            );
        }

        $this->dosenModel->delete($id);

        return redirect()->to('/dosen')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}
