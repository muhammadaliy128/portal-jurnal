<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\MediaStorage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProfileSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.profile.edit');
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'director_name' => ['required', 'string', 'max:255'],
            'director_title' => ['required', 'string', 'max:255'],
            'director_greeting_title' => ['required', 'string', 'max:255'],
            'director_greeting_body' => ['required', 'string'],
            'director_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'vision' => ['required', 'string', 'max:1000'],
            'mission' => ['required', 'string', 'max:4000'],
        ], [
            'director_name.required' => 'Nama rektor wajib diisi.',
            'director_title.required' => 'Jabatan rektor wajib diisi.',
            'director_greeting_title.required' => 'Judul sambutan wajib diisi.',
            'director_greeting_body.required' => 'Isi sambutan wajib diisi.',
            'director_photo.image' => 'Foto rektor harus berupa gambar.',
            'director_photo.mimes' => 'Format foto harus JPG, PNG, atau WebP.',
            'director_photo.max' => 'Ukuran foto maksimal 1 MB.',
            'vision.required' => 'Visi kampus wajib diisi.',
            'mission.required' => 'Misi kampus wajib diisi.',
        ]);

        $groups = [
            'director_name' => 'director',
            'director_title' => 'director',
            'director_greeting_title' => 'director',
            'director_greeting_body' => 'director',
            'vision' => 'vision_mission',
            'mission' => 'vision_mission',
        ];

        foreach ($groups as $key => $group) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $validated[$key], 'group' => $group]
            );
        }

        if ($request->hasFile('director_photo')) {
            MediaStorage::delete(Setting::getValue('director_photo'));

            $photoPath = MediaStorage::upload($request->file('director_photo'), 'settings');
            Setting::query()->updateOrCreate(
                ['key' => 'director_photo'],
                ['value' => $photoPath, 'group' => 'director']
            );
        }

        return redirect()
            ->route('admin.profile.edit')
            ->with('status', 'Sambutan rektor dan visi-misi berhasil diperbarui.');
    }
}
