<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroImage;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroImageController extends Controller
{
    /**
     * Ambil settings pertama. Jika belum ada, buat record baru
     * dengan nilai default untuk kolom-kolom yang wajib (NOT NULL).
     */
    private function getSetting(): Setting
    {
        $setting = Setting::first();

        if (!$setting) {
            $setting = new Setting();

            // ✅ WAJIB: sesuaikan dengan kolom NOT NULL di tabel settings kamu
            $setting->bank_name = 'Bank Syariah Indonesia';

            // Kalau ada kolom lain yang NOT NULL tanpa default, isi juga di sini.
            // Contoh:
            // $setting->address = '-';
            // $setting->phone = '-';

            $setting->save();
        }

        return $setting;
    }

    public function index()
    {
        $setting = $this->getSetting();
        $images  = $setting->heroImages()->orderBy('sort_order')->get();

        return view('admin.hero.images', compact('setting', 'images'));
    }

    public function store(Request $request)
    {
        $setting = $this->getSetting();

        $data = $request->validate([
            'images'   => 'required|array',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $maxOrder = (int) $setting->heroImages()->max('sort_order');

        foreach ($request->file('images') as $i => $file) {
            $path = $file->store('hero', 'public');

            HeroImage::create([
                'setting_id' => $setting->id,
                'path'       => $path,
                'label'      => null,
                'sort_order' => $maxOrder + $i + 1,
            ]);
        }

        return back()->with('success', 'Gambar hero berhasil ditambahkan.');
    }

    public function update(Request $request, HeroImage $heroImage)
    {
        $data = $request->validate([
            'label' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($heroImage->path);
            $heroImage->path = $request->file('image')->store('hero', 'public');
        }

        $heroImage->label = $data['label'] ?? $heroImage->label;
        $heroImage->save();

        return back()->with('success', 'Gambar hero berhasil diperbarui.');
    }

    public function destroy(HeroImage $heroImage)
    {
        Storage::disk('public')->delete($heroImage->path);
        $heroImage->delete();

        return back()->with('success', 'Gambar hero berhasil dihapus.');
    }

    public function reorder(Request $request)
    {
        $data = $request->validate([
            'orders'           => 'required|array',
            'orders.*.id'      => 'required|integer|exists:hero_images,id',
            'orders.*.order'   => 'required|integer|min:0',
        ]);

        foreach ($data['orders'] as $row) {
            HeroImage::where('id', $row['id'])->update(['sort_order' => $row['order']]);
        }

        return response()->json(['ok' => true]);
    }
}
