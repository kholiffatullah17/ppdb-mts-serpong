<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminEkstrakurikulerController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('ekstrakurikuler', [
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'ikon' => ['required', 'string', 'max:255'],
        ]);

        Ekstrakurikuler::create($validated);

        return redirect()->to(route('admin.dashboard').'#ekstrakurikuler')
            ->with('ekstrakurikuler-status', 'Ekstrakurikuler berhasil ditambahkan.');
    }

    public function update(Request $request, Ekstrakurikuler $ekstrakurikuler): RedirectResponse
    {
        $validated = $request->validateWithBag('ekstrakurikuler', [
            'nama' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'ikon' => ['required', 'string', 'max:255'],
        ]);

        $ekstrakurikuler->update($validated);

        return redirect()->to(route('admin.dashboard').'#ekstrakurikuler')
            ->with('ekstrakurikuler-status', 'Ekstrakurikuler berhasil diperbarui.');
    }

    public function destroy(Ekstrakurikuler $ekstrakurikuler): RedirectResponse
    {
        $nama = $ekstrakurikuler->nama;
        $ekstrakurikuler->delete();

        return redirect()->to(route('admin.dashboard').'#ekstrakurikuler')
            ->with('ekstrakurikuler-status', 'Ekstrakurikuler '.$nama.' berhasil dihapus.');
    }
}
