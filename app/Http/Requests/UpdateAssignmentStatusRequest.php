<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAssignmentStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isMitra() === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([OrderStatus::InProgress->value, OrderStatus::Completed->value])],
            'final_price' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'note' => ['nullable', 'string', 'max:500'],
            'evidence' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'mimetypes:image/jpeg,image/png,image/webp', 'max:3072'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Pilih status pekerjaan berikutnya.',
            'status.in' => 'Status pekerjaan tidak valid.',
            'final_price.integer' => 'Nominal akhir harus berupa angka bulat Rupiah.',
            'evidence.image' => 'Bukti harus berupa file gambar.',
            'evidence.mimes' => 'Format bukti foto harus JPG, PNG, atau WEBP.',
            'evidence.max' => 'Ukuran bukti foto maksimal 3 MB.',
        ];
    }
}
