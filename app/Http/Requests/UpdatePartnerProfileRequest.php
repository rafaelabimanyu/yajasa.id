<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePartnerProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isMitra() === true && $this->user()?->vendor !== null;
    }

    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/[^0-9]/', '', (string) $this->input('phone', '')) ?? '';
        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        $this->merge([
            'phone' => $phone,
            'owner_name' => trim((string) $this->input('owner_name', '')),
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
            'owner_name' => ['required', 'string', 'min:3', 'max:120'],
            'business_name' => ['required', 'string', 'min:3', 'max:140'],
            'phone' => ['required', 'regex:/^628[0-9]{7,13}$/'],
            'team_size' => ['required', 'integer', 'between:1,100'],
            'base_address' => ['required', 'string', 'min:10', 'max:500'],
            'service_hours' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'is_available' => ['nullable', 'boolean'],
            'categories' => ['required', 'array', 'min:1'],
            'categories.*' => ['integer', Rule::exists('categories', 'id')->where('is_active', true)],
            'service_areas' => ['required', 'array', 'min:1'],
            'service_areas.*' => ['integer', Rule::exists('service_areas', 'id')->where('is_active', true)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'owner_name.required' => 'Nama pemilik usaha wajib diisi.',
            'business_name.required' => 'Nama bisnis atau usaha wajib diisi.',
            'phone.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'phone.regex' => 'Format nomor WhatsApp Indonesia tidak valid.',
            'team_size.between' => 'Jumlah tim harus antara 1 sampai 100 orang.',
            'base_address.required' => 'Alamat basis usaha wajib diisi.',
            'categories.required' => 'Pilih minimal satu kategori keahlian.',
            'service_areas.required' => 'Pilih minimal satu wilayah layanan.',
        ];
    }
}
