@extends('admin.layouts.app')

@section('title', 'Profil Cabang')
@section('header_title', 'Profil Cabang')
@section('header_subtitle', 'Kelola konten section profil cabang di halaman utama.')

@section('content')
<div class="max-w-4xl">

  @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 text-green-800 border border-green-200 rounded-xl">
      {{ session('success') }}
    </div>
  @endif

  @php
    $img = $setting->profile_image ? Storage::url($setting->profile_image) : asset('images/profil-cabang.jpg');
  @endphp

  <div class="bg-white border rounded-2xl p-6">
    <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf

      <div>
        <label class="text-sm font-semibold text-gray-700">Judul</label>
        <input name="profile_title"
               value="{{ old('profile_title', $setting->profile_title ?? 'Profil Cabang') }}"
               class="w-full border rounded-xl px-3 py-2 mt-2">
      </div>

      <div>
        <label class="text-sm font-semibold text-gray-700">Badge</label>
        <input name="profile_badge"
               value="{{ old('profile_badge', $setting->profile_badge ?? 'Tentang Cabang') }}"
               class="w-full border rounded-xl px-3 py-2 mt-2">
      </div>

      <div>
        <label class="text-sm font-semibold text-gray-700">Gambar Profil</label>

        <div class="mt-2 grid sm:grid-cols-12 gap-4 items-start">
          <div class="sm:col-span-5">
            <img src="{{ $img }}" class="w-full h-44 object-cover rounded-xl border" alt="Preview Profil">
          </div>

          <div class="sm:col-span-7 space-y-2">
            <input type="file" name="profile_image_file" class="w-full border rounded-xl px-3 py-2">
            <label class="flex items-center gap-2 text-sm text-gray-700">
              <input type="checkbox" name="remove_image" value="1">
              Hapus gambar (kembali ke default)
            </label>
            <p class="text-xs text-gray-500">JPG/PNG/WEBP max 2MB.</p>
          </div>
        </div>
      </div>

      <div>
        <label class="text-sm font-semibold text-gray-700">Deskripsi Singkat</label>
        <textarea name="profile_desc_short"
                  class="w-full border rounded-xl px-3 py-2 mt-2"
                  rows="3">{{ old('profile_desc_short', $setting->profile_desc_short ?? '') }}</textarea>
      </div>

      <div>
        <label class="text-sm font-semibold text-gray-700">Deskripsi Lengkap</label>
        <textarea name="profile_desc_full"
                  class="w-full border rounded-xl px-3 py-2 mt-2"
                  rows="4">{{ old('profile_desc_full', $setting->profile_desc_full ?? '') }}</textarea>
      </div>

      <div class="pt-2 flex gap-2">
        <button class="px-4 py-2 rounded-xl bg-[#008189] text-white font-semibold hover:opacity-95 transition">
          Simpan
        </button>
        <a href="{{ route('admin.dashboard') }}"
           class="px-4 py-2 rounded-xl border font-semibold text-gray-700 hover:bg-gray-50 transition">
          Kembali
        </a>
      </div>

    </form>
  </div>

</div>
@endsection
