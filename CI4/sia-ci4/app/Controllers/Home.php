<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        return view('home', [
            'title' => 'Beranda - SIAKAD',
        ]);
    }

    public function tentang()
    {
        return view('tentang', [
            'title' => 'Tentang - SIAKAD',
        ]);
    }
}
