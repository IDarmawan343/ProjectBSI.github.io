@extends('admin.layouts.app')

@section('title','Tambah Berita')
@section('header_title','Tambah Berita')
@section('header_subtitle','Buat berita baru.')

@section('content')
<div class="max-w-3xl">
  <div class="bg-white border rounded-2xl p-6">
    <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf

      <div>
        <label class="text-sm font-semibold">Judul</label>
        <input name="title" class="w-full border rounded-xl px-3 py-2 mt-2" required>
      </div>

      <div>
        <label class="text-sm font-semibold">Kategori</label>
        <input name="category" class="w-full border rounded-xl px-3 py-2 mt-2" placeholder="contoh: Informasi Cabang">
      </div>

      <div>
        <label class="text-sm font-semibold">Deskripsi singkat (untuk card)</label>
        <textarea name="excerpt" class="w-full border rounded-xl px-3 py-2 mt-2" rows="3"></textarea>
      </div>

      <div>
        <label class="text-sm font-semibold">Isi berita</label>
        <textarea name="content" class="w-full border rounded-xl px-3 py-2 mt-2" rows="7"></textarea>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="text-sm font-semibold">Tanggal publish</label>
          <input type="date" name="published_at" class="w-full border rounded-xl px-3 py-2 mt-2">
        </div>
        <div>
          <label class="text-sm font-semibold">Urutan</label>
          <input type="number" name="sort_order" value="0" min="0" class="w-full border rounded-xl px-3 py-2 mt-2">
        </div>
      </div>

      <div>
        <label class="text-sm font-semibold">Gambar</label>
        <input type="file" name="image_file" class="w-full border rounded-xl px-3 py-2 mt-2">
      </div>

      <label class="inline-flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" checked>
        Aktif
      </label>

      <div class="flex gap-2 pt-2">
        <a href="{{ route('admin.news.index') }}" class="px-4 py-2 rounded-xl border font-semibold">Batal</a>
        <button class="px-4 py-2 rounded-xl bg-[#008189] text-white font-semibold">Simpan</button>
      </div>
    </form>
  </div>
</div>
@endsection
