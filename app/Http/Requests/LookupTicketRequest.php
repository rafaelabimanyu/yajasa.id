<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LookupTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'ticket_code' => strtoupper(trim((string) $this->input('ticket_code', ''))),
            'phone_last4' => preg_replace('/[^0-9]/', '', (string) $this->input('phone_last4', '')) ?? '',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'ticket_code' => ['required', 'string', 'regex:/^YJ-\d{8}-[A-Z0-9]{4}$/'],
            'phone_last4' => ['required', 'digits:4'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'ticket_code.required' => 'Kode tiket wajib diisi.',
            'ticket_code.regex' => 'Format kode tiket harus seperti YJ-20261226-ABCD.',
            'phone_last4.required' => '4 digit terakhir nomor WhatsApp wajib diisi.',
            'phone_last4.digits' => 'Masukkan tepat 4 angka terakhir nomor WhatsApp Anda.',
        ];
    }
}
