<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        DB::transaction(function () use ($user, $validated) {
            $registration = $user->registrasi;
            $user->fill(Arr::only($validated, ['name', 'email', 'nisn']));

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->save();

            if ($registration) {
                $registration->fill(Arr::only($validated, [
                    'tempat_lahir',
                    'tanggal_lahir',
                    'jenis_kelamin',
                    'sekolah_asal',
                    'nama_ortu',
                    'whatsapp',
                    'pekerjaan_ortu',
                    'alamat',
                ]));
                $registration->nama_lengkap = $user->name;
                $registration->nisn = $user->nisn;
                $registration->email = $user->email;
                $registration->save();
            }
        });

        return Redirect::route('home')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current-password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
