<?php

namespace App\Http\Requests\Admin;

use App\Models\Unit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('tenants.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'hp' => ['required', 'string', 'max:30', 'regex:/^(\+62|62|0)[0-9\s\-()]{8,18}$/'],
            'usaha' => ['nullable', 'string', 'max:255'],
            'unit_id' => ['required', 'integer', Rule::exists('units', 'id')->whereNull('deleted_at')],
            'mulai' => ['required', 'date'],
            'akhir' => ['required', 'date', 'after_or_equal:mulai'],
            'password' => ['required', 'string', 'min:8'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('unit') && ! $this->has('unit_id')) {
            $unit = $this->input('unit');
            if (is_numeric($unit)) {
                $this->merge(['unit_id' => $unit]);
            } else {
                $unitModel = Unit::where('kode', $unit)->first();
                if ($unitModel) {
                    $this->merge(['unit_id' => $unitModel->id]);
                }
            }
        }
    }

    public function messages(): array
    {
        return [
            'hp.regex' => 'Nomor HP tidak valid. Gunakan format seperti 08123456789 atau +628123456789.',
        ];
    }
}
