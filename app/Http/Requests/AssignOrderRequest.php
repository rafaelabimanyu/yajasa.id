<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'mode' => (string) $this->input('mode', 'auto'),
            'reason' => $this->filled('reason') ? trim((string) $this->input('reason')) : null,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'mode' => ['required', Rule::in(['auto', 'manual'])],
            'vendor_id' => ['required_if:mode,manual', 'nullable', 'integer', Rule::exists('vendors', 'id')],
            'reason' => ['required_if:mode,manual', 'nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'mode.required' => 'Pilih mode penugasan.',
            'vendor_id.required_if' => 'Pilih mitra saat menggunakan penugasan manual.',
            'reason.required_if' => 'Alasan wajib diisi saat menggunakan penugasan manual.',
        ];
    }
}
