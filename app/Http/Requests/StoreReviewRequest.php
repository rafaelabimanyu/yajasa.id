<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone_last4' => preg_replace('/[^0-9]/', '', (string) $this->input('phone_last4', '')) ?? '',
            'comment' => $this->filled('comment') ? trim((string) $this->input('comment')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'phone_last4' => ['required', 'digits:4'],
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone_last4.required' => '4 digit terakhir nomor WhatsApp wajib diisi untuk verifikasi.',
            'phone_last4.digits' => 'Masukkan tepat 4 angka terakhir nomor WhatsApp Anda.',
            'rating.required' => 'Pilih penilaian bintang 1 sampai 5.',
            'rating.between' => 'Penilaian harus di antara 1 sampai 5 bintang.',
            'comment.max' => 'Ulasan maksimal 1000 karakter.',
        ];
    }
}
