@extends('admin.layouts.app')

@section('title', 'Edit Kategori')
@section('header_title', 'Edit Kategori')
@section('header_subtitle', 'Perbarui kategori untuk Produk & Layanan.')

@section('content')
<div class="max-w-3xl">

  <div class="bg-white border rounded-2xl p-6">
    <div class="mb-5">
      <h1 class="text-2xl font-bold text-gray-900">Edit Kategori</h1>
      <p class="text-sm text-gray-500 mt-1">
        Ubah scope, judul, deskripsi, urutan, dan status aktif.
      </p>
    </div>

    <form action="{{ route('admin.products.update', $category) }}" method="POST" class="space-y-4">
      @csrf
      @method('PUT')

      <div>
        <label class="font-semibold text-sm text-gray-700">Scope</label>
        <select name="scope" class="w-full border rounded-xl px-3 py-2 mt-2">
          <option value="individual" {{ $category->scope==='individual' ? 'selected' : '' }}>Individu</option>
          <option value="business" {{ $category->scope==='business' ? 'selected' : '' }}>Bisnis</option>
        </select>
        <div class="text-xs text-gray-500 mt-2">
          Individu = layanan nasabah perorangan, Bisnis = layanan institusi/perusahaan.
        </div>
      </div>

      <div>
        <label class="font-semibold text-sm text-gray-700">Judul</label>
        <input name="title"
               class="w-full border rounded-xl px-3 py-2 mt-2"
               value="{{ $category->title }}"
               required>
      </div>

      <div>
        <label class="font-semibold text-sm text-gray-700">Deskripsi</label>
        <textarea name="desc"
                  class="w-full border rounded-xl px-3 py-2 mt-2"
                  rows="3">{{ $category->desc }}</textarea>
      </div>

      <div class="flex flex-col sm:flex-row sm:items-center gap-3">
        <div>
          <label class="font-semibold text-sm text-gray-700">Urutan</label>
          <input name="sort_order"
                 type="number"
                 class="border rounded-xl px-3 py-2 mt-2 w-32"
                 value="{{ $category->sort_order }}"
                 min="0">
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-700 mt-2 sm:mt-7">
          <input type="checkbox" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }}>
          Aktif
        </label>
      </div>

      <div class="pt-4 flex flex-col sm:flex-row gap-2">
        <a href="{{ route('admin.products.index', ['scope' => $category->scope, 'category' => $category->id]) }}"
           class="px-4 py-2 rounded-xl border font-semibold text-gray-700 hover:bg-gray-50 transition text-center">
          Kembali
        </a>

        <button class="px-4 py-2 rounded-xl bg-[#008189] text-white font-semibold hover:opacity-95 transition">
          Update
        </button>
      </div>
    </form>
  </div>

</div>
@endsection
