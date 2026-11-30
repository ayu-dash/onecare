<?php

namespace App\Http\Requests\Admin;

use App\Enums\TechnicianStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTechnicianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('technicians.update') ?? false;
    }

    public function rules(): array
    {
        $technician = $this->route('technician');
        $userId = $technician?->user_id;

        return [
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'hp' => ['required', 'string', 'max:30', 'regex:/^(\+62|62|0)[0-9\s\-()]{8,18}$/'],
            'keahlian' => ['required', 'string', Rule::exists('complaint_categories', 'name')],
            'status' => ['required', Rule::in(TechnicianStatus::values())],
            'password' => ['nullable', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'hp.regex' => 'Nomor HP tidak valid. Gunakan format seperti 08123456789 atau +628123456789.',
        ];
    }
}
