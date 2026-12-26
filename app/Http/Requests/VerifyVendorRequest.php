<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\VerificationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VerifyVendorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'verification_note' => $this->filled('verification_note') ? trim((string) $this->input('verification_note')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'verification_status' => [
                'required',
                Rule::in([
                    VerificationStatus::Verified->value,
                    VerificationStatus::Rejected->value,
                    VerificationStatus::Suspended->value,
                ]),
            ],
            'verification_note' => [
                Rule::requiredIf(fn () => in_array((string) $this->input('verification_status'), [
                    VerificationStatus::Rejected->value,
                    VerificationStatus::Suspended->value,
                ], true)),
                'nullable',
                'string',
                'max:500',
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'verification_status.required' => 'Pilih status verifikasi mitra.',
            'verification_status.in' => 'Status verifikasi tidak valid.',
            'verification_note.required' => 'Catatan alasan wajib diisi saat menolak atau menangguhkan mitra.',
            'verification_note.max' => 'Catatan maksimal 500 karakter.',
        ];
    }
}
