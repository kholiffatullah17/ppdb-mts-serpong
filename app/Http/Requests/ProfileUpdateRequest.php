<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    protected $errorBag = 'profile';

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        $user = $this->user();
        $registration = $user->registrasi;
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)->ignore($user->id)],
        ];

        if (! $user->hasAdminAccess()) {
            $rules['nisn'] = [
                $registration ? 'required' : 'nullable',
                'string',
                'max:255',
                Rule::unique('users', 'nisn')->ignore($user->id),
            ];

            if ($registration) {
                $rules['nisn'][] = Rule::unique('registrasis', 'nisn')->ignore($registration->id);
            }
        }

        if ($registration) {
            $rules += [
                'tempat_lahir' => ['required', 'string', 'max:255'],
                'tanggal_lahir' => ['required', 'date'],
                'jenis_kelamin' => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
                'sekolah_asal' => ['required', 'string', 'max:255'],
                'nama_ortu' => ['required', 'string', 'max:255'],
                'whatsapp' => ['required', 'string', 'max:255'],
                'pekerjaan_ortu' => ['nullable', 'string', 'max:255'],
                'alamat' => ['required', 'string'],
            ];
        }

        return $rules;
    }
}
