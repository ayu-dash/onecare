<?php

namespace App\Http\Requests\Tenant;

use App\Enums\ComplaintPriority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'tenant';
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
