<?php

namespace App\Http\Requests\Admin;

use App\Enums\UnitStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('units.update') ?? false;
    }

    public function rules(): array
    {
        $unitId = $this->route('unit')?->id ?? $this->route('unit');

        return [
            'kode' => ['required', 'string', 'max:50', Rule::unique('units', 'kode')->ignore($unitId)],
            'nama' => ['required', 'string', 'max:255'],
            'gedung' => ['required', 'string', 'max:100'],
            'tipe' => ['required', 'string', 'max:50'],
            'lantai' => ['required', 'integer', 'min:0'],
            'luas' => ['required', 'integer', 'min:0'],
            'harga_sewa' => ['required', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(UnitStatus::values())],
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('harga') && ! $this->has('harga_sewa')) {
            $this->merge([
                'harga_sewa' => preg_replace('/\D/', '', (string) $this->input('harga')),
            ]);
        }
    }
}
