<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = Setting::singleton();
        return view('admin.settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $setting = Setting::singleton();

        $data = $request->validate([
            // GENERAL
            'bank_name' => 'required|string|max:255',
            'tagline'   => 'nullable|string|max:255',
            'address'   => 'nullable|string',
            'phone'     => 'nullable|string|max:50',
            'email'     => 'nullable|email|max:255',

            // HERO TEXT
            'hero_badge'    => 'nullable|string|max:255',
            'hero_title'    => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string',
            'hero_cta_text' => 'nullable|string|max:255',
            'hero_cta_link' => 'nullable|string|max:255',

            // ADVANTAGES
            'advantages_title'   => 'nullable|string|max:255',
            'advantages_message' => 'nullable|string',
            'advantages_items_text' => 'nullable|string',

            // ✅ MAP SRC
            'map_embed_src' => 'nullable|string',
        ]);

        // Parse textarea items -> array
        $lines = preg_split("/\r\n|\n|\r/", (string)($data['advantages_items_text'] ?? ''));
        $items = collect($lines)
            ->map(fn ($x) => trim($x))
            ->filter()
            ->values()
            ->take(8)
            ->all();

        unset($data['advantages_items_text']);

        // ✅ Simpan
        $setting->fill($data);
        $setting->advantages_items = $items;
        $setting->save();

        return redirect()
            ->route('admin.settings')
            ->with('success', 'Settings berhasil disimpan.');
    }
}
