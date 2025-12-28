@php
    $advantages = $advantages ?? [
        'title' => 'Keunggulan Kami',
        'message' => "Assalamu'alaikum Warahmatullahi Wabarakatuh\nJadikan pengalaman Kamu lebih baik hari ini",
        'items' => [
            'Terdaftar & Diawasi OJK',
            'Dijamin LPS',
            'Layanan Profesional',
            'Sistem Keamanan Tinggi',
        ],
    ];

    $items = is_array($advantages['items'] ?? null) ? $advantages['items'] : [];
@endphp

<section id="keunggulan" class="relative py-20 text-white overflow-hidden">

    {{-- BG BATIK --}}
    <div class="absolute inset-0"
         style="
            background-image: url('{{ asset('images/bg-batik.jpg') }}');
            background-repeat: repeat;
            background-size: 520px 520px;
            background-position: center;
         "></div>

    {{-- OVERLAY KUNING BSI --}}
    <div class="absolute inset-0 bg-secondary/90"></div>

    {{-- VIGNETTE tipis biar teks makin jelas --}}
    <div class="absolute inset-0 bg-linear-to-b from-black/10 via-black/5 to-black/15"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-6">

        {{-- HEADER --}}
        <div class="text-center max-w-3xl mx-auto">
            <h2 class="adv-anim adv-hidden text-3xl md:text-4xl font-extrabold tracking-tight text-grey/90 drop-shadow-sm">
                {{ $advantages['title'] }}
            </h2>

            <p class="adv-anim adv-hidden mt-5 text-white/95 text-base md:text-lg leading-relaxed"
               style="--stagger: 1;">
                {!! nl2br(e($advantages['message'])) !!}
            </p>
        </div>

        {{-- GRID --}}
        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($items as $i => $text)
                <div class="adv-anim adv-hidden rounded-2xl bg-white/95 border border-black/10
                            hover:-translate-y-1 transition duration-200"
                     style="--stagger: {{ $i + 2 }};">
                    <div class="p-6">
                        <div class="text-base font-extrabold leading-snug text-[#008189]">
                            {{ $text }}
                        </div>
                        <div class="mt-2 text-xs text-gray-600 leading-relaxed">
                            Keunggulan layanan untuk kenyamanan dan keamanan Anda.
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </div>

    {{-- ANIMATION --}}
    <style>
        .adv-hidden{
            opacity: 0;
            transform: translateY(18px);
            filter: blur(6px);
        }
        .adv-show{
            opacity: 1 !important;
            transform: translateY(0) !important;
            filter: blur(0) !important;
        }
        .adv-anim{
            transition: opacity .75s ease, transform .75s ease, filter .75s ease;
            transition-delay: calc(var(--stagger, 0) * 90ms);
            will-change: opacity, transform, filter;
        }
        @media (prefers-reduced-motion: reduce){
            .adv-hidden{ opacity: 1 !important; transform: none !important; filter: none !important; }
            .adv-anim{ transition: none !important; }
        }
    </style>

    <script>
        (function () {
            const section = document.getElementById('keunggulan');
            if (!section) return;

            const animated = section.querySelectorAll('.adv-anim');

            if (!('IntersectionObserver' in window)) {
                animated.forEach(el => el.classList.add('adv-show'));
                return;
            }

            const io = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (!entry.isIntersecting) return;
                    animated.forEach(el => el.classList.add('adv-show'));
                    io.disconnect();
                });
            }, { threshold: 0.18 });

            io.observe(section);
        })();
    </script>

</section>
