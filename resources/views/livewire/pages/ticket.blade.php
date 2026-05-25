<div x-data="{
    open: @entangle('showImportModal')
}" class="flex-1 overflow-y-auto bg-slate-50/50 p-8">
  <div class="mx-auto max-w-7xl">

    @if (session('status'))
      <div
        class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800"
        role="status">
        {{ session('status') }}
      </div>
    @endif

    <div class="space-y-6">
      <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 class="text-2xl font-bold text-slate-800">Daftar Tiket</h1>
        <div class="flex shrink-0 flex-wrap items-center gap-2">
          <button type="button"
            class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
            wire:click="exportTickets" wire:loading.attr="disabled" wire:target="exportTickets">
            <span wire:loading.remove wire:target="exportTickets" class="inline-flex items-center gap-2">
              <i class="fa fa-file-export"></i>
              Ekspor Excel
            </span>
            <span wire:loading wire:target="exportTickets" class="inline-flex items-center gap-2">
              <i class="fa fa-spinner fa-spin"></i>
              Mengekspor…
            </span>
          </button>
          <button type="button"
            class="rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
            wire:click="$set('showImportModal', true)">
            <i class="fa fa-file-import me-1 size-5"></i>
            Import Tiket
          </button>
        </div>
      </div>

      <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:gap-4">
          <div class="min-w-0 flex-1">
            <label for="ticket-search" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Cari</label>
            <div class="relative mt-1">
              <span class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-slate-400">
                <i class="fa fa-magnifying-glass text-sm"></i>
              </span>
              <input id="ticket-search" type="search" wire:model.live.debounce.400ms="search"
                placeholder="Nomor tiket, ringkasan, kategori, user, assignee…"
                class="block w-full rounded-lg border border-slate-200 bg-white py-2 ps-9 pe-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"
                autocomplete="off">
            </div>
          </div>
          <div class="w-full sm:w-40 lg:w-36">
            <label for="ticket-per-page" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Per halaman</label>
            <select id="ticket-per-page" wire:model.live="perPage"
              class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
              @foreach ($perPageOptions as $n)
                <option value="{{ $n }}">{{ $n }}</option>
              @endforeach
            </select>
          </div>
          <div class="flex w-full gap-2 sm:w-auto lg:pb-0">
            <button type="button" wire:click="resetFilters" wire:loading.attr="disabled"
              class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-primary-500/30 sm:flex-initial">
              <i class="fa fa-rotate-left text-xs"></i>
              Reset filter
            </button>
          </div>
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
          <div>
            <label for="filter-status" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Status</label>
            <select id="filter-status" wire:model.live="filterStatus"
              class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
              <option value="">Semua</option>
              <option value="open">Terbuka</option>
              <option value="in_progress">Sedang dikerjakan</option>
              <option value="closed">Ditutup</option>
            </select>
          </div>
          <div>
            <label for="filter-ticket-status" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Status tiket</label>
            <select id="filter-ticket-status" wire:model.live="filterTicketStatus"
              class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
              <option value="">Semua</option>
              <option value="open">Open</option>
              <option value="on_progress">On progress</option>
              <option value="done">Done</option>
            </select>
          </div>
          <div>
            <label for="filter-category" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Kategori</label>
            <select id="filter-category" wire:model.live="filterCategory"
              class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
              <option value="">Semua</option>
              @foreach ($categoryOptions as $cat)
                <option value="{{ $cat }}">{{ $cat }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="filter-priority" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Prioritas</label>
            <select id="filter-priority" wire:model.live="filterPriority"
              class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
              <option value="">Semua</option>
              @foreach ($priorityOptions as $p)
                <option value="{{ $p }}">{{ $p }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label for="filter-date-from" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Dari tanggal</label>
            <input id="filter-date-from" type="date" wire:model.live="dateFrom"
              class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
          </div>
          <div>
            <label for="filter-date-to" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Sampai tanggal</label>
            <input id="filter-date-to" type="date" wire:model.live="dateTo"
              class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
          </div>
        </div>

        <p class="mt-3 text-xs text-slate-500">
          <span wire:loading.remove wire:target="search,filterStatus,filterTicketStatus,filterCategory,filterPriority,dateFrom,dateTo,perPage,resetFilters">
            Menampilkan
            <span class="font-semibold text-slate-700">{{ $tickets->firstItem() ?? 0 }}</span>
            –
            <span class="font-semibold text-slate-700">{{ $tickets->lastItem() ?? 0 }}</span>
            dari
            <span class="font-semibold text-slate-700">{{ $tickets->total() }}</span>
            tiket
          </span>
          <span wire:loading wire:target="search,filterStatus,filterTicketStatus,filterCategory,filterPriority,dateFrom,dateTo,perPage,resetFilters"
            class="inline-flex items-center gap-2">
            <i class="fa fa-spinner fa-spin"></i>
            Memuat…
          </span>
        </p>
      </div>

      <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto" wire:loading.class="opacity-60" wire:target="search,filterStatus,filterTicketStatus,filterCategory,filterPriority,dateFrom,dateTo,perPage,resetFilters">
          <table class="w-full min-w-[56rem] table-fixed text-left">
            <colgroup>
              <col class="w-[11%]" />
              <col class="w-[34%]" />
              <col class="w-[18%]" />
              <col class="w-[13%]" />
              <col class="w-[14%]" />
              <col class="w-[10%]" />
            </colgroup>
            <thead class="border-b border-slate-200 bg-slate-50">
              <tr>
                <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                  ID Tiket</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                  Summary</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                  User</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                  Categories</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                  Assignee</th>
                <th scope="col" class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">
                  Created Date</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
              @if ($tickets->isNotEmpty())
                @foreach ($tickets as $ticket)
                  <tr wire:key="ticket-{{ $ticket->id }}" class="align-top">
                    <td class="px-4 py-3 font-mono text-xs font-bold tabular-nums text-primary-600">
                      <span class="line-clamp-2 break-all">{{ $ticket->ticket_number }}</span>
                    </td>
                    <td class="max-w-0 px-4 py-3">
                      <p class="line-clamp-2 font-medium leading-snug text-slate-800" title="{{ $ticket->summary }}">
                        {{ $ticket->summary }}</p>
                    </td>
                    <td class="max-w-0 px-4 py-3">
                      <span class="block truncate text-slate-800" title="{{ $ticket->endUser?->email }}">
                        {{ $ticket->endUser?->email ?? '—' }}</span>
                    </td>
                    <td class="max-w-0 px-4 py-3">
                      <span class="line-clamp-2 text-slate-700" title="{{ $ticket->category }}">{{ $ticket->category }}</span>
                    </td>
                    <td class="max-w-0 px-4 py-3">
                      <span class="block truncate text-slate-700" title="{{ $ticket->assignee?->name }}">
                        {{ $ticket->assignee?->name ?? '—' }}</span>
                    </td>
                    <td class="whitespace-nowrap px-4 py-3 tabular-nums text-slate-600">
                      {{ $ticket->created_date?->format('d-m-Y H:i') ?? '—' }}</td>
                  </tr>
                @endforeach
              @else
                <tr>
                  <td colspan="6" class="px-4 py-8 text-center text-slate-500">Tidak ada data</td>
                </tr>
              @endif
            </tbody>
          </table>
        </div>
        @if ($tickets->hasPages())
          <div class="border-t border-slate-200 bg-slate-50/80 px-4 py-4 sm:px-6">
            {{ $tickets->links() }}
          </div>
        @endif
      </div>
    </div>

    <div>
      <x-modal>
        <div>
          <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-800">Import Tiket</h2>
            <button type="button" @click="open = false">
              <i class="fa fa-xmark size-5"></i>
            </button>
          </div>

          <div class="mt-4">
            <form wire:submit.prevent="importTickets">
              <div class="space-y-4">
                <div>
                  <label for="excel_file" class="block text-sm font-medium text-slate-800">File Excel</label>
                  <div class="mt-1">
                    <input type="file" id="excel_file" wire:model="excelFile" accept=".csv,.xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel"
                      class="block w-full cursor-pointer overflow-hidden rounded-lg border bg-white text-sm text-slate-600 shadow-sm transition-colors focus:outline-none focus:ring-2 file:mr-4 file:inline-flex file:h-10 file:cursor-pointer file:items-center file:border-0 file:bg-primary-600 file:px-4 file:text-sm file:font-semibold file:text-white file:shadow-sm hover:file:bg-primary-700 @error('excelFile') border-red-500 focus:border-red-500 focus:ring-red-500/20 @else border-slate-200 focus:border-primary-500 focus:ring-primary-500/20 @enderror">
                  </div>
                  <div wire:loading wire:target="excelFile" class="mt-1 text-xs text-slate-500">Mengunggah…</div>
                  @error('excelFile')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                  @enderror
                </div>
                <div>
                  <label for="json_file" class="block text-sm font-medium text-slate-800">File JSON</label>
                  <div class="mt-1">
                    <input type="file" id="json_file" wire:model="jsonFile" accept=".json,application/json"
                      class="block w-full cursor-pointer overflow-hidden rounded-lg border bg-white text-sm text-slate-600 shadow-sm transition-colors focus:outline-none focus:ring-2 file:mr-4 file:inline-flex file:h-10 file:cursor-pointer file:items-center file:border-0 file:bg-primary-600 file:px-4 file:text-sm file:font-semibold file:text-white file:shadow-sm hover:file:bg-primary-700 @error('jsonFile') border-red-500 focus:border-red-500 focus:ring-red-500/20 @else border-slate-200 focus:border-primary-500 focus:ring-primary-500/20 @enderror">
                  </div>
                  <div wire:loading wire:target="jsonFile" class="mt-1 text-xs text-slate-500">Mengunggah…</div>
                  @error('jsonFile')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                  @enderror
                </div>
              </div>

              <div>
                <button type="submit"
                  class="mt-4 flex w-full items-center justify-center rounded-lg border border-transparent bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                  wire:loading.attr="disabled" wire:target="importTickets,excelFile,jsonFile">
                  <span wire:loading.remove wire:target="importTickets" class="inline-flex items-center">
                    <i class="fa fa-file-import me-1 size-5"></i>
                    Import
                  </span>
                  <span wire:loading wire:target="importTickets" class="inline-flex items-center">
                    <i class="fa fa-spinner fa-spin me-2"></i>
                    Memproses…
                  </span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </x-modal>
    </div>

  </div>
</div>
