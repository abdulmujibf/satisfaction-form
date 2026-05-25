<div class="flex-1 overflow-y-auto bg-slate-50/50 p-8">
  <div class="mx-auto max-w-7xl">

    <div x-show="activeTab === 'dashboard'" class="space-y-6" x-cloak>
      <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">
        <div>
          <h1 class="text-2xl font-bold text-slate-800">Ringkasan Kepuasan IT</h1>
          <p class="text-slate-500">Metrik di bawah ini dihitung dari tiket dan survei di database.</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
          <a href="{{ route('tickets') }}"
            class="flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium shadow-sm transition-colors hover:bg-slate-50">
            <i class="fa fa-ticket h-4 w-4"></i>
            List Tiket
          </a>
          <a href="{{ route('satisfaction.pending-users') }}"
            class="rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
            Belum isi survei
          </a>
        </div>
      </div>

      @if ($pendingSurveyTickets > 0)
        <div
          class="flex flex-col gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900 sm:flex-row sm:items-center sm:justify-between">
          <div class="flex items-start gap-2">
            <i class="fa fa-user-clock mt-0.5 text-amber-600"></i>
            <span>
              <strong class="font-semibold">{{ number_format($pendingSurveyTickets, 0, ',', '.') }} tiket</strong>
              ditutup belum ada tanggapan survei
              @if ($pendingUsersCount > 0)
                · melibatkan
              <strong class="font-semibold">{{ number_format($pendingUsersCount, 0, ',', '.') }} pengguna</strong>
              @endif
            </span>
          </div>
          <a href="{{ route('satisfaction.pending-users') }}"
            class="shrink-0 font-semibold text-amber-800 underline decoration-amber-400 underline-offset-2 hover:text-amber-950">
            Lihat daftar & tautan survei
          </a>
        </div>
      @endif

      <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
        @foreach ($stats as $stat)
          <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-4 flex items-start justify-between">
              <div class="{{ $stat['bg'] }} {{ $stat['color'] }} rounded-lg p-2">
                <i class="fa {{ $stat['icon'] }} h-5 w-5"></i>
              </div>
            </div>
            <p class="text-sm font-medium text-slate-500">{{ $stat['title'] }}</p>
            <h3 class="mt-1 text-2xl font-bold text-slate-800">{{ $stat['value'] }}</h3>
            @if (!empty($stat['hint']))
              <p class="mt-2 text-xs text-slate-500">{{ $stat['hint'] }}</p>
            @endif
          </div>
        @endforeach
      </div>

      <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-2">
          <div class="mb-6 flex items-center justify-between">
            <h3 class="font-bold text-slate-800">Kepuasan berdasarkan kategori</h3>
            <span class="text-xs text-slate-400">Berdasarkan tiket yang sudah ada survei</span>
          </div>
          @if ($categoryStats->isEmpty())
            <p class="py-8 text-center text-sm text-slate-500">Belum ada data survei per kategori.</p>
          @else
            <div class="space-y-5">
              @foreach ($categoryStats as $cat)
                <div>
                  <div class="mb-2 flex justify-between text-sm">
                    <span class="font-medium text-slate-700">{{ $cat['name'] }} ({{ $cat['count'] }} tiket)</span>
                    <span class="font-bold text-slate-900">{{ $cat['score'] }}%</span>
                  </div>
                  <div class="h-2 w-full overflow-hidden rounded-full bg-slate-100">
                    <div class="h-full rounded-full bg-primary-500 transition-all duration-1000"
                      style="width: {{ $cat['score'] }}%"></div>
                  </div>
                </div>
              @endforeach
            </div>
          @endif
          <div class="mt-8 border-t border-slate-100 pt-6">
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-2">
                <div class="h-3 w-3 rounded-full bg-primary-500"></div>
                <span class="text-xs text-slate-500">Persen relatif terhadap skala maksimum 4</span>
              </div>
              <a href="{{ route('satisfaction.pending-users') }}"
                class="text-sm font-semibold text-primary-600 hover:underline">Survei belum diisi</a>
            </div>
          </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
          <h3 class="mb-6 font-bold text-slate-800">Umpan balik terbaru</h3>
          @if ($recentFeedback->isEmpty())
            <p class="py-6 text-center text-sm text-slate-500">Belum ada tanggapan survei.</p>
          @else
            <div class="space-y-6">
              @foreach ($recentFeedback as $item)
                <div class="group cursor-default border-b border-slate-50 pb-6 last:border-0 last:pb-0">
                  <div class="mb-1 flex items-start justify-between gap-2">
                    <h4 class="text-sm font-bold text-slate-800">{{ $item['user'] }}</h4>
                    <span class="shrink-0 text-[10px] font-medium uppercase text-slate-400">{{ $item['date'] }}</span>
                  </div>
                  <div class="mb-2 flex gap-0.5 text-yellow-400">
                    @for ($i = 1; $i <= 4; $i++)
                      <i
                        class="fa fa-star h-3 w-3 {{ $i <= round($item['rating']) ? 'text-yellow-400' : 'text-slate-200' }}"></i>
                    @endfor
                    <span class="ms-1 text-[10px] font-medium text-slate-500">({{ number_format($item['rating'], 2, ',', '.') }}/4)</span>
                  </div>
                  <p class="line-clamp-2 text-xs italic leading-relaxed text-slate-600">"{{ $item['comment'] }}"</p>
                  <div
                    class="mt-2 inline-block rounded bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                    {{ $item['category'] }}</div>
                </div>
              @endforeach
            </div>
          @endif
          <a href="{{ route('tickets') }}"
            class="mt-6 flex w-full justify-center rounded-lg border border-slate-200 py-2 text-sm font-medium text-slate-500 transition-all hover:bg-slate-50 hover:text-slate-800">
            Ke list tiket
          </a>
        </div>
      </div>
    </div>

    <div x-show="activeTab !== 'dashboard'" class="flex h-[60vh] flex-col items-center justify-center text-slate-400"
      x-cloak>
      <i class="fa fa-chart-pie mb-4 h-12 w-12 opacity-20"></i>
      <p class="text-lg">Halaman "<span x-text="activeTab"></span>" sedang dalam pengembangan.</p>
    </div>

  </div>
</div>
