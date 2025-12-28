<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-900">

@php
    $navBase   = "flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition";
    $navActive = "bg-[#008189] text-white shadow-sm";
    $navIdle   = "text-gray-700 hover:bg-gray-100";
    $iconCls   = "h-5 w-5 shrink-0";
@endphp

<div class="min-h-screen flex">

    {{-- OVERLAY MOBILE --}}
    <div id="adminOverlay" class="fixed inset-0 bg-black/40 z-40 hidden lg:hidden" aria-hidden="true"></div>

    {{-- SIDEBAR --}}
    <aside id="adminSidebar"
           class="fixed lg:static inset-y-0 left-0 z-50 w-80 bg-white border-r
                  transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">

        {{-- BRAND --}}
        <div class="h-16 px-6 flex items-center justify-between border-b">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-[#008189] text-white font-extrabold flex items-center justify-center">
                    B
                </div>
                <div class="leading-tight">
                    <div class="font-bold">Admin Panel</div>
                    <div class="text-xs text-gray-500">Bank Profile CMS</div>
                </div>
            </div>

            {{-- close (mobile) --}}
            <button id="btnCloseSidebar"
                    class="lg:hidden h-10 w-10 rounded-xl hover:bg-gray-100 transition flex items-center justify-center"
                    aria-label="Tutup navigasi">
                <svg class="h-5 w-5 text-gray-700" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M18.3 5.7a1 1 0 0 0-1.4 0L12 10.6 7.1 5.7a1 1 0 0 0-1.4 1.4l4.9 4.9-4.9 4.9a1 1 0 1 0 1.4 1.4l4.9-4.9 4.9 4.9a1 1 0 0 0 1.4-1.4L13.4 12l4.9-4.9a1 1 0 0 0 0-1.4z"/>
                </svg>
            </button>
        </div>

        {{-- NAV --}}
        <nav class="p-4 space-y-1">
            <a href="{{ route('admin.dashboard') }}"
               class="{{ $navBase }} {{ request()->routeIs('admin.dashboard') ? $navActive : $navIdle }}">
                <svg class="{{ $iconCls }}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                </svg>
                Dashboard
            </a>

            <a href="{{ route('admin.settings') }}"
               class="{{ $navBase }} {{ request()->routeIs('admin.settings') ? $navActive : $navIdle }}">
                <svg class="{{ $iconCls }}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M19.14 12.94c.04-.31.06-.63.06-.94s-.02-.63-.06-.94l2.03-1.58a.5.5 0 0 0 .12-.64l-1.92-3.32a.5.5 0 0 0-.6-.22l-2.39.96a7.04 7.04 0 0 0-1.63-.94l-.36-2.54A.5.5 0 0 0 13.9 1h-3.8a.5.5 0 0 0-.49.42l-.36 2.54c-.58.23-1.12.54-1.63.94l-2.39-.96a.5.5 0 0 0-.6.22L2.71 7.48a.5.5 0 0 0 .12.64l2.03 1.58c-.04.31-.06.63-.06.94s.02.63.06.94l-2.03 1.58a.5.5 0 0 0-.12.64l1.92 3.32a.5.5 0 0 0 .6.22l2.39-.96c.5.4 1.05.72 1.63.94l.36 2.54a.5.5 0 0 0 .49.42h3.8a.5.5 0 0 0 .49-.42l.36-2.54c.58-.23 1.12-.54 1.63-.94l2.39.96a.5.5 0 0 0 .6-.22l1.92-3.32a.5.5 0 0 0-.12-.64l-2.03-1.58zM12 15.5A3.5 3.5 0 1 1 12 8a3.5 3.5 0 0 1 0 7.5z"/>
                </svg>
                Settings
            </a>

            <a href="{{ route('admin.hero.images') }}"
               class="{{ $navBase }} {{ request()->routeIs('admin.hero.images*') ? $navActive : $navIdle }}">
                <svg class="{{ $iconCls }}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M21 19V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2zM8.5 11.5 11 14l2.5-3 3.5 4.5H6l2.5-4z"/>
                </svg>
                Hero Images
            </a>

            {{--  PRODUK & LAYANAN --}}
            <a href="{{ route('admin.products.index', ['scope' => 'individual']) }}"
               class="{{ $navBase }} {{ request()->routeIs('admin.products.*') ? $navActive : $navIdle }}">
                <svg class="{{ $iconCls }}" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M7 4h10a2 2 0 0 1 2 2v3H5V6a2 2 0 0 1 2-2zm-2 7h14v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7zm3 2v2h4v-2H8zm0 3v2h7v-2H8z"/>
                </svg>
                Produk & Layanan
            </a>

            <a href="{{ route('admin.profile') }}"
                class="{{ $navBase }} {{ request()->routeIs('admin.profile*') ? $navActive : $navIdle }}">
            <!-- icon bebas -->
            Profil Cabang
            </a>

            <a href="{{ route('admin.news.index') }}"
            class="{{ $navBase }} {{ request()->routeIs('admin.news*') ? $navActive : $navIdle }}">
            Berita
            </a>

        </nav>

        {{-- FOOT --}}
        <div class="mt-auto p-4 border-t bg-white">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button class="w-full px-4 py-3 rounded-xl bg-gray-900 text-white font-semibold hover:opacity-90 transition">
                    Logout
                </button>
            </form>

            <div class="mt-3 text-xs text-gray-500 text-center">
                © {{ date('Y') }} • Bank Profile CMS
            </div>
        </div>
    </aside>

    {{-- MAIN --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- TOPBAR --}}
        <header class="h-16 bg-white border-b">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 h-full flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button id="btnOpenSidebar"
                            class="lg:hidden h-10 w-10 rounded-xl hover:bg-gray-100 transition flex items-center justify-center"
                            aria-label="Buka navigasi">
                        <svg class="h-5 w-5 text-gray-800" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M4 6h16v2H4V6zm0 5h16v2H4v-2zm0 5h16v2H4v-2z"/>
                        </svg>
                    </button>

                    <div class="leading-tight">
                        <div class="font-bold text-gray-900">@yield('header_title', 'Admin Panel')</div>
                        <div class="text-xs text-gray-500 hidden sm:block">@yield('header_subtitle', 'Kelola konten website')</div>
                    </div>
                </div>

                <form action="{{ route('admin.logout') }}" method="POST" class="hidden sm:block">
                    @csrf
                    <button class="px-4 py-2 rounded-xl bg-[#008189] text-white text-sm font-semibold hover:opacity-95 transition">
                        Logout
                    </button>
                </form>
            </div>
        </header>

        {{-- CONTENT --}}
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-8">
            @yield('content')
        </main>

        {{-- FOOTER --}}
        <footer class="border-t bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 text-xs text-gray-500 flex items-center justify-between">
                <span>© {{ date('Y') }} Bank Profile CMS</span>
                <span class="hidden sm:inline">Laravel • Tailwind</span>
            </div>
        </footer>
    </div>
</div>

<script>
(function () {
    const sidebar  = document.getElementById('adminSidebar');
    const overlay  = document.getElementById('adminOverlay');
    const openBtn  = document.getElementById('btnOpenSidebar');
    const closeBtn = document.getElementById('btnCloseSidebar');

    function openSidebar() {
        sidebar?.classList.remove('-translate-x-full');
        overlay?.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }
    function closeSidebar() {
        sidebar?.classList.add('-translate-x-full');
        overlay?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    openBtn?.addEventListener('click', openSidebar);
    closeBtn?.addEventListener('click', closeSidebar);
    overlay?.addEventListener('click', closeSidebar);

    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeSidebar();
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            overlay?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            sidebar?.classList.remove('-translate-x-full');
        }
    });
})();
</script>

</body>
</html>
