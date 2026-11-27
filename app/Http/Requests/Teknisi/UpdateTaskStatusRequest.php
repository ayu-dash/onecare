<?php

namespace App\Http\Requests\Teknisi;

use App\Enums\ComplaintStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTaskStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'teknisi';
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in([
                ComplaintStatus::Ditugaskan->value,
                ComplaintStatus::Diproses->value,
                ComplaintStatus::Selesai->value,
            ])],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
