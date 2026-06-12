<div class="flex-1 overflow-y-auto bg-slate-50/50 p-8">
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

    @if (session('import_errors'))
      <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900" role="alert">
        <p class="font-semibold">Detail kesalahan impor:</p>
        <ul class="mt-2 list-inside list-disc space-y-1">
          @foreach (session('import_errors') as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h1 class="text-2xl font-bold text-slate-800">Manajemen pengguna</h1>
        <p class="mt-1 text-sm text-slate-600">Kelola akun admin yang dapat login ke sistem.</p>
      </div>
      <div class="flex flex-wrap gap-2">
        <button type="button" wire:click="openImportModal"
          class="inline-flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition-colors hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
          <i class="fa fa-file-import"></i>
          Import
        </button>
        <button type="button" wire:click="openCreateModal"
          class="inline-flex items-center justify-center gap-2 rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
          <i class="fa fa-plus"></i>
          Tambah pengguna
        </button>
      </div>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
      <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:gap-4">
        <div class="min-w-0 flex-1">
          <label for="user-search" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Cari</label>
          <div class="relative mt-1">
            <span class="pointer-events-none absolute inset-y-0 start-0 flex items-center ps-3 text-slate-400">
              <i class="fa fa-magnifying-glass text-sm"></i>
            </span>
            <input id="user-search" type="search" wire:model.live.debounce.400ms="search"
              placeholder="Nama atau email…"
              class="block w-full rounded-lg border border-slate-200 bg-white py-2 ps-9 pe-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20"
              autocomplete="off">
          </div>
        </div>
        <div class="w-full sm:w-36">
          <label for="user-per-page" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">Per
            halaman</label>
          <select id="user-per-page" wire:model.live="perPage"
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
        <span wire:loading.remove wire:target="search,perPage,resetFilters,sortBy">
          Menampilkan {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} pengguna
        </span>
        <span wire:loading wire:target="search,perPage,resetFilters,sortBy" class="inline-flex items-center gap-2">
          <i class="fa fa-spinner fa-spin"></i> Memuat…
        </span>
      </p>
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
      <div class="overflow-x-auto" wire:loading.class="opacity-60"
        wire:target="search,perPage,resetFilters,sortBy">
        <table class="w-full min-w-[40rem] text-left text-sm">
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
              <th class="px-4 py-3 text-xs font-bold uppercase tracking-wide text-slate-500 sm:px-6">
                <button type="button" wire:click="sortBy('created_at')"
                  class="flex items-center gap-1 hover:text-primary-600">
                  Dibuat
                  @if ($sortField === 'created_at')
                    <i class="fa fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} text-[10px]"></i>
                  @endif
                </button>
              </th>
              <th class="px-4 py-3 text-right text-xs font-bold uppercase tracking-wide text-slate-500 sm:px-6">Aksi
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse ($users as $user)
              <tr wire:key="user-{{ $user->id }}" class="align-middle">
                <td class="px-4 py-3 font-medium text-slate-900 sm:px-6">
                  {{ $user->name }}
                  @if ($user->id === auth()->id())
                    <span
                      class="ms-2 inline-flex rounded-full bg-primary-100 px-2 py-0.5 text-[10px] font-semibold uppercase text-primary-700">Anda</span>
                  @endif
                </td>
                <td class="px-4 py-3 text-slate-700 sm:px-6">{{ $user->email }}</td>
                <td class="px-4 py-3 tabular-nums text-slate-600 sm:px-6">
                  {{ $user->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                <td class="px-4 py-3 text-right sm:px-6">
                  <button type="button" wire:click="openEditModal({{ $user->id }})"
                    class="me-2 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                    Ubah
                  </button>
                  @if ($user->id !== auth()->id())
                    <button type="button" wire:click="delete({{ $user->id }})"
                      wire:confirm="Hapus pengguna ini? Tindakan tidak dapat dibatalkan."
                      class="rounded-lg border border-red-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-50">
                      Hapus
                    </button>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-6 py-12 text-center text-slate-500">Tidak ada pengguna yang cocok dengan
                  filter.</td>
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

    <div x-data="{ open: @entangle('showFormModal') }">
      <x-modal>
        <div>
          <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-800">{{ $editingId ? 'Ubah pengguna' : 'Tambah pengguna' }}</h2>
            <button type="button" @click="open = false; $wire.closeFormModal()"
              class="text-slate-500 hover:text-slate-800">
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
            </div>
            <div>
              <label for="form-password" class="block text-sm font-medium text-slate-800">Password</label>
              <input id="form-password" type="password" wire:model="formPassword"
                class="mt-1 block w-full rounded-lg border border-slate-200 px-3 py-2 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-2 focus:ring-primary-500/20 @error('formPassword') border-red-500 @enderror"
                autocomplete="new-password"
                placeholder="{{ $editingId ? 'Kosongkan jika tidak diubah' : '' }}">
              @error('formPassword')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
              @enderror
              @if ($editingId)
                <p class="mt-1 text-xs text-slate-500">Biarkan kosong jika password tidak ingin diubah.</p>
              @else
                <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter.</p>
              @endif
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

    <div x-data="{ open: @entangle('showImportModal') }">
      <x-modal>
        <div>
          <div class="flex items-center justify-between">
            <h2 class="text-lg font-bold text-slate-800">Import pengguna</h2>
            <button type="button" @click="open = false; $wire.closeImportModal()"
              class="text-slate-500 hover:text-slate-800">
              <i class="fa fa-xmark size-5"></i>
            </button>
          </div>

          <p class="mt-2 text-sm text-slate-600">
            Kolom yang didukung: <strong>name</strong> (atau nama), <strong>email</strong>, <strong>password</strong>
            (opsional, default <code class="rounded bg-slate-100 px-1">password</code>).
          </p>

          <form wire:submit.prevent="importUsers" class="mt-4 space-y-4">
            <div>
              <label for="user-excel-file" class="block text-sm font-medium text-slate-800">File Excel / CSV</label>
              <div class="mt-1">
                <input type="file" id="user-excel-file" wire:model="excelFile"
                  accept=".csv,.xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel"
                  class="block w-full cursor-pointer overflow-hidden rounded-lg border bg-white text-sm text-slate-600 shadow-sm transition-colors focus:outline-none focus:ring-2 file:mr-4 file:inline-flex file:h-10 file:cursor-pointer file:items-center file:border-0 file:bg-primary-600 file:px-4 file:text-sm file:font-semibold file:text-white file:shadow-sm hover:file:bg-primary-700 @error('excelFile') border-red-500 focus:border-red-500 focus:ring-red-500/20 @else border-slate-200 focus:border-primary-500 focus:ring-primary-500/20 @enderror">
              </div>
              <div wire:loading wire:target="excelFile" class="mt-1 text-xs text-slate-500">Mengunggah…</div>
              @error('excelFile')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
              @enderror
            </div>
            <div>
              <label for="user-json-file" class="block text-sm font-medium text-slate-800">File JSON</label>
              <div class="mt-1">
                <input type="file" id="user-json-file" wire:model="jsonFile" accept=".json,application/json"
                  class="block w-full cursor-pointer overflow-hidden rounded-lg border bg-white text-sm text-slate-600 shadow-sm transition-colors focus:outline-none focus:ring-2 file:mr-4 file:inline-flex file:h-10 file:cursor-pointer file:items-center file:border-0 file:bg-primary-600 file:px-4 file:text-sm file:font-semibold file:text-white file:shadow-sm hover:file:bg-primary-700 @error('jsonFile') border-red-500 focus:border-red-500 focus:ring-red-500/20 @else border-slate-200 focus:border-primary-500 focus:ring-primary-500/20 @enderror">
              </div>
              <div wire:loading wire:target="jsonFile" class="mt-1 text-xs text-slate-500">Mengunggah…</div>
              @error('jsonFile')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
              @enderror
              <p class="mt-1 text-xs text-slate-500">Contoh: <code
                  class="rounded bg-slate-100 px-1">[{"name":"Admin","email":"a@x.com","password":"secret12"}]</code>
                atau <code class="rounded bg-slate-100 px-1">{"users":[...]}</code></p>
            </div>

            <button type="submit"
              class="flex w-full items-center justify-center rounded-lg bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-primary-700 disabled:cursor-not-allowed disabled:opacity-60"
              wire:loading.attr="disabled" wire:target="importUsers,excelFile,jsonFile">
              <span wire:loading.remove wire:target="importUsers" class="inline-flex items-center gap-2">
                <i class="fa fa-file-import"></i>
                Import
              </span>
              <span wire:loading wire:target="importUsers" class="inline-flex items-center gap-2">
                <i class="fa fa-spinner fa-spin"></i>
                Memproses…
              </span>
            </button>
          </form>
        </div>
      </x-modal>
    </div>
  </div>
</div>
