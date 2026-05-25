<div class="flex-1 overflow-y-auto bg-slate-50/50 p-6 sm:p-8">
  <div class="mx-auto max-w-7xl space-y-6">

    @if (session('status'))
      <div class="rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800"
        role="status">
        {{ session('status') }}
      </div>
    @endif

    @if (session('error'))
      <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
        {{ session('error') }}
      </div>
    @endif

    <div>
      <h1 class="text-2xl font-bold text-slate-800">Pengguna belum mengisi survei</h1>
      <p class="mt-1 text-sm text-slate-600">
        Daftar karyawan (end user) yang masih memiliki tiket berstatus
        <strong class="font-semibold text-slate-800">ditutup (closed)</strong>
        dan belum mengisi survei kepuasan. Bagikan tautan survei kepada mereka.
      </p>
      @if ($queueConnection !== 'sync')
        <p class="mt-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-950">
          Email undangan diantre lewat Laravel queue (<span class="font-mono">{{ $queueConnection }}</span>).
          Jalankan worker:
          <code class="rounded bg-white/80 px-1 py-0.5 font-mono text-[11px] text-slate-800">php artisan queue:work</code>
        </p>
      @else
        <p class="mt-2 text-xs text-slate-500">
          Antrian disetel ke <span class="font-mono">sync</span> — email dikirim langsung saat permintaan diproses.
        </p>
      @endif
    </div>

    @if ($users->total() > 0)
      <div
        class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-slate-600">
          <span class="font-semibold text-slate-800">{{ $totalPendingEmployees }}</span> karyawan dalam daftar.
          <span class="hidden sm:inline">Centang baris lalu kirim sekaligus, atau kirim ke semua.</span>
        </p>
        <div class="flex flex-wrap items-center gap-2">
          <button type="button"
            wire:click="sendBulkSelectedInvites"
            wire:confirm="Kirim undangan survei ke semua karyawan yang dicentang?"
            wire:loading.attr="disabled"
            wire:target="sendBulkSelectedInvites"
            @disabled(count($selectedEmployeeIds) === 0)
            class="inline-flex items-center gap-2 rounded-lg bg-primary-600 px-3 py-2 text-xs font-semibold text-white shadow-sm transition-colors hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-50">
            <span wire:loading.remove wire:target="sendBulkSelectedInvites">
              <i class="fa fa-paper-plane"></i>
              Kirim ke terpilih ({{ count($selectedEmployeeIds) }})
            </span>
            <span wire:loading wire:target="sendBulkSelectedInvites" class="inline-flex items-center gap-2">
              <i class="fa fa-spinner fa-spin"></i>
              Mengirim…
            </span>
          </button>
          <button type="button"
            wire:click="sendAllPendingInvites"
            wire:confirm="Kirim undangan ke SEMUA {{ $totalPendingEmployees }} karyawan dalam daftar ini? Proses dapat memakan waktu jika daftar panjang."
            wire:loading.attr="disabled"
            wire:target="sendAllPendingInvites"
            class="inline-flex items-center gap-2 rounded-lg border border-primary-200 bg-primary-50 px-3 py-2 text-xs font-semibold text-primary-800 shadow-sm transition-colors hover:bg-primary-100 disabled:opacity-50">
            <span wire:loading.remove wire:target="sendAllPendingInvites">
              <i class="fa fa-envelope-open-text"></i>
              Kirim ke semua
            </span>
            <span wire:loading wire:target="sendAllPendingInvites" class="inline-flex items-center gap-2">
              <i class="fa fa-spinner fa-spin"></i>
              Mengirim…
            </span>
          </button>
        </div>
      </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
      <div class="overflow-x-auto">
        <table class="w-full min-w-[44rem] text-left text-sm">
          <thead class="border-b border-slate-200 bg-slate-50">
            <tr>
              <th class="w-12 px-3 py-3 sm:px-4">
                <span class="sr-only">Pilih baris</span>
                <input type="checkbox"
                  class="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500"
                  @checked($currentPageFullySelected)
                  wire:click.prevent="toggleSelectCurrentPage"
                  wire:key="select-page-{{ $users->currentPage() }}"
                  title="Pilih / batal pilih semua di halaman ini">
              </th>
              <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 sm:px-6">Nama</th>
              <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 sm:px-6">Email</th>
              <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 sm:px-6">Departemen</th>
              <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 sm:px-6">Tiket menunggu</th>
              <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 sm:px-6">Tautan survei</th>
              <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 sm:px-6">Email</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse ($users as $user)
              @php
                $feedbackUrl = $user->feedback_token
                    ? route('feedback', ['token' => $user->feedback_token])
                    : null;
              @endphp
              <tr wire:key="pending-user-{{ $user->id }}" class="align-middle">
                <td class="px-3 py-3 sm:px-4">
                  @if ($feedbackUrl)
                    <input type="checkbox"
                      class="h-4 w-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500"
                      wire:model.live="selectedEmployeeIds"
                      value="{{ $user->id }}">
                  @else
                    <span class="inline-block w-4 text-center text-slate-300" title="Tanpa token">—</span>
                  @endif
                </td>
                <td class="px-4 py-3 font-medium text-slate-900 sm:px-6">{{ $user->name }}</td>
                <td class="px-4 py-3 text-slate-700 sm:px-6">{{ $user->email }}</td>
                <td class="px-4 py-3 text-slate-600 sm:px-6">{{ $user->department?->name ?? '—' }}</td>
                <td class="px-4 py-3 sm:px-6">
                  <span
                    class="inline-flex min-w-[2rem] items-center justify-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-900 tabular-nums">
                    {{ $user->pending_survey_count }}
                  </span>
                </td>
                <td class="px-4 py-3 sm:px-6">
                  @if ($feedbackUrl)
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                      <input type="text" readonly value="{{ $feedbackUrl }}"
                        class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-slate-50 px-2 py-1.5 font-mono text-xs text-slate-700"
                        onclick="this.select()">
                      <button type="button"
                        data-url="{{ $feedbackUrl }}"
                        class="shrink-0 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50"
                        onclick="navigator.clipboard.writeText(this.dataset.url); this.textContent = 'Disalin!'; setTimeout(() => (this.textContent = 'Salin'), 1500);">
                        Salin
                      </button>
                    </div>
                  @else
                    <span class="text-xs text-slate-400">Token belum tersedia</span>
                  @endif
                </td>
                <td class="px-4 py-3 sm:px-6">
                  @if ($feedbackUrl)
                    <button type="button"
                      wire:click="sendSurveyInvite({{ $user->id }})"
                      wire:confirm="Kirim undangan survei ke {{ $user->email }}?"
                      wire:loading.attr="disabled"
                      wire:target="sendSurveyInvite"
                      class="inline-flex items-center gap-1.5 rounded-lg border border-primary-200 bg-primary-50 px-3 py-1.5 text-xs font-semibold text-primary-800 shadow-sm transition-colors hover:bg-primary-100 disabled:opacity-50">
                      <span wire:loading.remove wire:target="sendSurveyInvite">
                        <i class="fa fa-envelope"></i>
                        Kirim ke email
                      </span>
                      <span wire:loading wire:target="sendSurveyInvite" class="inline-flex items-center gap-1">
                        <i class="fa fa-spinner fa-spin"></i>
                        Mengirim…
                      </span>
                    </button>
                  @else
                    <span class="text-xs text-slate-400">—</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="px-6 py-12 text-center text-slate-500">
                  <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-green-50 text-green-600">
                    <i class="fa fa-circle-check text-xl"></i>
                  </div>
                  Semua pengguna sudah menyelesaikan survei untuk tiket yang memenuhi syarat, atau tidak ada tiket
                  menunggu.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($users->hasPages())
        <div class="border-t border-slate-200 bg-slate-50/80 px-4 py-4 sm:px-6">
          {{ $users->links() }}
        </div>
      @endif
    </div>
  </div>
</div>
