<?php

namespace App\Http\Controllers;

use App\Models\Registrasi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PPDBController extends Controller
{
    public function index()
    {
        return view('registrasi');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => 'required|string|max:255|unique:registrasis,nisn|unique:users,nisn',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'sekolah_asal' => 'required|string|max:255',
            'nama_ortu' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => ['required', 'confirmed', Password::defaults()],
            'pekerjaan_ortu' => 'nullable|string|max:255',
            'alamat' => 'required|string',
        ]);

        DB::transaction(function () use ($validated) {
            User::create([
                'name' => $validated['nama_lengkap'],
                'email' => $validated['email'],
                'nisn' => $validated['nisn'],
                'password' => Hash::make($validated['password']),
                'is_admin' => false,
            ]);

            Registrasi::create(Arr::except($validated, ['password', 'password_confirmation']));
        });

        return redirect()->route('home')
            ->with('success', 'Pendaftaran berhasil dikirim. Silakan masuk menggunakan NISN dan password yang telah dibuat.');
    }
}
