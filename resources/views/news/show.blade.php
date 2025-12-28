@extends('layouts.app')

@section('title', $news->title)

@section('content')
<section class="py-24 bg-[#2EB8B4]/90">
  <div class="max-w-4xl mx-auto px-6">

    <div class="bg-white rounded-2xl shadow-xl overflow-hidden">

      <img src="{{ $news->image ? Storage::url($news->image) : asset('img/news-1.jpg') }}"
           alt="{{ $news->title }}"
           class="w-full h-72 object-cover">

      <div class="p-8 md:p-10">

        <p class="text-sm text-gray-500 mb-3">
          <a href="{{ route('home') }}" class="hover:text-primary">Beranda</a> /
          <a href="{{ route('home') }}#berita" class="hover:text-primary">Berita</a>
        </p>

        <h1 class="text-3xl md:text-4xl font-extrabold text-gray-900 leading-tight">
          {{ $news->title }}
        </h1>

        <div class="flex items-center gap-4 mt-4 text-sm text-gray-500">
          <span>📅 {{ $news->published_at ? $news->published_at->format('d F Y') : '-' }}</span>
          <span>•</span>
          <span class="text-primary font-semibold">{{ $news->category ?? 'Informasi' }}</span>
        </div>

        <div class="w-24 h-1 bg-secondary rounded-full my-6"></div>

        <div class="prose max-w-none text-gray-700 leading-relaxed">
          {!! nl2br(e($news->content ?: $news->excerpt)) !!}
        </div>

        <div class="mt-10">
          <a href="{{ route('home') }}#berita"
             class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary text-white font-semibold hover:bg-[#01918D] transition">
            ← Kembali ke Berita
          </a>
        </div>

      </div>
    </div>
  </div>
</section>
@endsection
