<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    private function getSetting(): Setting
    {
        $setting = Setting::first();

        if (!$setting) {
            $setting = new Setting();
            $setting->bank_name = 'Bank Syariah Indonesia'; // ✅ wajib agar tidak error
            $setting->save();
        }

        return $setting;
    }

    public function index()
    {
        $setting = $this->getSetting();
        return view('admin.profile.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = $this->getSetting();

        $data = $request->validate([
            'profile_title'      => 'nullable|string|max:150',
            'profile_badge'      => 'nullable|string|max:80',
            'profile_desc_short' => 'nullable|string',
            'profile_desc_full'  => 'nullable|string',
            'profile_image_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image'       => 'nullable|boolean',
        ]);

        $setting->profile_title      = $data['profile_title'] ?? $setting->profile_title;
        $setting->profile_badge      = $data['profile_badge'] ?? $setting->profile_badge;
        $setting->profile_desc_short = $data['profile_desc_short'] ?? $setting->profile_desc_short;
        $setting->profile_desc_full  = $data['profile_desc_full'] ?? $setting->profile_desc_full;

        // hapus gambar jika diminta
        if ($request->boolean('remove_image') && $setting->profile_image) {
            Storage::disk('public')->delete($setting->profile_image);
            $setting->profile_image = null;
        }

        // upload gambar baru
        if ($request->hasFile('profile_image_file')) {
            if ($setting->profile_image) {
                Storage::disk('public')->delete($setting->profile_image);
            }
            $setting->profile_image = $request->file('profile_image_file')->store('profile', 'public');
        }

        $setting->save();

        return back()->with('success', 'Profil cabang berhasil diperbarui.');
    }
}
