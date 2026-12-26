<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterPartnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/[^0-9]/', '', (string) $this->input('phone', '')) ?? '';
        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        $ownerName = trim((string) $this->input('owner_name', ''));

        $this->merge([
            'name' => trim((string) $this->input('name', $ownerName)),
            'email' => mb_strtolower(trim((string) $this->input('email', ''))),
            'phone' => $phone,
            'owner_name' => $ownerName,
            'business_name' => trim((string) $this->input('business_name', '')),
            'base_address' => trim((string) $this->input('base_address', '')),
            'service_hours' => $this->filled('service_hours') ? trim((string) $this->input('service_hours')) : null,
            'bio' => $this->filled('bio') ? trim((string) $this->input('bio')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'phone' => ['required', 'regex:/^628[0-9]{7,13}$/'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'owner_name' => ['required', 'string', 'min:3', 'max:120'],
            'business_name' => ['required', 'string', 'min:3', 'max:140'],
            'team_size' => ['required', 'integer', 'between:1,100'],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['integer', Rule::exists('categories', 'id')->where('is_active', true)],
            'service_areas' => ['required', 'array', 'min:1'],
            'service_areas.*' => ['integer', Rule::exists('service_areas', 'id')->where('is_active', true)],
            'base_address' => ['required', 'string', 'min:10', 'max:500'],
            'service_hours' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'agreement' => ['accepted'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap akun wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah terdaftar.',
            'phone.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'phone.regex' => 'Format nomor WhatsApp Indonesia tidak valid (contoh: 081292059125).',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'owner_name.required' => 'Nama pemilik usaha wajib diisi.',
            'business_name.required' => 'Nama bisnis atau usaha wajib diisi.',
            'team_size.required' => 'Jumlah personel atau anggota tim wajib diisi.',
            'team_size.between' => 'Jumlah tim harus antara 1 sampai 100 orang.',
            'categories.required' => 'Pilih minimal satu kategori keahlian.',
            'categories.min' => 'Pilih minimal satu kategori keahlian.',
            'service_areas.required' => 'Pilih minimal satu wilayah layanan.',
            'service_areas.min' => 'Pilih minimal satu wilayah layanan.',
            'base_address.required' => 'Alamat basis usaha wajib diisi untuk keperluan verifikasi admin.',
            'base_address.min' => 'Alamat basis usaha minimal 10 karakter.',
            'agreement.accepted' => 'Anda wajib menyetujui syarat kemitraan YaJasa.',
            'website.max' => 'Permintaan tidak dapat diproses.',
        ];
    }
}
