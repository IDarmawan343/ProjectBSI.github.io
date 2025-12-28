@php
    $hero = $hero ?? [
        'badge' => 'BANK SYARIAH INDONESIA • CABANG BANDUNG',
        'title' => 'Layanan Perbankan Aman & Terpercaya',
        'subtitle' => 'Solusi finansial berbasis prinsip syariah dengan sistem keamanan tinggi dan kepatuhan terhadap regulasi nasional.',
        'cta_text' => 'Produk & Layanan',
        'cta_link' => '#produk',
        'images' => [],
    ];

    if (empty($hero['images']) || !is_array($hero['images'])) {
        $hero['images'] = [
            asset('img/hero-1.jpg'),
            asset('img/hero-2.jpg'),
            asset('img/hero-3.jpg'),
        ];
    }
@endphp

<section id="hero" class="relative h-130 md:h-155 overflow-hidden transition-all duration-500 ease-out">

    {{-- FULL BG SLIDER --}}
    <div class="absolute inset-0 z-0">
        @foreach ($hero['images'] as $index => $image)
            <div
                class="hero-slide absolute inset-0 bg-cover bg-center transition-opacity duration-1000
                       {{ $index === 0 ? 'opacity-100' : 'opacity-0' }}"
                style="background-image:url('{{ $image }}')">
            </div>
        @endforeach

        {{-- overlay gelap tipis --}}
        <div class="absolute inset-0 bg-black/25"></div>

        {{-- gradasi hijau BSI kiri -> kanan --}}
        <div class="absolute inset-0 bg-linear-to-r from-[#008189]/90 via-[#008189]/55 to-[#008189]/10"></div>

        {{-- vignette elegan --}}
        <div class="absolute inset-0 bg-linear-to-t from-black/30 via-transparent to-black/10"></div>

        {{-- aksen kuning --}}
        <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 bg-secondary/12 rounded-full blur-3xl"></div>
    </div>

    {{-- CONTENT --}}
    <div id="heroInner"
         class="relative z-10 max-w-7xl mx-auto px-6 h-full flex items-center
                pt-12 pb-10 transition-all duration-500 ease-out">
        <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

            {{-- LEFT TEXT --}}
            <div id="heroContent" class="lg:col-span-7 text-white transition-all duration-500 ease-out">
                <div class="text-xs md:text-sm font-semibold tracking-[0.25em] uppercase text-white/85">
                    {{ $hero['badge'] }}
                </div>

                <h1 class="mt-5 text-4xl md:text-5xl lg:text-6xl font-extrabold leading-none tracking-tight">
                    {{ $hero['title'] }}
                </h1>

                <div class="mt-5 h-px w-24 bg-white/70"></div>

                <p class="mt-5 max-w-xl text-sm md:text-base text-white/85 leading-relaxed">
                    {{ $hero['subtitle'] }}
                </p>

                <div class="mt-8 flex items-center gap-4">
                    <a href="{{ $hero['cta_link'] }}"
                       class="inline-flex items-center justify-center
                              px-7 py-3.5 rounded-full
                              border border-white/80 text-white font-semibold
                              hover:bg-secondary hover:text-white hover:border-secondary
                              transition shadow-sm">
                        {{ $hero['cta_text'] }}
                    </a>

                </div>
            </div>

            {{-- RIGHT SPACE --}}
            <div class="lg:col-span-5"></div>
        </div>
    </div>

    {{-- SOCIAL RIGHT (lebih naik ke atas) --}}
    <div class="hidden lg:flex absolute top-28 right-10 z-10 flex-col gap-6" id="heroSocial">
        <a href="#" class="opacity-85 hover:opacity-100 transition drop-shadow" aria-label="Facebook">
            <svg class="h-9 w-9 fill-white" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M22 12a10 10 0 1 0-11.5 9.9v-7H8v-3h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.7-1.6 1.5V12H17l-.4 3h-2.1v7A10 10 0 0 0 22 12z"/>
            </svg>
        </a>

        <a href="#" class="opacity-85 hover:opacity-100 transition drop-shadow" aria-label="Twitter/X">
            <svg class="h-9 w-9 fill-white" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M18.9 2H22l-6.8 7.8L23 22h-6.2l-4.8-6.3L6.6 22H3.5l7.3-8.4L1 2h6.3l4.4 5.8L18.9 2zm-1.1 18h1.7L7.1 4H5.3l12.5 16z"/>
            </svg>
        </a>

        <a href="#" class="opacity-85 hover:opacity-100 transition drop-shadow" aria-label="YouTube">
            <svg class="h-9 w-9 fill-white" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M21.6 7.2a3 3 0 0 0-2.1-2.1C17.6 4.6 12 4.6 12 4.6s-5.6 0-7.5.5A3 3 0 0 0 2.4 7.2 31 31 0 0 0 2 12a31 31 0 0 0 .4 4.8 3 3 0 0 0 2.1 2.1c1.9.5 7.5.5 7.5.5s5.6 0 7.5-.5a3 3 0 0 0 2.1-2.1A31 31 0 0 0 22 12a31 31 0 0 0-.4-4.8zM10 15.5v-7l6 3.5-6 3.5z"/>
            </svg>
        </a>
    </div>

    {{-- NAVIGASI SLIDER: hanya DOTS, kanan bawah, dinaikkan (tanpa bg) --}}
    <div id="heroNav"
         class="absolute right-6 md:right-10 bottom-20 z-10 flex flex-col items-center gap-2">
        @foreach ($hero['images'] as $index => $image)
            <button type="button"
                    class="hero-dot h-2.5 w-2.5 rounded-full transition
                           {{ $index === 0 ? 'bg-secondary' : 'bg-white/55 hover:bg-white/90' }}"
                    data-index="{{ $index }}"
                    aria-label="Slide {{ $index + 1 }}">
            </button>
        @endforeach
    </div>

    {{-- SCROLL HINT: tengah & lebih naik --}}
    <div id="heroScrollHint"
         class="absolute left-1/2 -translate-x-1/2 bottom-20 z-10
                flex items-center gap-2 text-sm tracking-wide text-white/85 select-none">
        <span>Scroll ke bawah</span>
        <span class="animate-bounce">↓</span>
    </div>

    <style>
        /* transisi hide untuk UI: nav, scroll, social */
        #heroNav, #heroScrollHint, #heroSocial {
            transition: opacity .25s ease, transform .25s ease;
        }
        #heroNav.hide-ui, #heroScrollHint.hide-ui, #heroSocial.hide-ui {
            opacity: 0;
            transform: translateY(12px);
            pointer-events: none;
        }

        /* shrink saat scroll (konsisten karena default fixed height) */
        #hero.shrink { height: 380px; }
        #hero.shrink #heroInner { padding-top: 2.25rem; padding-bottom: 1.75rem; }

        /* konten memudar saat shrink */
        #heroContent.hide { opacity: 0; transform: translateY(-18px); }
    </style>

    <script>
        (function () {
            const hero = document.getElementById('hero');
            if (!hero) return;

            const slides = hero.querySelectorAll('.hero-slide');
            const dots   = hero.querySelectorAll('.hero-dot');

            let current = 0;
            let timer = null;

            function paintDots() {
                dots.forEach((d, i) => {
                    d.classList.remove('bg-secondary');
                    d.classList.add('bg-white/55');
                    if (i === current) {
                        d.classList.remove('bg-white/55');
                        d.classList.add('bg-secondary');
                    }
                });
            }

            function setSlide(i) {
                if (!slides.length) return;
                slides[current].classList.replace('opacity-100','opacity-0');
                current = (i + slides.length) % slides.length;
                slides[current].classList.replace('opacity-0','opacity-100');
                paintDots();
            }

            function next() { setSlide(current + 1); }

            function start() {
                if (slides.length <= 1) return;
                timer = setInterval(next, 5000);
            }

            function restart() {
                if (timer) clearInterval(timer);
                start();
            }

            dots.forEach(btn => {
                btn.addEventListener('click', () => {
                    setSlide(parseInt(btn.dataset.index, 10));
                    restart();
                });
            });

            start();

            // shrink + hide UI saat scroll
            const heroContent = document.getElementById('heroContent');
            const heroNav = document.getElementById('heroNav');
            const heroScrollHint = document.getElementById('heroScrollHint');
            const heroSocial = document.getElementById('heroSocial');

            function handleScroll() {
                if (window.scrollY > 80) {
                    hero.classList.add('shrink');
                    heroContent?.classList.add('hide');

                    heroNav?.classList.add('hide-ui');
                    heroScrollHint?.classList.add('hide-ui');
                    heroSocial?.classList.add('hide-ui');
                } else {
                    hero.classList.remove('shrink');
                    heroContent?.classList.remove('hide');

                    heroNav?.classList.remove('hide-ui');
                    heroScrollHint?.classList.remove('hide-ui');
                    heroSocial?.classList.remove('hide-ui');
                }
            }

            window.addEventListener('scroll', handleScroll, { passive: true });
            handleScroll();
        })();
    </script>

</section>
