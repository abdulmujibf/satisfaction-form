<div class="flex-1 overflow-y-auto bg-slate-50/50 p-6 sm:p-8">
  <div class="mx-auto max-w-5xl space-y-6">

    <div>
      <h1 class="text-2xl font-bold text-slate-800">Log Email</h1>
      <p class="mt-1 text-sm text-slate-500">Riwayat pengiriman email undangan survei kepada karyawan.</p>
    </div>

    {{-- Stat cards --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
      <div class="rounded-xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
        <p class="text-xs font-medium text-slate-500">Total Terkirim</p>
        <p class="mt-1 text-2xl font-bold text-green-600">{{ $totalSent }}</p>
      </div>
      <div class="rounded-xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
        <p class="text-xs font-medium text-slate-500">Total Gagal</p>
        <p class="mt-1 text-2xl font-bold text-red-600">{{ $totalFailed }}</p>
      </div>
    </div>

    {{-- Filter --}}
    <div class="flex flex-wrap gap-3">
      <div>
        <select wire:model.live="filterStatus"
          class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 shadow-sm focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100">
          <option value="">Semua Status</option>
          <option value="sent">Terkirim</option>
          <option value="failed">Gagal</option>
        </select>
      </div>
      <div>
        <select wire:model.live="filterType"
          class="rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 shadow-sm focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100">
          <option value="">Semua Tipe</option>
          <option value="survey_invitation">Undangan Survei</option>
          <option value="test">Test</option>
        </select>
      </div>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
          <thead class="bg-slate-50">
            <tr>
              <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Waktu</th>
              <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Penerima</th>
              <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tipe</th>
              <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Dipicu oleh</th>
              <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
              <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tiket Pending</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse ($logs as $log)
              <tr x-data="{ open: false }" class="hover:bg-slate-50/60">
                <td class="whitespace-nowrap px-4 py-3 text-slate-600">
                  {{ $log->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }}
                </td>
                <td class="px-4 py-3">
                  <p class="font-medium text-slate-800">{{ $log->recipient_name ?? '—' }}</p>
                  <p class="text-xs text-slate-400">{{ $log->recipient_email }}</p>
                </td>
                <td class="whitespace-nowrap px-4 py-3">
                  @if ($log->type === 'survey_invitation')
                    <span class="inline-flex items-center gap-1 rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700">
                      <i class="fa fa-envelope text-[10px]"></i> Undangan Survei
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1 rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">
                      <i class="fa fa-flask text-[10px]"></i> Test
                    </span>
                  @endif
                </td>
                <td class="whitespace-nowrap px-4 py-3">
                  @if ($log->triggered_by === 'scheduler')
                    <span class="inline-flex items-center gap-1 text-xs text-slate-500">
                      <i class="fa fa-clock"></i> Scheduler
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1 text-xs text-slate-500">
                      <i class="fa fa-user"></i> Manual
                    </span>
                  @endif
                </td>
                <td class="whitespace-nowrap px-4 py-3">
                  @if ($log->status === 'sent')
                    <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-semibold text-green-700">
                      <i class="fa fa-circle-check text-[10px]"></i> Terkirim
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-semibold text-red-700">
                      <i class="fa fa-circle-xmark text-[10px]"></i> Gagal
                    </span>
                  @endif

                  {{-- Error detail toggle --}}
                  @if ($log->status === 'failed' && $log->error)
                    <button type="button" @click="open = !open"
                      class="ml-1 text-xs text-red-500 underline decoration-dotted hover:text-red-700">
                      detail
                    </button>
                    <p x-show="open" x-collapse
                      class="mt-1 max-w-xs break-all font-mono text-xs text-red-700">
                      {{ $log->error }}
                    </p>
                  @endif
                </td>
                <td class="px-4 py-3 text-slate-600">
                  {{ $log->pending_ticket_count ?? '—' }}
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-10 text-center text-sm text-slate-400">
                  <i class="fa fa-inbox mb-2 block text-2xl"></i>
                  Belum ada log email.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if ($logs->hasPages())
        <div class="border-t border-slate-100 px-4 py-3">
          {{ $logs->links() }}
        </div>
      @endif
    </div>

  </div>
</div>
