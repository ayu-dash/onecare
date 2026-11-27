<?php

namespace App\Http\Requests\Tenant;

use App\Enums\ComplaintPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('complaints.view-own') ?? false;
    }

    protected function prepareForValidation(): void
    {
        $map = ['rendah' => 'Rendah', 'sedang' => 'Sedang', 'tinggi' => 'Tinggi'];
        $prioritas = $this->input('prioritas');
        if (is_string($prioritas) && isset($map[mb_strtolower($prioritas)])) {
            $this->merge(['prioritas' => $map[mb_strtolower($prioritas)]]);
        }
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', Rule::in(['AC & Sirkulasi', 'Plumbing', 'Kelistrikan', 'Fasilitas', 'Struktural'])],
            'prioritas' => ['required', Rule::in(ComplaintPriority::values())],
            'deskripsi' => ['required', 'string'],
            'foto' => ['nullable', 'array'],
            'foto.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }
}
