@extends('admin.layouts.app')

@section('title', 'Tambah Kategori')
@section('header_title', 'Tambah Kategori')
@section('header_subtitle', 'Buat kategori baru untuk Produk & Layanan.')

@section('content')
<div class="max-w-3xl">

  <div class="bg-white border rounded-2xl p-6">
    <div class="mb-5">
      <h1 class="text-2xl font-bold text-gray-900">
        Tambah Kategori ({{ $scope==='individual' ? 'Individu' : 'Bisnis' }})
      </h1>
      <p class="text-sm text-gray-500 mt-1">
        Isi judul, deskripsi, urutan tampil, dan status aktif.
      </p>
    </div>

    <form action="{{ route('admin.products.store') }}" method="POST" class="space-y-4">
      @csrf

      <input type="hidden" name="scope" value="{{ $scope }}">

      <div>
        <label class="font-semibold text-sm text-gray-700">Judul</label>
        <input name="title"
               class="w-full border rounded-xl px-3 py-2 mt-2"
               placeholder="Contoh: Tabungan"
               required>
      </div>

      <div>
        <label class="font-semibold text-sm text-gray-700">Deskripsi</label>
        <textarea name="desc"
                  class="w-full border rounded-xl px-3 py-2 mt-2"
                  rows="3"
                  placeholder="Deskripsi singkat kategori..."></textarea>
      </div>

      <div class="flex flex-col sm:flex-row sm:items-center gap-3">
        <div>
          <label class="font-semibold text-sm text-gray-700">Urutan</label>
          <input name="sort_order"
                 type="number"
                 class="border rounded-xl px-3 py-2 mt-2 w-32"
                 value="0"
                 min="0">
        </div>

        <label class="flex items-center gap-2 text-sm text-gray-700 mt-2 sm:mt-7">
          <input type="checkbox" name="is_active" value="1" checked>
          Aktif
        </label>
      </div>

      <div class="pt-4 flex flex-col sm:flex-row gap-2">
        <a href="{{ route('admin.products.index', ['scope'=>$scope]) }}"
           class="px-4 py-2 rounded-xl border font-semibold text-gray-700 hover:bg-gray-50 transition text-center">
          Batal
        </a>

        <button class="px-4 py-2 rounded-xl bg-[#008189] text-white font-semibold hover:opacity-95 transition">
          Simpan
        </button>
      </div>
    </form>
  </div>

</div>
@endsection
