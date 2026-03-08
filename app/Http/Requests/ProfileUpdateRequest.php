<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Semua user yang sudah login boleh mengubah profilnya.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation()
    {
        // Jika pengguna yang diautentikasi bukan 'pimpinan', hapus bidang 'name' dari permintaan
        $isNotPimpinan = !$this->user()->hasRole('pimpinan');
        // Debugging: Periksa peran pengguna dan kondisi
        if ($isNotPimpinan) {
            $this->offsetUnset('name');
        }
    }

    public function rules(): array
    {
        return [
            'name'  => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],

            // Profile fields
            'nip'                 => ['nullable', 'string', 'max:50'],
            'phone'             => ['nullable', 'string', 'max:50'],
            'address'              => ['nullable', 'string', 'max:255'],
            'education'          => ['nullable', 'string', 'max:255'],
            'job_title'             => ['nullable', 'string', 'max:255'],
        ];
    }
}
