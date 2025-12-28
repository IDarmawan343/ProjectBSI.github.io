@php
    use Illuminate\Support\Facades\Storage;
@endphp

@extends('admin.layouts.app')

@section('title', 'Hero Images')
@section('header_title', 'Hero Images')
@section('header_subtitle', 'Kelola gambar slider hero: tambah, edit, hapus, dan urutkan.')

@section('content')
<div class="max-w-6xl">
    <div class="mb-6 flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Gambar Hero</h1>
            <p class="text-sm text-gray-500 mt-1">Tambah, edit, hapus, dan atur urutan slider.</p>
        </div>

        {{-- ✅ karena /admin/hero sudah dihapus, kembali ke settings --}}
        <a href="{{ route('admin.settings') }}"
           class="inline-flex items-center px-4 py-2 rounded-xl border bg-white shadow-sm
                  text-sm font-semibold text-gray-800 hover:bg-gray-50 transition">
            ← Kembali ke Settings
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 text-green-800 border border-green-200 rounded-xl">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-50 text-red-800 border border-red-200 rounded-xl">
            <div class="font-semibold mb-2">Periksa kembali input:</div>
            <ul class="list-disc ml-5 space-y-1 text-sm">
                @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM ADD --}}
    <form action="{{ route('admin.hero.images.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white border rounded-2xl shadow p-6 space-y-4">
        @csrf

        <div>
            <label class="font-semibold text-gray-700">Upload Gambar (Multiple)</label>
            <input type="file" name="images[]" multiple
                   class="w-full mt-2 border rounded-xl px-4 py-3 bg-white">
            <div class="mt-2 text-xs text-gray-500">
                Rekomendasi: landscape, JPG/WEBP, max 2MB per file.
            </div>
        </div>

        <button class="px-6 py-3 bg-[#008189] text-white rounded-xl font-semibold hover:opacity-95 transition">
            Tambah Gambar
        </button>
    </form>

    {{-- LIST + DRAG ORDER --}}
    <div class="mt-8 bg-white border rounded-2xl shadow p-6">
        <div class="flex items-start sm:items-center justify-between mb-4 gap-3">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Daftar Gambar</h2>
                <p class="text-xs text-gray-500 mt-1">
                    Drag & drop untuk mengubah urutan. Label & replace gambar ada di menu Edit.
                </p>
            </div>

            <div id="saveStatus" class="text-xs text-gray-500 whitespace-nowrap"></div>
        </div>

        @if($images->isEmpty())
            <div class="p-8 text-center text-sm text-gray-500 border rounded-xl bg-gray-50">
                Belum ada gambar. Upload gambar untuk memulai slider hero.
            </div>
        @else
            <div id="heroGrid" class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach($images as $img)
                    <div class="hero-item relative rounded-xl overflow-hidden border bg-gray-50"
                         draggable="true"
                         data-id="{{ $img->id }}">

                        <img src="{{ Storage::url($img->path) }}"
                             class="h-32 w-full object-cover"
                             alt="Hero">

                        <div class="p-3">
                            <div class="text-xs text-gray-500">Order: {{ $img->sort_order }}</div>
                            <div class="text-sm font-semibold text-gray-800 truncate">
                                {{ $img->label ?? '—' }}
                            </div>

                            {{-- EDIT --}}
                            <details class="mt-2">
                                <summary class="cursor-pointer text-xs text-[#008189] font-semibold">
                                    Edit (label / ganti gambar)
                                </summary>

                                <form class="mt-3 space-y-2"
                                      action="{{ route('admin.hero.images.update', $img->id) }}"
                                      method="POST"
                                      enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <input type="text" name="label"
                                           value="{{ $img->label }}"
                                           class="w-full border rounded-lg px-3 py-2 text-sm"
                                           placeholder="Label (opsional)">

                                    <input type="file" name="image"
                                           class="w-full border rounded-lg px-3 py-2 text-sm">

                                    <button class="w-full px-3 py-2 bg-gray-900 text-white rounded-lg text-sm">
                                        Simpan
                                    </button>
                                </form>
                            </details>

                            {{-- DELETE --}}
                            <form action="{{ route('admin.hero.images.destroy', $img->id) }}"
                                  method="POST"
                                  class="mt-2"
                                  onsubmit="return confirm('Hapus gambar ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="w-full px-3 py-2 bg-red-600 text-white rounded-lg text-sm">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<script>
(function () {
    const grid = document.getElementById('heroGrid');
    const status = document.getElementById('saveStatus');
    if (!grid) return;

    let dragEl = null;

    function getOrderPayload() {
        const items = [...grid.querySelectorAll('.hero-item')];
        return items.map((el, idx) => ({ id: parseInt(el.dataset.id, 10), order: idx }));
    }

    async function saveOrder() {
        status.textContent = 'Menyimpan urutan...';

        try {
            const res = await fetch("{{ route('admin.hero.images.reorder') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                },
                body: JSON.stringify({ orders: getOrderPayload() })
            });

            if (!res.ok) throw new Error('Save failed');
            status.textContent = 'Urutan tersimpan ✓';
            setTimeout(() => status.textContent = '', 1500);
        } catch (e) {
            status.textContent = 'Gagal menyimpan urutan';
        }
    }

    grid.addEventListener('dragstart', (e) => {
        const item = e.target.closest('.hero-item');
        if (!item) return;
        dragEl = item;
        item.classList.add('opacity-60');
    });

    grid.addEventListener('dragend', async () => {
        if (dragEl) dragEl.classList.remove('opacity-60');
        dragEl = null;
        await saveOrder();
    });

    // GRID multi kolom: lebih stabil pakai X (horizontal)
    grid.addEventListener('dragover', (e) => {
        e.preventDefault();
        const over = e.target.closest('.hero-item');
        if (!over || !dragEl || over === dragEl) return;

        const rect = over.getBoundingClientRect();
        const next = (e.clientX - rect.left) > (rect.width / 2);
        grid.insertBefore(dragEl, next ? over.nextSibling : over);
    });
})();
</script>
@endsection
