<div x-data="{ open: @entangle('showFormModal') }" class="flex-1 overflow-y-auto bg-slate-50/50 p-8">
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

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-2xl font-bold text-slate-800">Daftar karyawan</h1>
        <p class="mt-1 text-sm text-slate-600">Kelola data karyawan / end user untuk tiket dan survei.</p>
      </div>
      <button type="button" wire:click="openCreateModal"
        class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
        <i class="fa fa-plus"></i>
        Tambah karyawan
      </button>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
      <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:gap-4">
        <div class="min-w-0 flex-1">
          <label for="emp-search" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Cari</label>
          <div class="relative mt-1">
            <span class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-slate-400">
              <i class="fa fa-magnifying-glass text-sm"></i>
            </span>
            <input id="emp-search" type="search" wire:model.live.debounce.400ms="search" placeholder="Nama atau email…"
              class="block w-full rounded-lg border border-slate-200 bg-white py-2 ps-9 pe-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"
              autocomplete="off">
          </div>
        </div>
        <div class="w-full sm:w-52">
          <label for="emp-dept" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Departemen</label>
          <select id="emp-dept" wire:model.live="filterDepartment"
            class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
            <option value="">Semua</option>
            <option value="0">Belum ditetapkan</option>
            @foreach ($departments as $dept)
              <option value="{{ $dept->id }}">{{ $dept->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="w-full sm:w-36">
          <label for="emp-per-page" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Per halaman</label>
          <select id="emp-per-page" wire:model.live="perPage"
            class="mt-1 block w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20">
            @foreach ($perPageOptions as $n)
              <option value="{{ $n }}">{{ $n }}</option>
            @endforeach
          </select>
        </div>
        <div class="flex w-full gap-2 sm:w-auto">
          <button type="button" wire:click="resetFilters" wire:loading.attr="disabled"
            class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm hover:bg-slate-50 sm:flex-initial">
            <i class="fa fa-rotate-left text-xs"></i>
            Reset
          </button>
        </div>
      </div>

      <p class="mt-3 text-xs text-slate-500">
        <span wire:loading.remove wire:target="search,filterDepartment,perPage,resetFilters,sortBy">
          Menampilkan {{ $employees->firstItem() ?? 0 }}–{{ $employees->lastItem() ?? 0 }} dari {{ $employees->total() }}
          karyawan
        </span>
        <span wire:loading wire:target="search,filterDepartment,perPage,resetFilters,sortBy" class="inline-flex items-center gap-2">
          <i class="fa fa-spinner fa-spin"></i> Memuat…
        </span>
      </p>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
      <div class="overflow-x-auto" wire:loading.class="opacity-60"
        wire:target="search,filterDepartment,perPage,resetFilters,sortBy">
        <table class="w-full min-w-[56rem] text-left text-sm">
          <thead class="border-b border-slate-200 bg-slate-50">
            <tr>
              <th class="px-4 py-3 sm:px-6">
                <button type="button" wire:click="sortBy('name')"
                  class="flex items-center gap-1 text-xs font-bold uppercase tracking-wide text-slate-500 hover:text-primary-600">
                  Nama
                  @if ($sortField === 'name')
                    <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-[10px]"></i>
                  @endif
                </button>
              </th>
              <th class="px-4 py-3 sm:px-6">
                <button type="button" wire:click="sortBy('email')"
                  class="flex items-center gap-1 text-xs font-bold uppercase tracking-wide text-slate-500 hover:text-primary-600">
                  Email
                  @if ($sortField === 'email')
                    <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-[10px]"></i>
                  @endif
                </button>
              </th>
              <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 sm:px-6">Departemen</th>
              <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 sm:px-6">Tiket (sebagai user)</th>
              <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 sm:px-6">Tautan survei</th>
              <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 sm:px-6">
                <button type="button" wire:click="sortBy('created_at')"
                  class="flex items-center gap-1 hover:text-primary-600">
                  Dibuat
                  @if ($sortField === 'created_at')
                    <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-[10px]"></i>
                  @endif
                </button>
              </th>
              <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500 sm:px-6">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse ($employees as $emp)
              @php
                $surveyUrl = $emp->feedback_token ? route('feedback', ['token' => $emp->feedback_token]) : null;
              @endphp
              <tr wire:key="employee-{{ $emp->id }}" class="align-middle">
                <td class="px-4 py-3 font-medium text-slate-900 sm:px-6">{{ $emp->name }}</td>
                <td class="px-4 py-3 text-slate-700 sm:px-6">{{ $emp->email }}</td>
                <td class="px-4 py-3 text-slate-600 sm:px-6">{{ $emp->department?->name ?? '—' }}</td>
                <td class="px-4 py-3 tabular-nums text-slate-700 sm:px-6">{{ $emp->tickets_end_user_count }}</td>
                <td class="px-4 py-3 sm:px-6">
                  @if ($surveyUrl)
                    <div class="flex max-w-xs items-center gap-2">
                      <input type="text" readonly value="{{ $surveyUrl }}"
                        class="min-w-0 flex-1 rounded border border-slate-200 bg-slate-50 px-2 py-1 font-mono text-[10px] text-slate-700"
                        onclick="this.select()">
                      <button type="button" data-url="{{ $surveyUrl }}"
                        class="shrink-0 rounded border border-slate-200 bg-white px-2 py-1 text-[10px] font-semibold text-slate-700 hover:bg-slate-50"
                        onclick="navigator.clipboard.writeText(this.dataset.url); this.textContent='OK'; setTimeout(()=>this.textContent='Salin',1200)">Salin</button>
                    </div>
                  @else
                    <span class="text-xs text-slate-400">—</span>
                  @endif
                </td>
                <td class="px-4 py-3 tabular-nums text-slate-600 sm:px-6">{{ $emp->created_at?->format('d/m/Y') ?? '—' }}</td>
                <td class="px-4 py-3 text-right sm:px-6">
                  <button type="button" wire:click="openEditModal({{ $emp->id }})"
                    class="me-2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Ubah
                  </button>
                  <button type="button" wire:click="delete({{ $emp->id }})"
                    wire:confirm="Hapus karyawan ini? Tindakan tidak dapat dibatalkan."
                    class="rounded-lg border border-red-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">
                    Hapus
                  </button>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="px-6 py-12 text-center text-slate-500">Tidak ada karyawan yang cocok dengan filter.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if ($employees->hasPages())
        <div class="border-t border-slate-200 bg-slate-50/80 px-4 py-4 sm:px-6">
          {{ $employees->links() }}
        </div>
      @endif
    </div>

    <div>
      <x-modal>
        <div>
          <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-800">{{ $editingId ? 'Ubah karyawan' : 'Tambah karyawan' }}</h2>
            <button type="button" @click="open = false; $wire.closeFormModal()" class="text-slate-500 hover:text-slate-800">
              <i class="fa fa-xmark size-5"></i>
            </button>
          </div>

          <form wire:submit.prevent="save" class="mt-4 space-y-4">
            <div>
              <label for="form-name" class="block text-sm font-medium text-slate-800">Nama</label>
              <input id="form-name" type="text" wire:model="formName"
                class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20 @error('formName') border-red-500 @enderror">
              @error('formName')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
              @enderror
            </div>
            <div>
              <label for="form-email" class="block text-sm font-medium text-slate-800">Email</label>
              <input id="form-email" type="email" wire:model="formEmail"
                class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20 @error('formEmail') border-red-500 @enderror">
              @error('formEmail')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
              @enderror
              @if ($editingId)
                <p class="mt-1 text-xs text-slate-500">Email tidak dapat diubah jika karyawan masih dipakai di tiket.</p>
              @endif
            </div>
            <div>
              <label for="form-dept" class="block text-sm font-medium text-slate-800">Departemen</label>
              <select id="form-dept" wire:model="formDepartmentId"
                class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20 @error('formDepartmentId') border-red-500 @enderror">
                <option value="">— Tidak ada —</option>
                @foreach ($departments as $dept)
                  <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                @endforeach
              </select>
              @error('formDepartmentId')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
              @enderror
            </div>

            <div class="flex gap-2 pt-2">
              <button type="button" @click="open = false; $wire.closeFormModal()"
                class="flex-1 rounded-lg border border-slate-200 bg-white py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Batal
              </button>
              <button type="submit"
                class="flex-1 rounded-lg bg-primary-600 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-primary-700 disabled:opacity-60"
                wire:loading.attr="disabled" wire:target="save">
                <span wire:loading.remove wire:target="save">Simpan</span>
                <span wire:loading wire:target="save">Menyimpan…</span>
              </button>
            </div>
          </form>
        </div>
      </x-modal>
    </div>
  </div>
</div>
