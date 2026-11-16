<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('home', ['title' => 'Beranda']);
    }

    public function mahasiswa()
    {
        return view('mahasiswa/index', ['title' => 'Mahasiswa']);
    }

    public function dosen()
    {
        return view('dosen/index', ['title' => 'Dosen']);
    }

    public function matakuliah()
    {
        return view('matakuliah/index', ['title' => 'Mata Kuliah']);
    }

    public function tentang()
    {
        return view('tentang', ['title' => 'Tentang']);
    }
}