@extends('admin.layouts.app')

@section('content')
<div class="max-w-7xl mx-auto">

    {{-- TOP BAR: SAVE + SUCCESS (SEJAJAR) --}}
    <div class="sticky top-0 z-10 -mx-4 px-4 sm:px-3 py-1 bg-gray-100/90 backdrop-blur border-b">
        <div class="flex items-center justify-between gap-3">
            {{-- SUCCESS (kiri) --}}
            <div class="min-w-0">
                @if(session('success'))
                    <div class="px-3 py-2 bg-green-50 text-green-800 border border-green-200 rounded-lg text-xs truncate">
                        {{ session('success') }}
                    </div>
                @endif
            </div>

            {{-- BUTTON (kanan) --}}
            <button form="settingsForm" type="submit"
                    class="shrink-0 px-4 py-2 bg-[#008189] text-white rounded-lg text-xs font-semibold
                           hover:opacity-95 transition shadow-sm">
                Simpan Perubahan
            </button>
        </div>

        {{-- VALIDATION ERRORS (ringkas) --}}
        @if ($errors->any())
            <div class="mt-2 p-3 bg-red-50 text-red-800 border border-red-200 rounded-lg text-xs">
                <div class="font-semibold mb-1">Periksa kembali input:</div>
                <ul class="list-disc ml-5 space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- FORM --}}
    <form id="settingsForm" action="{{ route('admin.settings.update') }}" method="POST"
          class="mt-4 bg-white border shadow-sm rounded-2xl p-5 sm:p-6 space-y-6">
        @csrf

        {{-- GRID: GENERAL + HERO TEXT (biar tidak kepanjangan) --}}
        <div class="grid lg:grid-cols-2 gap-6">

            {{-- GENERAL --}}
            <section class="rounded-xl border bg-white p-4">
                <div class="mb-3">
                    <h2 class="text-sm font-bold text-gray-900">Informasi Umum</h2>
                    <p class="text-xs text-gray-500">Data umum yang tampil di website.</p>
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div class="sm:col-span-2">
                        <label class="text-xs font-semibold text-gray-700">Nama Bank</label>
                        <input type="text" name="bank_name"
                               value="{{ old('bank_name', $setting->bank_name) }}"
                               class="w-full mt-1 border rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#008189]/25">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-xs font-semibold text-gray-700">Tagline</label>
                        <input type="text" name="tagline"
                               value="{{ old('tagline', $setting->tagline) }}"
                               class="w-full mt-1 border rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#008189]/25">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-xs font-semibold text-gray-700">Alamat</label>
                        <textarea name="address"
                                  class="w-full mt-1 border rounded-lg px-3 py-2 text-sm h-20
                                         focus:outline-none focus:ring-2 focus:ring-[#008189]/25">{{ old('address', $setting->address) }}</textarea>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-gray-700">Phone</label>
                        <input type="text" name="phone"
                               value="{{ old('phone', $setting->phone) }}"
                               class="w-full mt-1 border rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#008189]/25">
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-gray-700">Email</label>
                        <input type="email" name="email"
                               value="{{ old('email', $setting->email) }}"
                               class="w-full mt-1 border rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#008189]/25">
                    </div>
                </div>
            </section>

            {{-- HERO TEXT --}}
            <section class="rounded-xl border bg-white p-4">
                <div class="mb-3 flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-gray-900">Hero (Teks)</h2>
                        <p class="text-xs text-gray-500">Atur badge, judul, deskripsi, dan tombol CTA.</p>
                    </div>
                    <a href="{{ route('admin.hero.images') }}"
                       class="shrink-0 text-xs font-semibold text-[#008189] hover:underline">
                        Kelola Gambar →
                    </a>
                </div>

                <div class="grid sm:grid-cols-2 gap-3">
                    <div class="sm:col-span-2">
                        <label class="text-xs font-semibold text-gray-700">Hero Badge</label>
                        <input type="text" name="hero_badge"
                               value="{{ old('hero_badge', $setting->hero_badge) }}"
                               class="w-full mt-1 border rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#008189]/25">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-xs font-semibold text-gray-700">Hero Title</label>
                        <input type="text" name="hero_title"
                               value="{{ old('hero_title', $setting->hero_title) }}"
                               class="w-full mt-1 border rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#008189]/25">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="text-xs font-semibold text-gray-700">Hero Subtitle</label>
                        <textarea name="hero_subtitle"
                                  class="w-full mt-1 border rounded-lg px-3 py-2 text-sm h-24
                                         focus:outline-none focus:ring-2 focus:ring-[#008189]/25">{{ old('hero_subtitle', $setting->hero_subtitle) }}</textarea>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-gray-700">CTA Text</label>
                        <input type="text" name="hero_cta_text"
                               value="{{ old('hero_cta_text', $setting->hero_cta_text) }}"
                               class="w-full mt-1 border rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#008189]/25">
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-gray-700">CTA Link</label>
                        <input type="text" name="hero_cta_link"
                               value="{{ old('hero_cta_link', $setting->hero_cta_link) }}"
                               class="w-full mt-1 border rounded-lg px-3 py-2 text-sm
                                      focus:outline-none focus:ring-2 focus:ring-[#008189]/25">
                        <p class="text-[11px] text-gray-500 mt-1">Contoh: <span class="font-mono">#produk</span> atau <span class="font-mono">/produk</span></p>
                    </div>
                </div>
            </section>
        </div>

        {{-- ADVANTAGES: dibuat LEBAR (full row), layout 2 kolom agar ringkas --}}
        <section class="rounded-xl border bg-white p-4">
            <div class="mb-3">
                <h2 class="text-sm font-bold text-gray-900">Keunggulan</h2>
                <p class="text-xs text-gray-500">Judul, teks tengah, dan daftar item (1 baris = 1 item).</p>
            </div>

            <div class="grid lg:grid-cols-12 gap-4">
                <div class="lg:col-span-4">
                    <label class="text-xs font-semibold text-gray-700">Judul Keunggulan</label>
                    <input type="text" name="advantages_title"
                           value="{{ old('advantages_title', $setting->advantages_title) }}"
                           class="w-full mt-1 border rounded-lg px-3 py-2 text-sm
                                  focus:outline-none focus:ring-2 focus:ring-[#008189]/25">
                </div>

                <div class="lg:col-span-4">
                    <label class="text-xs font-semibold text-gray-700">Teks Tengah</label>
                    <textarea name="advantages_message"
                              class="w-full mt-1 border rounded-lg px-3 py-2 text-sm h-24
                                     focus:outline-none focus:ring-2 focus:ring-[#008189]/25"
                              placeholder="Assalamu'alaikum Warahmatullahi Wabarakatuh&#10;Jadikan pengalaman Kamu lebih baik hari ini">{{ old('advantages_message', $setting->advantages_message) }}</textarea>
                    <p class="text-[11px] text-gray-500 mt-1">Enter untuk baris baru.</p>
                </div>

                <div class="lg:col-span-4">
                    <label class="text-xs font-semibold text-gray-700">Daftar Keunggulan</label>
                    <textarea name="advantages_items_text"
                              class="w-full mt-1 border rounded-lg px-3 py-2 text-sm h-24
                                     focus:outline-none focus:ring-2 focus:ring-[#008189]/25"
                              placeholder="Terdaftar & Diawasi OJK&#10;Dijamin LPS&#10;Layanan Profesional&#10;Sistem Keamanan Tinggi">{{ old('advantages_items_text', is_array($setting->advantages_items) ? implode("\n", $setting->advantages_items) : '') }}</textarea>
                    <p class="text-[11px] text-gray-500 mt-1">Saran: maksimal 8 item.</p>
                </div>
            </div>
        </section>
    


        {{-- MAP (Lokasi Kami) --}}
    <section class="rounded-xl border bg-white p-4">
    <div class="mb-3">
        <h2 class="text-sm font-bold text-gray-900">Lokasi (Google Maps)</h2>
        <p class="text-xs text-gray-500">Tempelkan nilai <span class="font-mono">src</span> dari iframe Google Maps.</p>
    </div>

    <label class="text-xs font-semibold text-gray-700">Maps Embed SRC</label>
    <textarea name="map_embed_src"
                class="w-full mt-1 border rounded-lg px-3 py-2 text-sm h-24
                    focus:outline-none focus:ring-2 focus:ring-[#008189]/25"
                placeholder="https://maps.google.com/maps?q=bandung&t=&z=13&ie=UTF8&iwloc=&output=embed">{{ old('map_embed_src', $setting->map_embed_src) }}</textarea>

    <p class="text-[11px] text-gray-500 mt-2">
        Contoh: <span class="font-mono">https://maps.google.com/maps?q=bandung&...&output=embed</span>
    </p>
    </section>


    </form>
</div>
{{-- PREVIEW MAP (opsional) --}}
@php($previewSrc = old('map_embed_src', $setting->map_embed_src))
@if($previewSrc)
<div class="sm:col-span-2">
    <div class="mt-2 rounded-xl overflow-hidden border">
        <iframe class="w-full h-56"
                src="{{ $previewSrc }}"
                loading="lazy"></iframe>
    </div>
</div>
@endif


@endsection
