<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', ['title' => 'Home Page']);
    }

    public function blog()
    {
        return view('blog.blog', ['title' => 'Blog Saya']);
    }

    public function about()
    {
        return view('about', [
            'title'      => 'Tentang Saya',
            'nama'       => 'Rama Bahrul Ulum',
            'nim'        => '24104410034',
            'prodi'      => 'Teknik Informatika',
            'matakuliah' => 'Pemrograman Web Lanjut',
            'framework'  => 'Laravel 13 + Tailwind CSS',
        ]);
    }

    public function Kontak()
    {
        return view('kontak', [
            'title' => 'Kontak Saya',
            'email' => 'rbulum1@gmail.com',
            'wa'    => '0895333150604',
            'ig'    => '@brnchhh',
        ]);
    }
}