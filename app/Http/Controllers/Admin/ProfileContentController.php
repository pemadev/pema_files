<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfileContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;

class ProfileContentController extends Controller
{
    public function index()
    {
        $profiles = ProfileContent::all()->groupBy('type');

        return view('admin.profil.index', compact('profiles'));
    }

    public function edit(string $type)
    {
        $profile = ProfileContent::firstOrNew(['type' => $type]);

        if (in_array($type, ['sambutan', 'sejarah', 'stakeholder'], true)) {
            return view('admin.profil.edit-' . $type, compact('profile', 'type'));
        }

        return view('admin.profil.edit', compact('profile', 'type'));
    }

    public function update(Request $request, $type)
    {
        $profile = ProfileContent::where('type', $type)->firstOrFail();

        $validated = $request->validate([
            'title'           => 'nullable|string|max:255',
            'content'         => 'nullable|string',
            'additional_info' => 'nullable|string',
            // Foto Direktur (Sambutan) boleh sampai 5MB, konten lain tetap 2MB
            'image'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:' . ($type === 'sambutan' ? 5120 : 2048),
            'image_left'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'image_right'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'person_name'     => 'nullable|string|max:255',
            'person_position' => 'nullable|string|max:255',
            'home_quote'      => 'nullable|string|max:600',
        ]);

        // Kutipan beranda hanya dipakai oleh Sambutan
        if ($type !== 'sambutan') {
            unset($validated['home_quote']);
        }

        // Kolom tambahan: abaikan bila kolomnya belum dibuat di database
        foreach (['person_name', 'person_position', 'home_quote'] as $kolom) {
            if (array_key_exists($kolom, $validated) && ! Schema::hasColumn($profile->getTable(), $kolom)) {
                unset($validated[$kolom]);
            }
        }

        $imageFields = ['image', 'image_left', 'image_right'];

        foreach ($imageFields as $field) {
            if ($request->hasFile($field)) {
                if ($profile->$field) {
                    Storage::disk('public')->delete($profile->$field);
                }
                $validated[$field] = $request->file($field)->store('profil', 'public');
            } else {
                unset($validated[$field]);
            }
        }

        $profile->update($validated);

        return redirect()->route('admin.profil.index')->with('success', "$type berhasil diperbarui.");
    }
}