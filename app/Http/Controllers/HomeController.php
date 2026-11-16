<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use App\Models\TenagaPendidik;

class HomeController extends Controller
{
    public function index()
    {
        return view('index', [
            'userRegistration' => auth()->user()?->registrasi,
            'tenagaPendidik' => TenagaPendidik::orderBy('id')->get(),
            'beritaBlog' => Berita::latest()->get(),
        ]);
    }
}
