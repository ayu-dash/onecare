<?php

namespace App\Http\Requests\Admin;

use App\Enums\ComplaintPriority;
use App\Enums\TechnicianStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('complaints.update') ?? false;
    }

    public function rules(): array
    {
        $complaint = $this->route('complaint');

        return [
            'technician_id' => [
                'required',
                'integer',
                Rule::exists('technicians', 'id')
                    ->whereNull('deleted_at')
                    ->whereNot('status', TechnicianStatus::Nonaktif->value)
                    ->where('keahlian', $complaint?->kategori),
            ],
            'prioritas' => ['required', Rule::in(array_map(fn ($c) => mb_strtolower($c->value), ComplaintPriority::cases()))],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('prioritas')) {
            $this->merge(['prioritas' => mb_strtolower((string) $this->input('prioritas'))]);
        }
    }
}
