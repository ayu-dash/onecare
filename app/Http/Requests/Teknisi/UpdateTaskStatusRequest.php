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
        $complaint = $this->route('complaint');
        $current = $complaint?->status;

        $allowed = match ($current) {
            ComplaintStatus::Ditugaskan, ComplaintStatus::Menunggu => [
                ComplaintStatus::Diproses->value,
                ComplaintStatus::Selesai->value,
            ],
            ComplaintStatus::Diproses => [
                ComplaintStatus::Selesai->value,
            ],
            default => [],
        };

        return [
            'status' => ['required', Rule::in($allowed)],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
