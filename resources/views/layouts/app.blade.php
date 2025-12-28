<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bank Syariah Indonesia – Cabang Bandung</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        * { font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; }

        /* ❌ HAPUS smooth dari sini (karena kita pakai JS biar center)
           html { scroll-behavior: smooth; }
        */

        /* ✅ FIX: biar anchor default pun gak ketutup navbar */
        html { scroll-padding-top: 90px; } /* 80px navbar + sedikit spacing */

        /* ✅ setiap section yang dituju anchor */
        #hero, #produk, #keunggulan, #berita, #lokasi {
            scroll-margin-top: 90px;
        }

        /* ================= FADE IN ================= */
        .fade-section {
            opacity: 0;
            transform: translateY(50px);
            transition: opacity .9s cubic-bezier(.4,0,.2,1),
                        transform .9s cubic-bezier(.4,0,.2,1);
        }
        .fade-section.show {
            opacity: 1;
            transform: translateY(0);
        }

        /* ================= NAVBAR ================= */
        .navbar-fixed {
            background: #ffffff;
            box-shadow: 0 6px 25px rgba(0,0,0,0.06);
        }
        .navbar-logo {
            height: 44px;
            width: auto;
        }

        /* MENU TEXT HIJAU BSI */
        .navbar-link {
            color: #01A09B;
            font-weight: 500;
            position: relative;
            padding-bottom: 4px;
            transition: color .25s ease;
        }
        .navbar-link:hover {
            color: #01807C;
        }

        /* GARIS BAWAH KUNING BSI */
        .navbar-link::after {
            content: '';
            position: absolute;
            bottom: -6px;
            left: 0;
            width: 0;
            height: 3px;
            background: #FFBB00;
            border-radius: 999px;
            transition: width .3s ease;
        }
        .navbar-link:hover::after {
            width: 100%;
        }

        /* ================= MOBILE MENU ================= */
        .mobile-menu {
            transform: translateX(100%);
            transition: transform .35s cubic-bezier(.4,0,.2,1);
        }
        .mobile-menu.active {
            transform: translateX(0);
        }

        .mobile-overlay {
            opacity: 0;
            pointer-events: none;
            transition: opacity .3s ease;
        }
        .mobile-overlay.active {
            opacity: 1;
            pointer-events: auto;
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 antialiased">

<!-- ================= NAVBAR ================= -->
<nav id="mainNavbar" class="fixed top-0 left-0 w-full z-50 navbar-fixed">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">

        <!-- LOGO -->
        <a href="#hero" class="flex items-center">
            <img
                src="{{ asset('images/logo-bsi.png') }}"
                alt="Bank Syariah Indonesia"
                class="navbar-logo object-contain"
            >
        </a>

        <!-- DESKTOP MENU -->
        <ul class="hidden md:flex items-center gap-8 text-sm">
            <li><a href="#hero" class="navbar-link">Beranda</a></li>
            <li><a href="#produk" class="navbar-link">Produk</a></li>
            <li><a href="#keunggulan" class="navbar-link">Keunggulan</a></li>
            <li><a href="#berita" class="navbar-link">Berita</a></li>
            <li><a href="#lokasi" class="navbar-link">Lokasi</a></li>
        </ul>

        <!-- MOBILE BUTTON -->
        <button id="mobileBtn" class="md:hidden text-primary text-2xl" aria-label="Buka menu">
            ☰
        </button>
    </div>
</nav>

<!-- ================= MOBILE OVERLAY ================= -->
<div id="mobileOverlay"
     class="mobile-overlay fixed inset-0 bg-black/50 z-40 md:hidden"></div>

<!-- ================= MOBILE MENU ================= -->
<div id="mobileMenu"
     class="mobile-menu fixed top-0 right-0 w-72 h-full bg-white shadow-xl z-50 md:hidden p-6">

    <div class="flex items-center justify-between mb-8">
        <img src="{{ asset('images/logo-bsi.png') }}" class="h-8 object-contain" alt="Logo">
        <button id="closeMenu" class="text-xl" aria-label="Tutup menu">✕</button>
    </div>

    <ul class="space-y-5 font-medium">
        <li><a href="#hero" class="text-primary">Beranda</a></li>
        <li><a href="#produk" class="text-primary">Produk</a></li>
        <li><a href="#keunggulan" class="text-primary">Keunggulan</a></li>
        <li><a href="#berita" class="text-primary">Berita</a></li>
        <li><a href="#lokasi" class="text-primary">Lokasi</a></li>
    </ul>
</div>

<!-- ================= MAIN ================= -->
<main class="pt-20 overflow-hidden">
    @yield('content')
</main>

<!-- ================= FOOTER (Hitam • Putih + Aksen Kuning Atas Tinggi) ================= -->
<footer class="relative overflow-hidden">

  {{-- AKSEN ATAS (KUNING - LEBIH TINGGI) --}}
  <div class="h-10 bg-secondary"></div>

  {{-- MAIN FOOTER --}}
  <div class="relative">
    {{-- background split (kiri putih, kanan putih-gradasi) --}}
    <div class="absolute inset-0">
      <div class="h-full w-full grid grid-cols-1 lg:grid-cols-12">
        {{-- kiri putih --}}
        <div class="lg:col-span-4 bg-white"></div>

        {{-- kanan putih gradasi (pengganti hijau) --}}
        <div class="lg:col-span-8 bg-linear-to-br from-white via-white to-primary/10"></div>
      </div>

      {{-- overlay halus supaya lebih "premium" --}}
      <div class="absolute inset-0 bg-linear-to-r from-black/3 via-transparent to-black/5"></div>
    </div>

    <div class="relative max-w-7xl mx-auto px-6 py-14">
      <div class="grid lg:grid-cols-12 gap-10">

        {{-- ============ LEFT (PUTIH) ============ --}}
        <div class="lg:col-span-4">
          <div class="flex items-center gap-3">
            <img
              src="{{ asset('images/logo-bsi.png') }}"
              alt="Bank Syariah Indonesia"
              class="h-12 w-auto object-contain"
            >
          </div>

          <p class="mt-5 text-sm leading-relaxed text-gray-700">
            Bank Syariah Indonesia – Cabang Bandung<br>
            (Isi alamat lengkap cabang kamu di sini)
          </p>

          <div class="mt-8">
            <div class="font-extrabold text-gray-900">Media Sosial</div>
            <div class="mt-3 flex items-center gap-3">

              {{-- tombol social (ikon hitam) --}}
              <a href="#" class="h-10 w-10 rounded-full border border-gray-200 hover:bg-gray-50 transition grid place-items-center" aria-label="Facebook">
                <svg class="h-5 w-5 fill-black" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M22 12a10 10 0 1 0-11.5 9.9v-7H8v-3h2.5V9.8c0-2.5 1.5-3.9 3.8-3.9 1.1 0 2.2.2 2.2.2v2.4h-1.2c-1.2 0-1.6.7-1.6 1.5V12H17l-.4 3h-2.1v7A10 10 0 0 0 22 12z"/>
                </svg>
              </a>

              <a href="#" class="h-10 w-10 rounded-full border border-gray-200 hover:bg-gray-50 transition grid place-items-center" aria-label="Instagram">
                <svg class="h-5 w-5 fill-black" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M7 2h10a5 5 0 0 1 5 5v10a5 5 0 0 1-5 5H7a5 5 0 0 1-5-5V7a5 5 0 0 1 5-5zm10 2H7a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3V7a3 3 0 0 0-3-3zm-5 4.5A5.5 5.5 0 1 1 6.5 14 5.5 5.5 0 0 1 12 8.5zm0 2A3.5 3.5 0 1 0 15.5 14 3.5 3.5 0 0 0 12 10.5zM18 6.8a1.1 1.1 0 1 1-1.1 1.1A1.1 1.1 0 0 1 18 6.8z"/>
                </svg>
              </a>

              <a href="#" class="h-10 w-10 rounded-full border border-gray-200 hover:bg-gray-50 transition grid place-items-center" aria-label="X">
                <svg class="h-5 w-5 fill-black" viewBox="0 0 24 24" aria-hidden="true">
                  <path d="M18.9 2H22l-6.8 7.8L23 22h-6.2l-4.8-6.3L6.6 22H3.5l7.3-8.4L1 2h6.3l4.4 5.8L18.9 2zm-1.1 18h1.7L7.1 4H5.3l12.5 16z"/>
                </svg>
              </a>

            </div>
          </div>

          <div class="mt-8">
            <div class="font-extrabold text-gray-900">Hubungi Kami</div>
            <ul class="mt-3 space-y-2 text-sm text-gray-700">
              <li>BSI Call: <span class="font-semibold text-gray-900">14040</span></li>
              <li>WhatsApp: <span class="font-semibold text-gray-900">+62 8xx xxxx xxxx</span></li>
              <li>Email: <span class="font-semibold text-gray-900">contact@domainkamu.com</span></li>
            </ul>
          </div>
        </div>

        {{-- ============ RIGHT (PUTIH + GRADASI) ============ --}}
        <div class="lg:col-span-8">
          <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-10">

            <div>
              <div class="text-base font-extrabold text-gray-900">Navigasi</div>
              <div class="mt-3 h-0.75 w-16 bg-secondary rounded-full"></div>
              <ul class="mt-5 space-y-3 text-sm text-gray-700">
                <li><a href="#hero" class="hover:text-gray-900 transition">Beranda</a></li>
                <li><a href="#produk" class="hover:text-gray-900 transition">Produk</a></li>
                <li><a href="#keunggulan" class="hover:text-gray-900 transition">Keunggulan</a></li>
                <li><a href="#berita" class="hover:text-gray-900 transition">Berita</a></li>
                <li><a href="#lokasi" class="hover:text-gray-900 transition">Lokasi</a></li>
              </ul>
            </div>

            <div>
              <div class="text-base font-extrabold text-gray-900">Produk & Layanan</div>
              <div class="mt-3 h-0.75 w-16 bg-secondary rounded-full"></div>
              <ul class="mt-5 space-y-3 text-sm text-gray-700">
                <li><a href="#produk" class="hover:text-gray-900 transition">Individu</a></li>
                <li><a href="#produk" class="hover:text-gray-900 transition">Bisnis</a></li>
                <li><a href="#produk" class="hover:text-gray-900 transition">Digital Banking</a></li>
                <li><a href="#produk" class="hover:text-gray-900 transition">Kartu</a></li>
              </ul>
            </div>

            <div>
              <div class="text-base font-extrabold text-gray-900">Lainnya</div>
              <div class="mt-3 h-0.75 w-16 bg-secondary rounded-full"></div>
              <ul class="mt-5 space-y-3 text-sm text-gray-700">
                <li><a href="#berita" class="hover:text-gray-900 transition">Berita & Pembaruan</a></li>
                <li><a href="#lokasi" class="hover:text-gray-900 transition">Lokasi & Jam Operasional</a></li>
                <li><a href="#" class="hover:text-gray-900 transition">Syarat & Ketentuan</a></li>
                <li><a href="#" class="hover:text-gray-900 transition">Kebijakan Privasi</a></li>
              </ul>
            </div>

          </div>
        </div>

      </div>
    </div>

    {{-- divider halus --}}
    <div class="relative h-px bg-black/10"></div>
  </div>

  {{-- COPYRIGHT BAR (tetap rapi, background putih) --}}
  <div class="bg-primary text-white text-xs">
    <div class="max-w-7xl mx-auto px-6 py-6 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
      <span>© {{ date('Y') }} Bank Syariah Indonesia – Cabang Bandung</span>
      <span>Diawasi OJK & Dijamin LPS</span>
    </div>
  </div>

</footer>


<!-- ================= SCRIPT ================= -->
<script>
document.addEventListener('DOMContentLoaded', () => {

    const mobileBtn = document.getElementById('mobileBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    const mobileOverlay = document.getElementById('mobileOverlay');
    const closeMenu = document.getElementById('closeMenu');
    const navbar = document.getElementById('mainNavbar');

    const closeMobile = () => {
        mobileMenu.classList.remove('active');
        mobileOverlay.classList.remove('active');
        document.body.style.overflow = '';
    };

    mobileBtn.onclick = () => {
        mobileMenu.classList.add('active');
        mobileOverlay.classList.add('active');
        document.body.style.overflow = 'hidden';
    };

    closeMenu.onclick = closeMobile;
    mobileOverlay.onclick = closeMobile;

    // =============================
    // ✅ NAV SCROLL: CENTER + OFFSET NAVBAR
    // =============================
    function getNavOffset() {
        const h = navbar?.offsetHeight || 80;
        return h + 10; // extra spacing
    }

    function scrollToCenter(hash) {
        const el = document.querySelector(hash);
        if (!el) return;

        const offset = getNavOffset();
        const rect = el.getBoundingClientRect();
        const targetY = window.scrollY + rect.top - (window.innerHeight / 2) + (rect.height / 2) - offset;

        window.scrollTo({ top: Math.max(0, targetY), behavior: 'smooth' });
    }

    // intercept semua anchor internal
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', (e) => {
            const href = a.getAttribute('href');
            if (!href || href === '#') return;

            e.preventDefault();
            scrollToCenter(href);
            closeMobile();
        });
    });

    // =============================
    // ✅ Fade-in section
    // =============================
    document.querySelectorAll('.fade-section').forEach(el => {
        new IntersectionObserver(entries => {
            entries.forEach(e => {
                if (e.isIntersecting) e.target.classList.add('show');
            });
        }, { threshold: 0.15 }).observe(el);
    });

    // ESC closes mobile menu
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeMobile();
    });
});
</script>

</body>
</html>
