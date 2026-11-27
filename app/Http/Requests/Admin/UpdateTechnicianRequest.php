<?php

namespace App\Http\Requests\Admin;

use App\Enums\TechnicianStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTechnicianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $technician = $this->route('technician');
        $userId = $technician?->user_id;

        return [
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'hp' => ['required', 'string', 'max:30'],
            'keahlian' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(TechnicianStatus::values())],
            'password' => ['nullable', 'string', 'min:8'],
        ];
    }
}
