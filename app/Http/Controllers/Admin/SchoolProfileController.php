<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SchoolProfileController extends Controller
{
    public function edit(): View
    {
        $profile = $this->profile();

        return view('admin.school-profile.edit', compact('profile'));
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = $this->profile();

        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:255'],
            'npsn' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string'],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string', 'max:50'],
            'headmaster_name' => ['nullable', 'string', 'max:255'],
            'headmaster_message' => ['nullable', 'string'],
            'history' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'academic_info' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'school_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'maps_embed' => ['nullable', 'string'],
        ]);

        if ($request->hasFile('logo')) {
            if ($profile->logo) {
                Storage::disk('public')->delete($profile->logo);
            }

            $validated['logo'] = $request->file('logo')->store('school', 'public');
        }

        if ($request->hasFile('school_photo')) {
            if ($profile->school_photo) {
                Storage::disk('public')->delete($profile->school_photo);
            }

            $validated['school_photo'] = $request->file('school_photo')->store('school', 'public');
        }

        $validated['name'] = $validated['school_name'];
        $validated['map_embed_url'] = $validated['maps_embed'] ?? null;

        $profile->update($validated);

        return redirect()->route('admin.school-profile.edit')->with('success', 'Profil sekolah berhasil diperbarui.');
    }

    private function profile(): SchoolProfile
    {
        return SchoolProfile::firstOrCreate([], [
            'name' => 'Nama Sekolah',
            'school_name' => 'Nama Sekolah',
        ]);
    }
}
