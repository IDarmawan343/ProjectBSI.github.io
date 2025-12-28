@php
    $profile = $profile ?? [
        'title' => 'Profil Cabang',
        'badge' => 'Tentang Cabang',
        'image' => asset('images/profil-cabang.jpg'),
        'desc_short' => "Bank XYZ Cabang Bandung berdiri sejak tahun 2010 dan berkomitmen memberikan layanan perbankan terbaik dengan mengedepankan keamanan, kenyamanan, dan profesionalisme.",
        'desc_full'  => "Bank XYZ Cabang Bandung terus berkembang dengan mengedepankan transformasi digital, peningkatan kualitas sumber daya manusia, serta inovasi produk keuangan yang sesuai dengan kebutuhan masyarakat modern. Komitmen ini menjadikan Bank XYZ Cabang Bandung sebagai mitra keuangan terpercaya.",
    ];

    $title = $profile['title'] ?? 'Profil Cabang';
    $badge = $profile['badge'] ?? 'Tentang Cabang';
    $image = $profile['image'] ?? asset('images/profil-cabang.jpg');
    $descShort = $profile['desc_short'] ?? '';
    $descFull  = $profile['desc_full'] ?? '';
@endphp

<section id="profil" class="py-24 bg-[#F9FAFB]">
    <div class="max-w-6xl mx-auto px-6">

        <!-- JUDUL -->
        <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-12 text-center">
            {{ $title }}
        </h2>

        <!-- CARD -->
        <div class="bg-white rounded-2xl shadow-lg p-8 md:p-10">
            <div class="grid md:grid-cols-2 gap-10 items-center">

                <!-- GAMBAR -->
                <div class="relative">
                    <div class="absolute -top-4 -left-4 w-full h-full border-2 border-secondary rounded-2xl"></div>
                    <img src="{{ $image }}"
                         alt="{{ $title }}"
                         class="relative w-full h-80 object-cover rounded-2xl shadow-md">
                </div>

                <!-- KONTEN -->
                <div>
                    <!-- Badge -->
                    <span class="inline-block mb-4 px-4 py-1 text-sm font-semibold bg-primary/10 text-primary rounded-full">
                        {{ $badge }}
                    </span>

                    <!-- Deskripsi singkat -->
                    @if(trim($descShort) !== '')
                        <p id="desc-short" class="text-gray-700 leading-relaxed">
                            {!! nl2br(e($descShort)) !!}
                        </p>
                    @endif

                    <!-- Deskripsi lengkap -->
                    @if(trim($descFull) !== '')
                        <p id="desc-full"
                           class="text-gray-700 leading-relaxed mt-4 hidden transition-all duration-300">
                            {!! nl2br(e($descFull)) !!}
                        </p>

                        <!-- BUTTON -->
                        <button id="toggleBtn"
                                type="button"
                                onclick="toggleDesc()"
                                class="mt-6 inline-flex items-center gap-2 font-semibold text-primary hover:text-secondary transition">
                            <span>Lihat lebih banyak</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform"
                                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                    @endif
                </div>

            </div>
        </div>
    </div>
</section>

<script>
    function toggleDesc() {
        const fullDesc = document.getElementById('desc-full');
        const btnText  = document.querySelector('#toggleBtn span');
        const icon     = document.querySelector('#toggleBtn svg');

        if (!fullDesc) return;

        if (fullDesc.classList.contains('hidden')) {
            fullDesc.classList.remove('hidden');
            btnText.textContent = 'Lihat lebih sedikit';
            icon.classList.add('rotate-180');
        } else {
            fullDesc.classList.add('hidden');
            btnText.textContent = 'Lihat lebih banyak';
            icon.classList.remove('rotate-180');
        }
    }
</script>
