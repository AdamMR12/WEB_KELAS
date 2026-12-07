<?php

namespace App\Http\Requests;

use App\Models\Mahasiswa;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $user = $this->user();
        $mahasiswa = $user?->mahasiswa;

        $nimRules = ['required', 'string', 'max:15'];

        if ($mahasiswa !== null) {
            $nimRules[] = Rule::unique('mahasiswa', 'NIM')->ignore($mahasiswa->NIM, 'NIM');
        } else {
            $nimRules[] = function (string $attribute, mixed $value, Closure $fail) use ($user): void {
                $existing = Mahasiswa::where('NIM', trim((string) $value))->first();

                if ($existing !== null && $existing->user_id !== null && $existing->user_id !== $user?->id) {
                    $fail('NIM ini sudah terhubung dengan akun pengguna lain.');
                }
            };
        }

        return [
            'name'            => ['required', 'string', 'max:255'],
            'phone'           => ['nullable', 'string', 'max:20'],
            'nim'             => $nimRules,
            'nama_mahasiswa'  => ['required', 'string', 'max:100'],
            'tanggal_lahir'   => ['required', 'date', 'before_or_equal:today'],
            'alamat_domisili' => ['nullable', 'string', 'max:500'],
            'id_kelas'        => ['required', 'string', 'max:10', 'exists:kelas,ID_Kelas'],
            'foto'            => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cv'              => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nim.required'                  => 'NIM wajib diisi.',
            'nim.unique'                    => 'NIM ini sudah terdaftar pada data mahasiswa lain.',
            'nama_mahasiswa.required'       => 'Nama lengkap mahasiswa wajib diisi.',
            'tanggal_lahir.required'        => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'alamat_domisili.max'           => 'Alamat domisili maksimal 500 karakter.',
            'id_kelas.required'             => 'Kelas wajib dipilih.',
            'id_kelas.exists'               => 'Kelas yang dipilih tidak valid.',
            'foto.image'                    => 'File foto harus berupa gambar.',
            'foto.mimes'                    => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max'                      => 'Ukuran foto maksimal 2 MB.',
            'cv.file'                       => 'File CV tidak valid.',
            'cv.mimes'                      => 'Format CV harus PDF, DOC, atau DOCX.',
            'cv.max'                        => 'Ukuran file CV maksimal 5 MB.',
        ];
    }
}
