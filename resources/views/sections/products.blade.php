@php
  use Illuminate\Support\Str;

  // Jika controller belum kirim $products (misal DB kosong), pakai fallback bawaan
  $products = $products ?? [
    'individual' => [
      [
        'title' => 'Tabungan',
        'desc'  => 'Pilihan tabungan syariah untuk kebutuhan harian hingga rencana ibadah.',
        'items' => [
          'BSI Tabungan Easy Wadiah',
          'BSI Tabungan Easy Mudharabah',
          'BSI Tabungan Bisnis',
          'BSI Tabungan Haji Indonesia',
          'BSI Tabungan Efek Syariah',
        ],
      ],
      [
        'title' => 'Pembiayaan',
        'desc'  => 'Solusi pembiayaan praktis dan aman sesuai kebutuhan.',
        'items' => [
          'Gadai Emas BSI Mobile',
          'BSI Mitraguna Online',
          'BSI Mitraguna Berkah',
          'BSI Pensiun Berkah',
          'BSI Pra Pensiun Berkah',
        ],
      ],
      [
        'title' => 'Investasi',
        'desc'  => 'Instrumen investasi syariah untuk berbagai profil risiko.',
        'items' => [
          'BSI Deposito Valas',
          'BSI Deposito Rupiah',
          'BSI Deposito Wakaf',
          'Reksadana Syariah',
          'SBSN Ritel (dll.)',
        ],
      ],
      [
        'title' => 'Haji & Umroh',
        'desc'  => 'Dukungan layanan ibadah dari persiapan hingga keberangkatan.',
        'items' => [
          'BSI Tabungan Haji Indonesia',
          'Layanan Pembatalan Haji & Umroh',
          'Hajj & Umrah Concierge',
          'Kartu BSI Debit Haji',
        ],
      ],
      [
        'title' => 'Emas',
        'desc'  => 'Layanan emas untuk kebutuhan pembiayaan maupun kepemilikan.',
        'items' => ['BSI Gadai Emas', 'e-mas'],
      ],
      [
        'title' => 'Jasa',
        'desc'  => 'Layanan pendukung untuk kebutuhan sosial, legal, dan finansial.',
        'items' => [
          'Konsultasi ZISWAF & Waris',
          'Wali Amanat',
          'BSI JadiBerkah.id',
          'Bancassurance (dan lainnya)',
        ],
      ],
      [
        'title' => 'Digital Banking',
        'desc'  => 'Transaksi cepat melalui layanan digital BSI.',
        'items' => [
          'BYOND by BSI',
          'BSI Net',
          'Transfer Online',
          'Transfer BI-FAST',
          'BSI QRIS',
          'Tarik Tunai Tanpa Kartu (Cardless Withdrawal)',
          'BSI E-Money',
          'BSI Agen (dll.)',
        ],
      ],
      [
        'title' => 'Kartu',
        'desc'  => 'Kartu & akses transaksi untuk kemudahan bertransaksi.',
        'items' => [
          'Kartu Debit BSI (Debit Visa)',
          'BSI Hasanah Card',
          'Manajemen Kartu',
          'ATM',
        ],
      ],
    ],

    'business' => [
      [
        'title' => 'Tabungan Bisnis',
        'desc'  => 'Produk simpanan & transaksi untuk institusi/perusahaan.',
        'items' => [
          'Layanan Payroll Perusahaan',
          'BSI Deposito Ekspor DHE SDA',
          'BSI Giro SBSN',
          'BSI Giro Optima',
          'BSI Giro Pemerintah',
          'BSI Giro Ekspor SDA',
        ],
      ],
      [
        'title' => 'Pembiayaan Bisnis (SME)',
        'desc'  => 'Pembiayaan untuk UMKM & mitra bisnis dengan skema syariah.',
        'items' => [
          'SME BSI Deposit Booking Seat',
          'SME BSI Beragun Sukuk',
          'SME BSI Vendor PLN',
          'SME BSI Vendor Pertamina',
          'SME Distributor Financing',
          'BSI SME Mitra Developer (dll.)',
        ],
      ],
      [
        'title' => 'BEWIZE (Transaction Banking)',
        'desc'  => 'Portal transaction banking institusi/perusahaan (Single Sign On).',
        'items' => [
          'Cash Management',
          'Value Chain',
          'Trade Finance',
          'Forex',
          'Remittance',
          'BEWIZE Cash',
          'BEWIZE Value Chain',
          'BEWIZE Virtual Account',
          'BEWIZE Trade',
        ],
      ],
    ],
  ];

  $indCards = $products['individual'] ?? [];
  $bizCards = $products['business'] ?? [];

  $hasInd = count($indCards) > 0;
  $hasBiz = count($bizCards) > 0;

  $initialScope = $hasInd ? 'individu' : ($hasBiz ? 'bisnis' : '');
@endphp

<section id="produk"
         data-has-ind="{{ $hasInd ? 1 : 0 }}"
         data-has-biz="{{ $hasBiz ? 1 : 0 }}"
         data-initial-scope="{{ $initialScope }}"
         class="relative py-12 bg-gray-50 overflow-hidden">

  {{-- dekor gradasi (fix typo class) --}}
  <div class="pointer-events-none absolute -top-40 -right-40 w-[120px] h-[120px] rounded-full blur-3xl bg-linear-to-br from-primary/22 via-primary/10 to-transparent"></div>
  <div class="pointer-events-none absolute -bottom-44 -left-44 w-[140px] h-[140px] rounded-full blur-3xl bg-linear-to-tr from-primary/22 via-primary/10 to-transparent"></div>

  <div class="relative max-w-7xl mx-auto px-6">

    {{-- header --}}
    <div class="text-center max-w-3xl mx-auto">
      <h2 class="mt-2 text-3xl md:text-4xl font-extrabold tracking-tight text-gray-900">
        Produk & Layanan
      </h2>

      <p class="mt-2 text-sm text-gray-600 leading-relaxed">
        Pilih kategori di kiri untuk melihat detail layanan di kanan.
      </p>
    </div>

    {{-- tabs --}}
    <div class="mt-6 flex items-center justify-center">
      <div class="inline-flex rounded-2xl border bg-white p-1">
        <button type="button"
                class="prod3-tab px-4 py-2 rounded-xl text-sm font-semibold transition"
                data-scope="individu"
                {{ $hasInd ? '' : 'disabled' }}>
          Individu
        </button>

        <button type="button"
                class="prod3-tab px-4 py-2 rounded-xl text-sm font-semibold transition"
                data-scope="bisnis"
                {{ $hasBiz ? '' : 'disabled' }}>
          Bisnis
        </button>
      </div>
    </div>

    {{-- EMPTY STATE jika dua-duanya kosong --}}
    @if(!$hasInd && !$hasBiz)
      <div class="mt-8 max-w-3xl mx-auto bg-white border rounded-2xl p-6 text-center text-gray-600">
        Data Produk & Layanan belum tersedia. Silakan tambah dari Dashboard Admin.
      </div>
    @endif

    {{-- INDIVIDU --}}
    @if($hasInd)
      <div id="prod3-individu" class="prod3-scope mt-6">
        <div class="grid lg:grid-cols-12 gap-4 items-stretch">

          {{-- LEFT --}}
          <div class="lg:col-span-4">
            <div class="bg-white border rounded-2xl p-3 h-full min-h-[20rem] md:min-h-[22rem]">
              <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-semibold text-primary bg-primary/10 px-2 py-0.5 rounded-full">
                  INDIVIDU
                </span>
              </div>

              <div class="space-y-2">
                @foreach($indCards as $card)
                  @php $id = 'ind-'.Str::slug($card['title']); @endphp
                  <button type="button"
                          class="prod3-cat w-full text-left px-3 py-2 rounded-xl border transition"
                          data-target="{{ $id }}"
                          aria-controls="{{ $id }}">
                    <div class="text-sm font-semibold text-gray-900">{{ $card['title'] }}</div>
                  </button>
                @endforeach
              </div>
            </div>
          </div>

          {{-- RIGHT --}}
          <div class="lg:col-span-8">
            @foreach($indCards as $idx => $card)
              @php $id = 'ind-'.Str::slug($card['title']); @endphp

              <div id="{{ $id }}"
                   class="prod3-detail bg-white border rounded-2xl p-4 md:p-5 h-full min-h-[20rem] md:min-h-[22rem] flex flex-col {{ $idx === 0 ? '' : 'hidden' }}">

                <div class="flex-1 flex items-center justify-center">
                  <div class="min-w-0 max-w-2xl text-center md:text-left">
                    <h3 class="text-xl md:text-2xl font-extrabold text-primary">
                      {{ $card['title'] }}
                    </h3>
                    <p class="mt-2 text-gray-600 leading-relaxed text-sm">
                      {{ $card['desc'] }}
                    </p>
                  </div>
                </div>

                <div class="pt-3 border-t">
                  <div class="text-sm font-bold text-gray-900">Daftar Layanan</div>
                  <ul class="mt-2 grid sm:grid-cols-2 xl:grid-cols-3 gap-x-6 gap-y-2 text-sm text-gray-700">
                    @foreach(($card['items'] ?? []) as $it)
                      <li class="flex gap-2">
                        <span class="mt-2 h-1.5 w-1.5 rounded-full bg-primary shrink-0"></span>
                        <span class="min-w-0">{{ $it }}</span>
                      </li>
                    @endforeach
                  </ul>
                </div>

              </div>
            @endforeach
          </div>

        </div>
      </div>
    @else
      <div id="prod3-individu" class="prod3-scope mt-6 hidden"></div>
    @endif

    {{-- BISNIS --}}
    @if($hasBiz)
      <div id="prod3-bisnis" class="prod3-scope mt-6 hidden">
        <div class="grid lg:grid-cols-12 gap-4 items-stretch">

          {{-- LEFT --}}
          <div class="lg:col-span-4">
            <div class="bg-white border rounded-2xl p-3 h-full min-h-[20rem] md:min-h-[22rem]">
              <div class="flex items-center justify-between mb-2">
                <span class="text-[11px] font-semibold text-secondary bg-secondary/20 px-2 py-0.5 rounded-full">
                  BISNIS
                </span>
              </div>

              <div class="space-y-2">
                @foreach($bizCards as $card)
                  @php $id = 'biz-'.Str::slug($card['title']); @endphp
                  <button type="button"
                          class="prod3-cat w-full text-left px-3 py-2 rounded-xl border transition"
                          data-target="{{ $id }}"
                          aria-controls="{{ $id }}">
                    <div class="text-sm font-semibold text-gray-900">{{ $card['title'] }}</div>
                  </button>
                @endforeach
              </div>
            </div>
          </div>

          {{-- RIGHT --}}
          <div class="lg:col-span-8">
            @foreach($bizCards as $idx => $card)
              @php $id = 'biz-'.Str::slug($card['title']); @endphp

              <div id="{{ $id }}"
                   class="prod3-detail bg-white border rounded-2xl p-4 md:p-5 h-full min-h-[20rem] md:min-h-[22rem] flex flex-col {{ $idx === 0 ? '' : 'hidden' }}">

                <div class="flex-1 flex items-center justify-center">
                  <div class="min-w-0 max-w-2xl text-center md:text-left">
                    <h3 class="text-xl md:text-2xl font-extrabold text-[#8A6400]">
                      {{ $card['title'] }}
                    </h3>
                    <p class="mt-2 text-gray-600 leading-relaxed text-sm">
                      {{ $card['desc'] }}
                    </p>
                  </div>
                </div>

                <div class="pt-3 border-t">
                  <div class="text-sm font-bold text-gray-900">Daftar Layanan</div>
                  <ul class="mt-2 grid sm:grid-cols-2 xl:grid-cols-3 gap-x-6 gap-y-2 text-sm text-gray-700">
                    @foreach(($card['items'] ?? []) as $it)
                      <li class="flex gap-2">
                        <span class="mt-2 h-1.5 w-1.5 rounded-full bg-secondary shrink-0"></span>
                        <span class="min-w-0">{{ $it }}</span>
                      </li>
                    @endforeach
                  </ul>
                </div>

              </div>
            @endforeach
          </div>

        </div>
      </div>
    @else
      <div id="prod3-bisnis" class="prod3-scope mt-6 hidden"></div>
    @endif

  </div>

  <style>
    #produk .prod3-cat.prod3-active{
      border-color: rgba(1,160,155,.35);
      background: rgba(1,160,155,.06);
    }
    #produk .prod3-cat.prod3-active.prod3-biz{
      border-color: rgba(255,187,0,.45);
      background: rgba(255,187,0,.12);
    }

    #produk .prod3-tab:disabled{
      opacity: .45;
      cursor: not-allowed;
    }

    #produk .prod3-tab.prod3-tab-active-ind{ background:#01A09B; color:#fff; }
    #produk .prod3-tab.prod3-tab-active-biz{ background:#FFBB00; color:#111827; }
    #produk .prod3-tab.prod3-tab-idle{ color:#374151; }
    #produk .prod3-tab.prod3-tab-idle:hover{ background:#f9fafb; }
  </style>

  <script>
    (function () {
      const root = document.getElementById('produk');
      if (!root) return;

      const hasInd = root.dataset.hasInd === '1';
      const hasBiz = root.dataset.hasBiz === '1';
      const initial = root.dataset.initialScope || 'individu';

      const tabs = root.querySelectorAll('.prod3-tab');
      const scopes = {
        individu: root.querySelector('#prod3-individu'),
        bisnis: root.querySelector('#prod3-bisnis'),
      };

      function setTabStyles(active) {
        tabs.forEach(t => {
          const isActive = t.dataset.scope === active;
          t.classList.remove('prod3-tab-active-ind','prod3-tab-active-biz','prod3-tab-idle');
          if (isActive) t.classList.add(active === 'individu' ? 'prod3-tab-active-ind' : 'prod3-tab-active-biz');
          else t.classList.add('prod3-tab-idle');
        });
      }

      function activateCategory(btn, scopeEl, scopeName) {
        const targetId = btn.dataset.target;
        if (!targetId) return;

        scopeEl.querySelectorAll('.prod3-cat').forEach(b => b.classList.remove('prod3-active','prod3-biz'));
        btn.classList.add('prod3-active');
        if (scopeName === 'bisnis') btn.classList.add('prod3-biz');

        scopeEl.querySelectorAll('.prod3-detail').forEach(p => p.classList.add('hidden'));
        scopeEl.querySelector('#' + CSS.escape(targetId))?.classList.remove('hidden');
      }

      function wireScope(scopeName) {
        const scopeEl = scopes[scopeName];
        if (!scopeEl) return;
        if (scopeEl.dataset.wired === '1') return;

        scopeEl.dataset.wired = '1';

        scopeEl.querySelectorAll('.prod3-cat').forEach(btn => {
          btn.addEventListener('click', () => activateCategory(btn, scopeEl, scopeName));
        });
      }

      function ensureDefaultCategory(scopeName) {
        const scopeEl = scopes[scopeName];
        if (!scopeEl) return;

        // kalau belum ada yang aktif, klik kategori pertama
        if (!scopeEl.querySelector('.prod3-cat.prod3-active')) {
          scopeEl.querySelector('.prod3-cat')?.click();
        }
      }

      function activateScope(scopeName) {
        Object.entries(scopes).forEach(([name, el]) => el && el.classList.toggle('hidden', name !== scopeName));
        setTabStyles(scopeName);
        wireScope(scopeName);
        ensureDefaultCategory(scopeName);
      }

      tabs.forEach(t => {
        t.addEventListener('click', () => {
          if (t.disabled) return;
          activateScope(t.dataset.scope);
        });
      });

      // default pertama kali
      if (hasInd) activateScope(initial === 'bisnis' && hasBiz ? 'bisnis' : 'individu');
      else if (hasBiz) activateScope('bisnis');
    })();
  </script>
</section>
