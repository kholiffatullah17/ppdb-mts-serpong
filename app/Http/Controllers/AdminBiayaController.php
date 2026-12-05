<?php

namespace App\Http\Controllers;

use App\Models\Biaya;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminBiayaController extends Controller
{
    private const KATEGORI = ['formulir', 'administrasi', 'seragam'];

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('biaya', [
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(self::KATEGORI)],
            'nominal' => ['required', 'integer', 'min:0'],
        ]);

        Biaya::create($validated);

        return redirect()->to(route('admin.dashboard').'#biaya')
            ->with('biaya-status', 'Biaya pendaftaran berhasil ditambahkan.');
    }

    public function update(Request $request, Biaya $biaya): RedirectResponse
    {
        $validated = $request->validateWithBag('biaya', [
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(self::KATEGORI)],
            'nominal' => ['required', 'integer', 'min:0'],
        ]);

        $biaya->update($validated);

        return redirect()->to(route('admin.dashboard').'#biaya')
            ->with('biaya-status', 'Biaya pendaftaran berhasil diperbarui.');
    }

    public function destroy(Biaya $biaya): RedirectResponse
    {
        $nama = $biaya->nama;
        $biaya->delete();

        return redirect()->to(route('admin.dashboard').'#biaya')
            ->with('biaya-status', 'Biaya '.$nama.' berhasil dihapus.');
    }
}
