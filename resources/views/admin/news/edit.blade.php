@extends('admin.layouts.app')

@section('title','Edit Berita')
@section('header_title','Edit Berita')
@section('header_subtitle','Perbarui berita.')

@section('content')
<div class="max-w-3xl">
  <div class="bg-white border rounded-2xl p-6">
    <form action="{{ route('admin.news.update',$news) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
      @csrf @method('PUT')

      <div>
        <label class="text-sm font-semibold">Judul</label>
        <input name="title" value="{{ $news->title }}" class="w-full border rounded-xl px-3 py-2 mt-2" required>
      </div>

      <div>
        <label class="text-sm font-semibold">Kategori</label>
        <input name="category" value="{{ $news->category }}" class="w-full border rounded-xl px-3 py-2 mt-2">
      </div>

      <div>
        <label class="text-sm font-semibold">Deskripsi singkat</label>
        <textarea name="excerpt" class="w-full border rounded-xl px-3 py-2 mt-2" rows="3">{{ $news->excerpt }}</textarea>
      </div>

      <div>
        <label class="text-sm font-semibold">Isi berita</label>
        <textarea name="content" class="w-full border rounded-xl px-3 py-2 mt-2" rows="7">{{ $news->content }}</textarea>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <div>
          <label class="text-sm font-semibold">Tanggal publish</label>
          <input type="date" name="published_at"
                 value="{{ $news->published_at ? $news->published_at->format('Y-m-d') : '' }}"
                 class="w-full border rounded-xl px-3 py-2 mt-2">
        </div>
        <div>
          <label class="text-sm font-semibold">Urutan</label>
          <input type="number" name="sort_order" value="{{ $news->sort_order }}" min="0"
                 class="w-full border rounded-xl px-3 py-2 mt-2">
        </div>
      </div>

      <div>
        <label class="text-sm font-semibold">Gambar</label>
        <input type="file" name="image_file" class="w-full border rounded-xl px-3 py-2 mt-2">
        @if($news->image)
          <div class="mt-2 flex items-center gap-3">
            <img src="{{ Storage::url($news->image) }}" class="h-16 w-24 object-cover rounded-lg border" alt="preview">
            <label class="text-sm inline-flex items-center gap-2">
              <input type="checkbox" name="remove_image" value="1">
              Hapus gambar
            </label>
          </div>
        @endif
      </div>

      <label class="inline-flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_active" value="1" {{ $news->is_active ? 'checked' : '' }}>
        Aktif
      </label>

      <div class="flex gap-2 pt-2">
        <a href="{{ route('admin.news.index') }}" class="px-4 py-2 rounded-xl border font-semibold">Kembali</a>
        <button class="px-4 py-2 rounded-xl bg-[#008189] text-white font-semibold">Update</button>
      </div>
    </form>
  </div>
</div>
@endsection
