@php
  $src = $map_src ?? 'https://maps.google.com/maps?q=bandung&t=&z=13&ie=UTF8&iwloc=&output=embed';
@endphp

<section id="lokasi" class="py-24 bg-white">
  <div class="max-w-7xl mx-auto px-6">
    <h2 class="text-3xl font-bold text-[#01A09B] mb-6">Lokasi Kami</h2>

    <iframe class="w-full h-80 rounded-2xl border"
            src="{{ $src }}"
            loading="lazy"></iframe>
  </div>
</section>
