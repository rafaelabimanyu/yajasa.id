<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $phone = preg_replace('/[^0-9]/', '', (string) $this->input('customer_phone', '')) ?? '';
        if (str_starts_with($phone, '0')) {
            $phone = '62'.substr($phone, 1);
        }

        $this->merge([
            'customer_name' => trim((string) $this->input('customer_name', '')),
            'customer_phone' => $phone,
            'customer_email' => $this->filled('customer_email') ? trim((string) $this->input('customer_email')) : null,
            'address_detail' => trim((string) $this->input('address_detail', '')),
            'address_landmark' => $this->filled('address_landmark') ? trim((string) $this->input('address_landmark')) : null,
            'problem_summary' => trim((string) $this->input('problem_summary', '')),
            'preferred_vendor_slug' => $this->filled('preferred_vendor_slug') ? trim((string) $this->input('preferred_vendor_slug')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')->where('is_active', true)],
            'service_area_id' => ['required', 'integer', Rule::exists('service_areas', 'id')->where('is_active', true)],
            'preferred_vendor_slug' => ['nullable', 'string', 'max:160', Rule::exists('vendors', 'slug')->where('verification_status', 'verified')],
            'customer_name' => ['required', 'string', 'min:3', 'max:120'],
            'customer_phone' => ['required', 'regex:/^628[0-9]{7,13}$/'],
            'customer_email' => ['nullable', 'email', 'max:160'],
            'address_detail' => ['required', 'string', 'min:10', 'max:1000'],
            'address_landmark' => ['nullable', 'string', 'max:180'],
            'problem_summary' => ['required', 'string', 'min:10', 'max:2000'],
            'preferred_schedule' => ['nullable', 'date', 'after_or_equal:today'],
            'evidence' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:3072'],
            'website' => ['nullable', 'max:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'Silakan pilih kategori layanan.',
            'category_id.exists' => 'Kategori layanan tidak tersedia.',
            'service_area_id.required' => 'Silakan pilih area layanan.',
            'service_area_id.exists' => 'Area layanan tidak tersedia.',
            'customer_name.required' => 'Nama lengkap pemesan wajib diisi.',
            'customer_name.min' => 'Nama lengkap minimal 3 karakter.',
            'customer_phone.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'customer_phone.regex' => 'Format nomor WhatsApp Indonesia tidak valid.',
            'customer_email.email' => 'Format alamat email tidak valid.',
            'address_detail.required' => 'Alamat detail lokasi wajib diisi.',
            'address_detail.min' => 'Mohon tuliskan alamat lokasi lebih lengkap (minimal 10 karakter).',
            'problem_summary.required' => 'Uraian pekerjaan atau keluhan wajib diisi.',
            'problem_summary.min' => 'Uraian pekerjaan minimal 10 karakter.',
            'preferred_schedule.after_or_equal' => 'Jadwal pilihan tidak boleh di masa lalu.',
            'evidence.image' => 'File bukti harus berupa gambar.',
            'evidence.mimes' => 'Format bukti foto harus JPG, PNG, atau WEBP.',
            'evidence.max' => 'Ukuran bukti foto maksimal 3 MB.',
            'website.max' => 'Permintaan tidak dapat diproses.',
        ];
    }
}
