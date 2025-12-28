@extends('admin.layouts.app')

@section('title', 'Produk & Layanan')
@section('header_title', 'Produk & Layanan')
@section('header_subtitle', 'Kelola kategori dan item layanan untuk halaman Produk.')

@section('content')
<div class="max-w-7xl">

  @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 text-green-800 border border-green-200 rounded-xl">
      {{ session('success') }}
    </div>
  @endif

  <div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold text-gray-900">CRUD Produk & Layanan</h1>

    <a href="{{ route('admin.products.create', ['scope' => $scope]) }}"
       class="px-4 py-2 rounded-xl bg-[#008189] text-white font-semibold hover:opacity-95 transition">
      + Tambah Kategori
    </a>
  </div>

  {{-- Tabs scope --}}
  <div class="inline-flex rounded-2xl border bg-white p-1 mb-4">
    <a class="px-4 py-2 rounded-xl text-sm font-semibold transition
              {{ $scope==='individual' ? 'bg-[#008189] text-white' : 'text-gray-700 hover:bg-gray-100' }}"
       href="{{ route('admin.products.index', ['scope'=>'individual']) }}">
      Individu
    </a>

    <a class="px-4 py-2 rounded-xl text-sm font-semibold transition
              {{ $scope==='business' ? 'bg-[#FFBB00] text-gray-900' : 'text-gray-700 hover:bg-gray-100' }}"
       href="{{ route('admin.products.index', ['scope'=>'business']) }}">
      Bisnis
    </a>
  </div>

  <div class="grid lg:grid-cols-12 gap-4">

    {{-- LEFT: Categories --}}
    <div class="lg:col-span-4">
      <div class="bg-white border rounded-2xl p-4">
        <div class="font-semibold mb-3">Daftar Kategori</div>

        <div class="space-y-2">
          @forelse($categories as $cat)
            <div class="p-3 rounded-xl border
                        {{ optional($activeCategory)->id===$cat->id ? 'border-[#008189] bg-[#008189]/5' : 'border-gray-200' }}">
              <a href="{{ route('admin.products.index', ['scope'=>$scope,'category'=>$cat->id]) }}"
                 class="block">
                <div class="font-semibold text-gray-900">{{ $cat->title }}</div>
                <div class="text-sm text-gray-600 line-clamp-2 mt-1">{{ $cat->desc }}</div>
              </a>

              <div class="mt-3 flex items-center gap-3">
                <a class="text-sm font-semibold text-[#008189] hover:underline"
                   href="{{ route('admin.products.edit', $cat) }}">
                  Edit
                </a>

                <form action="{{ route('admin.products.destroy', $cat) }}" method="POST"
                      onsubmit="return confirm('Hapus kategori ini beserta itemnya?')">
                  @csrf @method('DELETE')
                  <button class="text-sm font-semibold text-red-600 hover:underline" type="submit">
                    Hapus
                  </button>
                </form>
              </div>
            </div>
          @empty
            <div class="text-sm text-gray-600">Belum ada kategori.</div>
          @endforelse
        </div>
      </div>
    </div>

    {{-- RIGHT: Items --}}
    <div class="lg:col-span-8">
      <div class="bg-white border rounded-2xl p-4">

        @if(!$activeCategory)
          <div class="text-gray-600">
            Pilih kategori di kiri, atau tambah kategori baru.
          </div>
        @else
          <div class="mb-4">
            <div class="text-xl font-bold text-gray-900">{{ $activeCategory->title }}</div>
            <div class="text-sm text-gray-600 mt-1">{{ $activeCategory->desc }}</div>
          </div>

          {{-- Add item --}}
          <form class="flex flex-col md:flex-row md:items-center gap-2 mb-4"
                action="{{ route('admin.products.items.store', $activeCategory) }}"
                method="POST">
            @csrf

            <input name="name"
                   class="flex-1 border rounded-xl px-3 py-2"
                   placeholder="Nama item layanan..."
                   required>

            <input name="sort_order"
                   type="number"
                   class="w-full md:w-28 border rounded-xl px-3 py-2"
                   placeholder="Urut"
                   min="0">

            <label class="flex items-center gap-2 text-sm text-gray-700 px-2">
              <input type="checkbox" name="is_active" value="1" checked>
              Aktif
            </label>

            <button class="px-4 py-2 rounded-xl bg-[#008189] text-white font-semibold hover:opacity-95 transition">
              Tambah
            </button>
          </form>

          {{-- Items table --}}
          <div class="overflow-x-auto">
            <table class="w-full text-sm">
              <thead>
                <tr class="text-left border-b text-gray-700">
                  <th class="py-2">Item</th>
                  <th class="py-2 w-24">Urut</th>
                  <th class="py-2 w-24">Aktif</th>
                  <th class="py-2 w-48">Aksi</th>
                </tr>
              </thead>

              <tbody>
                @forelse($activeCategory->items as $it)
                  @php $formId = 'upd-item-'.$it->id; @endphp

                  <tr class="border-b">
                    <td class="py-2">
                      <input form="{{ $formId }}"
                             name="name"
                             value="{{ $it->name }}"
                             class="border rounded-lg px-2 py-1 w-full">
                    </td>

                    <td class="py-2">
                      <input form="{{ $formId }}"
                             name="sort_order"
                             type="number"
                             value="{{ $it->sort_order }}"
                             class="border rounded-lg px-2 py-1 w-20"
                             min="0">
                    </td>

                    <td class="py-2">
                      <input form="{{ $formId }}"
                             type="checkbox"
                             name="is_active"
                             value="1"
                             {{ $it->is_active ? 'checked' : '' }}>
                    </td>

                    <td class="py-2">
                      <div class="flex items-center gap-2">
                        {{-- UPDATE --}}
                        <form id="{{ $formId }}"
                              action="{{ route('admin.products.items.update', $it) }}"
                              method="POST">
                          @csrf @method('PUT')
                          <button class="px-3 py-1.5 rounded-lg bg-gray-900 text-white font-semibold hover:opacity-90 transition"
                                  type="submit">
                            Save
                          </button>
                        </form>

                        {{-- DELETE --}}
                        <form action="{{ route('admin.products.items.destroy', $it) }}"
                              method="POST"
                              onsubmit="return confirm('Hapus item ini?')">
                          @csrf @method('DELETE')
                          <button class="px-3 py-1.5 rounded-lg bg-red-600 text-white font-semibold hover:opacity-90 transition"
                                  type="submit">
                            Delete
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td class="py-3 text-gray-600" colspan="4">
                      Belum ada item.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        @endif

      </div>
    </div>

  </div>
</div>
@endsection
