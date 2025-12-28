@extends('admin.layouts.app')

@section('title','Berita')
@section('header_title','Berita')
@section('header_subtitle','CRUD Berita & Pengumuman.')

@section('content')
<div class="max-w-6xl">
  @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 text-green-800 border border-green-200 rounded-xl">
      {{ session('success') }}
    </div>
  @endif

  <div class="flex items-center justify-between mb-4">
    <h1 class="text-xl font-bold">Daftar Berita</h1>
    <a href="{{ route('admin.news.create') }}" class="px-4 py-2 rounded-xl bg-[#008189] text-white font-semibold">
      + Tambah
    </a>
  </div>

  <div class="bg-white border rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
      <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
          <tr class="text-left">
            <th class="p-3">Judul</th>
            <th class="p-3 w-40">Kategori</th>
            <th class="p-3 w-40">Tanggal</th>
            <th class="p-3 w-24">Aktif</th>
            <th class="p-3 w-40">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($news as $n)
            <tr class="border-b">
              <td class="p-3">
                <div class="font-semibold text-gray-900">{{ $n->title }}</div>
                <div class="text-xs text-gray-500">{{ $n->slug }}</div>
              </td>
              <td class="p-3 text-gray-700">{{ $n->category ?? '-' }}</td>
              <td class="p-3 text-gray-700">
                {{ $n->published_at ? $n->published_at->format('d M Y') : '-' }}
              </td>
              <td class="p-3">
                <span class="px-2 py-1 rounded-lg text-xs font-semibold {{ $n->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                  {{ $n->is_active ? 'Ya' : 'Tidak' }}
                </span>
              </td>
              <td class="p-3 flex gap-2">
                <a class="px-3 py-2 rounded-xl border font-semibold" href="{{ route('admin.news.edit',$n) }}">Edit</a>

                <form action="{{ route('admin.news.destroy',$n) }}" method="POST" onsubmit="return confirm('Hapus berita ini?')">
                  @csrf @method('DELETE')
                  <button class="px-3 py-2 rounded-xl bg-red-600 text-white font-semibold">Hapus</button>
                </form>

                <a class="px-3 py-2 rounded-xl bg-gray-900 text-white font-semibold"
                   href="{{ route('news.show',$n->slug) }}" target="_blank">Lihat</a>
              </td>
            </tr>
          @empty
            <tr><td class="p-4 text-gray-600" colspan="5">Belum ada berita.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="p-4">
      {{ $news->links() }}
    </div>
  </div>
</div>
@endsection
