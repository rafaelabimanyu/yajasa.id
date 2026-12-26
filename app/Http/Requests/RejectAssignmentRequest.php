<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RejectAssignmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isMitra() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'reject_reason' => trim((string) $this->input('reject_reason', '')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'reject_reason' => ['required', 'string', 'min:5', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reject_reason.required' => 'Alasan penolakan wajib diisi agar tiket dapat dialihkan.',
            'reject_reason.min' => 'Alasan penolakan minimal 5 karakter.',
            'reject_reason.max' => 'Alasan penolakan maksimal 255 karakter.',
        ];
    }
}
