<?php

namespace App\Controllers;

use App\Models\MatakuliahModel;

class Matakuliah extends BaseController
{
    protected $modelMatakuliah;

    public function __construct()
    {
        $this->modelMatakuliah = new MatakuliahModel();
    }

    // READ: Menampilkan seluruh data
    public function index()
    {
        $data = [
            'title' => 'Data Matakuliah',
            'matakuliah' => $this->modelMatakuliah->findAll()
        ];

        return view('mata-kuliah/index', $data);
    }

    // Menampilkan formulir tambah
    public function create()
    {
        helper('form');

        return view('mata-kuliah/create', [
            'title' => 'Tambah Matkul'
        ]);
    }

    // CREATE: Menyimpan data baru
    public function store()
    {
        $data = [
            'kode' => trim($this->request->getPost('kode') ?? ''),
            'nama_matkul' => trim($this->request->getPost('nama_matkul') ?? ''),
            'SKS' => trim($this->request->getPost('SKS') ?? '')
        ];

        if (
            $data['kode'] === '' ||
            $data['nama_matkul'] === '' ||
            $data['SKS'] === ''
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        $this->modelMatakuliah->insert($data);

        return redirect()->to('/mata-kuliah')
            ->with('success', 'Data matakuliah berhasil ditambahkan.');
    }

    // Menampilkan formulir edit
    public function edit($id)
    {
        helper('form');

        $matkul = $this->modelMatakuliah->find($id);

        if (!$matkul) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data Matkul tidak ditemukan.'
            );
        }

        return view('mata-kuliah/edit', [
            'title' => 'Edit Matakuliah',
            'matkul' => $matkul
        ]);
    }

    // UPDATE: Memperbarui data
    public function update($id)
    {
        $matkul = $this->modelMatakuliah->find($id);

        if (!$matkul) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data Matkul tidak ditemukan.'
            );
        }

        $data = [
            'kode' => trim($this->request->getPost('kode') ?? ''),
            'nama_matkul' => trim($this->request->getPost('nama_matkul') ?? ''),
            'SKS' => trim($this->request->getPost('SKS') ?? '')
        ];

        if (
            $data['kode'] === '' ||
            $data['nama_matkul'] === '' ||
            $data['SKS'] === ''
        ) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Semua kolom wajib diisi.');
        }

        $this->modelMatakuliah->update($id, $data);

        return redirect()->to('/mata-kuliah')
            ->with('success', 'Data Matkul berhasil diperbarui.');
    }

    // DELETE: Menghapus data
    public function delete($id)
    {
        $matkul = $this->modelMatakuliah->find($id);

        if (!$matkul) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data matakuliah tidak ditemukan.'
            );
        }

        $this->modelMatakuliah->delete($id);

        return redirect()->to('/mata-kuliah')
            ->with('success', 'Data matakuliah berhasil dihapus.');
    }
}
