<?php

namespace App\Http\Controllers;

use App\Models\CompanyProfile;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    /**
     * Menampilkan halaman profil perusahaan.
     */
    public function edit()
    {
        $profile = CompanyProfile::first();

        return view('admin.company-profile.edit', compact('profile'));
    }

    /**
     * Menyimpan perubahan profil perusahaan.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'history' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $profile = CompanyProfile::first();

        if (!$profile) {
            $profile = new CompanyProfile();
        }

        // Upload logo perusahaan
        if ($request->hasFile('logo')) {

            // Hapus logo lama
            if ($profile->logo) {
                Storage::disk('public')->delete($profile->logo);
            }

            // Simpan logo baru
            $validated['logo'] = $request->file('logo')
                ->store('company-profile', 'public');
        }

        $profile->fill($validated);
        $profile->save();

        // Catat aktivitas
        Activity::create([
            'admin_name' => session('admin_name'),
            'action' => 'update',
            'description' => 'Memperbarui profil perusahaan "' . $profile->company_name . '"',
        ]);

        return redirect()
            ->route('admin.company-profile.edit')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}