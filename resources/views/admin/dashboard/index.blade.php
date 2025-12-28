@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard')
@section('header_subtitle', 'Pusat pengelolaan konten website.')

@section('content')
<div class="max-w-6xl">

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 text-green-800 border border-green-200 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">

        {{-- SETTINGS --}}
        <a href="{{ route('admin.settings') }}"
           class="group bg-white border rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-semibold text-lg text-gray-900 group-hover:text-[#008189] transition">
                        Settings
                    </h2>
                    <p class="text-sm text-gray-500 mt-2">
                        Informasi umum, Hero Text (badge/judul/CTA), dan Keunggulan.
                    </p>
                </div>
                <span class="text-gray-400 group-hover:text-[#008189] transition text-xl leading-none">→</span>
            </div>
        </a>

        {{-- HERO IMAGES --}}
        <a href="{{ route('admin.hero.images') }}"
           class="group bg-white border rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-semibold text-lg text-gray-900 group-hover:text-[#008189] transition">
                        Hero Images
                    </h2>
                    <p class="text-sm text-gray-500 mt-2">
                        Tambah, edit, hapus, dan atur urutan gambar slider hero.
                    </p>
                </div>
                <span class="text-gray-400 group-hover:text-[#008189] transition text-xl leading-none">→</span>
            </div>
        </a>

        {{-- PRODUK & LAYANAN (CRUD) --}}
        <a href="{{ route('admin.products.index', ['scope' => 'individual']) }}"
           class="group bg-white border rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-semibold text-lg text-gray-900 group-hover:text-[#008189] transition">
                        Produk & Layanan
                    </h2>
                    <p class="text-sm text-gray-500 mt-2">
                        CRUD kategori & item layanan (Individu / Bisnis) untuk section Produk di website.
                    </p>

                    <div class="mt-3 flex flex-wrap gap-2">
                        <span class="text-[11px] px-2 py-1 rounded-full bg-primary/10 text-primary font-semibold">
                            Individu
                        </span>
                        <span class="text-[11px] px-2 py-1 rounded-full bg-secondary/20 text-gray-800 font-semibold">
                            Bisnis
                        </span>
                    </div>
                </div>
                <span class="text-gray-400 group-hover:text-[#008189] transition text-xl leading-none">→</span>
            </div>
        </a>

        <a href="{{ route('admin.news.index') }}"
            class="group bg-white border rounded-2xl p-6 shadow-sm hover:shadow-lg transition">
            <div class="flex items-start justify-between gap-4">
                <div>
                <h2 class="font-semibold text-lg text-gray-900 group-hover:text-[#008189] transition">
                    Berita
                </h2>
                <p class="text-sm text-gray-500 mt-2">
                    CRUD Berita & Pengumuman (judul, gambar, isi, kategori).
                </p>
                </div>
                <span class="text-gray-400 group-hover:text-[#008189] transition text-xl leading-none">→</span>
            </div>
            </a>

    </div>
</div>
@endsection
