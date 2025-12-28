@php
  use Illuminate\Support\Facades\Storage;

  $schedule = $schedule ?? [
    ['day' => 'Senin',  'time' => '08.00 – 15.00 WIB'],
    ['day' => 'Selasa', 'time' => '08.00 – 15.00 WIB'],
    ['day' => 'Rabu',   'time' => '08.00 – 15.00 WIB'],
    ['day' => 'Kamis',  'time' => '08.00 – 15.00 WIB'],
    ['day' => "Jum'at", 'time' => '08.00 – 15.00 WIB'],
    ['day' => 'Sabtu',  'time' => '08.00 – 12.00 WIB'],
  ];

  // ✅ NEWS dari HomeController (collection Eloquent). Kalau kosong, pakai fallback agar layout tidak blank.
  $newsItems = $news ?? collect();

  if (blank($newsItems) || (is_countable($newsItems) && count($newsItems) === 0)) {
    $newsItems = collect([
      (object)['title'=>'Jam Operasional Baru','excerpt'=>'Penyesuaian jam layanan kantor cabang untuk meningkatkan kenyamanan nasabah.','image'=>null,'slug'=>null,'_fallback_img'=>asset('img/news-1.jpg')],
      (object)['title'=>'Promo Pembiayaan UMKM','excerpt'=>'Program pembiayaan syariah untuk mendukung pelaku UMKM.','image'=>null,'slug'=>null,'_fallback_img'=>asset('img/news-2.jpg')],
      (object)['title'=>'Program CSR','excerpt'=>'Kegiatan sosial untuk masyarakat sekitar sebagai bentuk kepedulian.','image'=>null,'slug'=>null,'_fallback_img'=>asset('img/news-3.jpg')],
      (object)['title'=>'Layanan Digital Banking','excerpt'=>'Transaksi makin mudah melalui layanan digital yang aman dan cepat.','image'=>null,'slug'=>null,'_fallback_img'=>asset('img/news-4.jpg')],
      (object)['title'=>'Edukasi Keuangan Syariah','excerpt'=>'Literasi keuangan syariah untuk perencanaan yang lebih baik.','image'=>null,'slug'=>null,'_fallback_img'=>asset('img/news-5.jpg')],
      (object)['title'=>'Informasi Nasabah','excerpt'=>'Update layanan dan kebijakan terbaru untuk nasabah.','image'=>null,'slug'=>null,'_fallback_img'=>asset('img/news-6.jpg')],
    ]);
  }
@endphp

<section id="berita" class="relative py-18 text-white overflow-hidden">

  <div class="absolute inset-0"
       style="
         background-image: url('{{ asset('images/bg-batik.jpg') }}');
         background-repeat: repeat;
         background-size: 520px 520px; /* ubah kalau mau lebih rapat/besar */
         background-position: center;
       "></div>

  {{-- OVERLAY KUNING BSI --}}
  <div class="absolute inset-0 bg-[#2EB8B4]/90"></div>

  {{-- vignette tipis biar kontras enak --}}
  <div class="absolute inset-0 bg-linear-to-b from-black/10 via-black/5 to-black/15"></div>

  {{-- dekor gradasi (tetap) --}}
  <div class="pointer-events-none absolute -top-44 -right-44 w-[130] h-[130] rounded-full blur-3xl bg-linear-to-br from-primary/18 via-primary/8 to-transparent"></div>
  <div class="pointer-events-none absolute -bottom-48 -left-48 w-[155] h-[155] rounded-full blur-3xl bg-linear-to-tr from-white/14 via-white/8 to-transparent"></div>

  <div class="relative z-10 max-w-7xl mx-auto px-6">

    {{-- header --}}
    <div class="text-center max-w-3xl mx-auto">
      <p class="text-xs md:text-sm font-semibold tracking-[0.25em] uppercase text-white/90">Informasi</p>
      <h2 class="mt-3 text-4xl md:text-5xl font-extrabold tracking-tight text-white drop-shadow-sm">Berita & Pengumuman</h2>
      <p class="mt-4 text-sm md:text-base text-white/90 leading-relaxed">Jadwal operasional dan update terbaru dari kantor cabang.</p>
    </div>

    {{-- JADWAL --}}
    <div class="mt-9 rounded-2xl p-6 md:p-7 bg-white/15 backdrop-blur border border-white/15">
      <div class="flex items-start justify-between gap-4 mb-5">
        <div>
          <h3 class="text-lg font-extrabold text-white">Jam Operasional</h3>
          <p class="text-sm text-white/90 mt-1">Senin – Sabtu</p>
        </div>

        <div class="h-11 w-11 rounded-2xl bg-primary text-white flex items-center justify-center shadow-sm">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
            <path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1zm12 8H5v9a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-9z"/>
          </svg>
        </div>
      </div>

      <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
        @foreach($schedule as $row)
          <div class="rounded-xl px-4 py-3 bg-white/70 backdrop-blur flex items-center justify-between text-gray-900">
            <div class="font-semibold">{{ $row['day'] }}</div>
            <div class="text-sm">{{ $row['time'] }}</div>
          </div>
        @endforeach
      </div>

      <div class="mt-4 text-xs text-white/90 bg-black/10 rounded-xl px-4 py-3">
        * Jadwal dapat berubah pada hari libur nasional.
      </div>
    </div>

    {{-- BERITA --}}
    <div class="mt-9 rounded-2xl p-6 md:p-7 bg-white/15 backdrop-blur border border-white/15">
      <div class="flex items-end justify-between gap-4 mb-4">
        <div>
          <h3 class="text-lg font-extrabold text-white">Update Terbaru</h3>
        </div>

        {{-- DOT NAV --}}
        <div id="newsDots" class="hidden sm:flex items-center gap-2"></div>
      </div>

      <div class="news-wrap">
        <div class="news-viewport overflow-hidden rounded-2xl">
          <div id="newsTrack" class="news-track flex gap-4 items-stretch">

            @foreach($newsItems as $n)
              @php
                $imgUrl = (!empty($n->image))
                  ? Storage::url($n->image)
                  : ($n->_fallback_img ?? asset('img/news-1.jpg'));

                $href = (!empty($n->slug))
                  ? route('news.show', $n->slug)
                  : route('detail'); // fallback kalau belum pakai slug
              @endphp

              <article class="news-card flex flex-col overflow-hidden rounded-2xl bg-white">
                <div class="news-img bg-gray-100 overflow-hidden">
                  <img src="{{ $imgUrl }}" alt="{{ $n->title }}" class="h-full w-full object-cover">
                </div>

                <div class="news-body flex-1 p-5 flex flex-col">
                  <h4 class="font-extrabold text-gray-900 leading-snug line-clamp-2">
                    {{ $n->title }}
                  </h4>

                  <p class="mt-2 text-sm text-gray-700 leading-relaxed line-clamp-3">
                    {{ $n->excerpt ?? '' }}
                  </p>

                  <div class="mt-auto pt-3">
                    <a href="{{ $href }}"
                       class="inline-flex items-center text-xs font-semibold text-primary hover:text-secondary transition">
                      Baca selengkapnya →
                    </a>
                  </div>
                </div>
              </article>
            @endforeach

          </div>
        </div>

        {{-- DOT NAV (mobile) --}}
        <div class="sm:hidden mt-4 flex justify-center">
          <div id="newsDotsMobile" class="flex items-center gap-2"></div>
        </div>
      </div>
    </div>

  </div>

  <style>
    #berita .news-track{
      will-change: transform;
      transition: transform .55s cubic-bezier(.4,0,.2,1);
    }

    /* ukuran kartu konsisten */
    #berita .news-card{
      flex: 0 0 calc((100% - (3 * 16px)) / 4); /* 4 kartu desktop */
      height: 300px;
    }
    #berita .news-img{ height: 130px; }

    @media (max-width: 1024px){
      #berita .news-card{ flex-basis: calc((100% - 16px) / 2); height: 300px; }
    }
    @media (max-width: 640px){
      #berita .news-card{ flex-basis: 92%; height: 300px; }
    }

    /* dots */
    #berita .news-dot{
      height: 8px; width: 8px; border-radius: 999px;
      background: rgba(255,255,255,.45);
      transition: transform .2s ease, background .2s ease, width .2s ease;
    }
    #berita .news-dot.is-active{
      background: rgba(255,255,255,.95);
      width: 22px;
    }

    @media (prefers-reduced-motion: reduce){
      #berita .news-track{ transition: none !important; }
    }
  </style>

  <script>
    (function () {
      const root = document.getElementById('berita');
      if (!root) return;

      const track = root.querySelector('#newsTrack');
      if (!track) return;

      const dotsWrap = root.querySelector('#newsDots');
      const dotsWrapMobile = root.querySelector('#newsDotsMobile');

      let originalCards = Array.from(track.children);
      if (originalCards.length < 2) return;

      function perView() {
        const w = window.innerWidth;
        if (w <= 640) return 1;
        if (w <= 1024) return 2;
        return 4;
      }

      let index = 0;
      let timer = null;

      function cleanupClones() {
        track.querySelectorAll('[data-clone="1"]').forEach(el => el.remove());
      }

      function setupClones() {
        cleanupClones();
        originalCards = Array.from(track.children).filter(el => el.dataset.clone !== "1");

        const pv = perView();
        const cloneCount = Math.min(pv, originalCards.length);

        for (let i = 0; i < cloneCount; i++) {
          const clone = originalCards[i].cloneNode(true);
          clone.dataset.clone = "1";
          track.appendChild(clone);
        }
      }

      function stepSize() {
        const first = track.children[0];
        if (!first) return 0;
        const gap = 16;
        return first.getBoundingClientRect().width + gap;
      }

      function applyTransform(animate = true) {
        const prefersReduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        track.style.transition = (animate && !prefersReduce)
          ? 'transform .55s cubic-bezier(.4,0,.2,1)'
          : 'none';
        track.style.transform = `translateX(${-index * stepSize()}px)`;
      }

      function paintDots() {
        const n = originalCards.length;
        const active = (index % n + n) % n;
        root.querySelectorAll('.news-dot').forEach((d, i) => {
          d.classList.toggle('is-active', i === active);
        });
      }

      function buildDots() {
        if (dotsWrap) dotsWrap.innerHTML = '';
        if (dotsWrapMobile) dotsWrapMobile.innerHTML = '';

        const n = originalCards.length;
        const createDot = (i) => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'news-dot';
          btn.setAttribute('aria-label', 'Berita ' + (i + 1));
          btn.addEventListener('click', () => {
            index = i;
            applyTransform(true);
            paintDots();
            restart();
          });
          return btn;
        };

        for (let i = 0; i < n; i++) {
          dotsWrap?.appendChild(createDot(i));
          dotsWrapMobile?.appendChild(createDot(i));
        }

        paintDots();
      }

      function next() { index += 1; applyTransform(true); paintDots(); }

      function start() {
        stop();
        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
        timer = setInterval(next, 4000);
      }

      function stop() { if (timer) clearInterval(timer); timer = null; }
      function restart() { stop(); start(); }

      track.addEventListener('transitionend', () => {
        const countOriginal = originalCards.length;
        if (index >= countOriginal) {
          index = 0;
          applyTransform(false);
          void track.offsetHeight;
          track.style.transition = 'transform .55s cubic-bezier(.4,0,.2,1)';
          paintDots();
        }
      });

      setupClones();
      index = 0;
      applyTransform(false);
      buildDots();
      start();

      const wrap = root.querySelector('.news-wrap');
      wrap?.addEventListener('mouseenter', stop);
      wrap?.addEventListener('mouseleave', start);

      window.addEventListener('resize', () => {
        setupClones();
        index = 0;
        applyTransform(false);
        buildDots();
        start();
      }, { passive: true });
    })();
  </script>
</section>
