<section class="relative py-14 border-b border-black/5 overflow-hidden">
  {{-- BG BATIK --}}
  <div class="absolute inset-0"
       style="
         background-image: url('{{ asset('images/bg-batik.jpg') }}');
         background-repeat: repeat;
         background-size: 520px 520px; /* ubah kalau mau lebih rapat/besar */
         background-position: center;
       "></div>

  {{-- OVERLAY WARNA (biar teks jelas) --}}
  <div class="absolute inset-0 bg-[#2EB8B4]/90"></div>

  {{-- CONTENT --}}
  <div class="relative z-10 max-w-7xl mx-auto px-6">
    <div class="max-w-3xl mx-auto text-center text-white">
      <p class="text-xs md:text-sm font-semibold tracking-[0.25em] uppercase text-white/90">
        Salam
      </p>

      <h2 class="mt-4 text-2xl md:text-3xl font-extrabold leading-tight">
        Assalamu'alaikum Warahmatullahi Wabarakatuh
      </h2>

      <p class="mt-3 text-base md:text-lg text-white/95 leading-relaxed">
        Jadikan pengalaman Kamu lebih baik hari ini
      </p>

      <div class="mt-6 flex items-center justify-center gap-2">
        <span class="h-1.5 w-1.5 rounded-full bg-white/90"></span>
        <span class="h-1.5 w-10 rounded-full bg-white/70"></span>
        <span class="h-1.5 w-1.5 rounded-full bg-white/90"></span>
      </div>
    </div>
  </div>
</section>
