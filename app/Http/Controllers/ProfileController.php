<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'hp' => ['nullable', 'string', 'max:30', 'regex:/^(\+62|62|0)[0-9\s\-()]{8,18}$/'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'hp.regex' => 'Nomor HP tidak valid. Gunakan format seperti 08123456789 atau +628123456789.',
        ]);

        $hp = $validated['hp'] ?? null;
        $hp = $hp === '' ? null : $hp;

        $userData = [
            'name' => $validated['nama'],
            'email' => $validated['email'],
            'no_hp' => $hp,
        ];

        $profile = $user->tenant ?? $user->technician;
        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $directory = match ($user->role) {
                'tenant' => 'tenants',
                'teknisi' => 'technicians',
                default => 'profiles',
            };
            $fotoPath = $request->file('foto')->store($directory, 'public');

            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }
            if ($profile?->foto && $profile->foto !== $user->foto) {
                Storage::disk('public')->delete($profile->foto);
            }

            $userData['foto'] = $fotoPath;
        }

        $user->update($userData);

        if ($profile) {
            $profileData = ['no_hp' => $hp];
            if ($fotoPath) {
                $profileData['foto'] = $fotoPath;
            }
            $profile->update($profileData);
        }

        return redirect()->route('profile.index')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return redirect()->route('profile.index')->with('success', 'Password berhasil diperbarui.');
    }
}
