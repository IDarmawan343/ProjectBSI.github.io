<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\ProductCategory;
use App\Models\News;
use Illuminate\Support\Facades\Storage;

class HomeController extends Controller
{
   public function index()
{
    // ✅ Aman kalau tabel settings kosong dan ada kolom wajib (bank_name)
    $setting = Setting::firstOrCreate(
        ['id' => 1],
        ['bank_name' => 'BANK SYARIAH INDONESIA • CABANG BANDUNG']
    );

    // HERO IMAGES (urutin sort_order)
    $images = $setting
        ? $setting->heroImages()
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($img) => Storage::url($img->path))
            ->all()
        : [];

    $hero = [
        'badge'    => $setting?->hero_badge ?? 'BANK SYARIAH INDONESIA • CABANG BANDUNG',
        'title'    => $setting?->hero_title ?? 'Layanan Perbankan Aman & Terpercaya',
        'subtitle' => $setting?->hero_subtitle ?? 'Solusi finansial berbasis prinsip syariah dengan sistem keamanan tinggi.',
        'cta_text' => $setting?->hero_cta_text ?? 'Produk & Layanan',
        'cta_link' => $setting?->hero_cta_link ?? '#produk',
        'images'   => $images,
    ];

    // ADVANTAGES (dinamis dari settings)
    $advantages = [
        'title' => $setting?->advantages_title ?? 'Keunggulan Kami',
        'message' => $setting?->advantages_message
            ?? "Assalamu'alaikum Warahmatullahi Wabarakatuh\nJadikan pengalaman Kamu lebih baik hari ini",
        'items' => (is_array($setting?->advantages_items) && count($setting->advantages_items))
            ? $setting->advantages_items
            : [
                'Terdaftar & Diawasi OJK',
                'Dijamin LPS',
                'Layanan Profesional',
                'Sistem Keamanan Tinggi',
            ],
    ];

    // PROFILE CABANG (dinamis dari settings)
    $profile = [
        'title'      => $setting?->profile_title ?? 'Profil Cabang',
        'badge'      => $setting?->profile_badge ?? 'Tentang Cabang',
        'image'      => ($setting?->profile_image)
            ? Storage::url($setting->profile_image)
            : asset('images/profil-cabang.jpg'),
        'desc_short' => $setting?->profile_desc_short
            ?? "Bank XYZ Cabang Bandung berdiri sejak tahun 2010 dan berkomitmen memberikan layanan perbankan terbaik dengan mengedepankan keamanan, kenyamanan, dan profesionalisme.",
        'desc_full'  => $setting?->profile_desc_full
            ?? "Bank XYZ Cabang Bandung terus berkembang dengan mengedepankan transformasi digital, peningkatan kualitas sumber daya manusia, serta inovasi produk keuangan yang sesuai dengan kebutuhan masyarakat modern. Komitmen ini menjadikan Bank XYZ Cabang Bandung sebagai mitra keuangan terpercaya.",
    ];

    // ✅ MAP (src dari dashboard settings)
    $map_src = $setting?->map_embed_src
        ?: 'https://maps.google.com/maps?q=bandung&t=&z=13&ie=UTF8&iwloc=&output=embed';

    /**
     * PRODUCTS (dinamis dari DB)
     */
    $cats = ProductCategory::with(['items' => function ($q) {
            $q->where('is_active', true)->orderBy('sort_order');
        }])
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->get()
        ->groupBy('scope');

    $computedProducts = [
        'individual' => ($cats->get('individual', collect()))->map(function ($cat) {
            return [
                'title' => $cat->title,
                'desc'  => $cat->desc,
                'items' => $cat->items->pluck('name')->values()->all(),
            ];
        })->values()->all(),

        'business' => ($cats->get('business', collect()))->map(function ($cat) {
            return [
                'title' => $cat->title,
                'desc'  => $cat->desc,
                'items' => $cat->items->pluck('name')->values()->all(),
            ];
        })->values()->all(),
    ];

    $hasAnyProducts = count($computedProducts['individual']) > 0 || count($computedProducts['business']) > 0;
    $products = $hasAnyProducts ? $computedProducts : null;

    /**
     * NEWS (dinamis dari DB)
     */
    $newsQuery = News::query()->where('is_active', true);

    // urut sort_order kalau ada
    try { $newsQuery->orderBy('sort_order'); } catch (\Throwable $e) {}

    // urut published_at kalau ada, kalau tidak created_at
    try { $newsQuery->orderByDesc('published_at'); }
    catch (\Throwable $e) { $newsQuery->orderByDesc('created_at'); }

    $news = $newsQuery->limit(8)->get();

    // ✅ Return cukup 1 dan variabel map yang benar: map_src
    return view('home', compact(
        'hero',
        'advantages',
        'products',
        'profile',
        'news',
        'map_src'
    ));
}
}
