<div class="flex-1 overflow-y-auto bg-slate-50/50 p-6 sm:p-8">
  <div class="mx-auto max-w-3xl space-y-6">

    <div>
      <h1 class="text-2xl font-bold text-slate-800">Pengaturan</h1>
      <p class="mt-1 text-sm text-slate-500">Konfigurasi pengiriman email untuk undangan survei kepuasan.</p>
    </div>

    {{-- Save status --}}
    @if ($saveStatus === 'success')
      <div class="flex items-center gap-2 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800">
        <i class="fa fa-circle-check"></i>
        Pengaturan berhasil disimpan.
      </div>
    @elseif ($saveStatus === 'error')
      <div class="flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
        <i class="fa fa-circle-xmark"></i>
        Gagal menyimpan pengaturan. Silakan coba lagi.
      </div>
    @endif

    {{-- ── Email Configuration ── --}}
    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
      <div class="border-b border-slate-100 px-6 py-4">
        <div class="flex items-center gap-2">
          <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-600">
            <i class="fa fa-envelope text-sm"></i>
          </div>
          <div>
            <h2 class="text-sm font-semibold text-slate-800">Konfigurasi Email (SMTP)</h2>
            <p class="text-xs text-slate-500">Pengaturan server untuk pengiriman email undangan survei.</p>
          </div>
        </div>
      </div>

      <form wire:submit="save" class="divide-y divide-slate-100">
        <div class="grid grid-cols-1 gap-4 px-6 py-5 sm:grid-cols-2">

          {{-- Mailer --}}
          <div class="sm:col-span-2">
            <label class="mb-1.5 block text-xs font-semibold text-slate-600">Mailer / Transport</label>
            <select wire:model="mailMailer"
              class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100">
              <option value="smtp">SMTP</option>
              <option value="log">Log (untuk testing lokal)</option>
            </select>
          </div>

          {{-- Host --}}
          <div>
            <label class="mb-1.5 block text-xs font-semibold text-slate-600">SMTP Host</label>
            <input wire:model="mailHost" type="text" placeholder="smtp.gmail.com"
              class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm placeholder:text-slate-300 focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100" />
          </div>

          {{-- Port --}}
          <div>
            <label class="mb-1.5 block text-xs font-semibold text-slate-600">Port</label>
            <input wire:model="mailPort" type="number" placeholder="587"
              class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm placeholder:text-slate-300 focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100" />
          </div>

          {{-- Scheme / Encryption --}}
          <div>
            <label class="mb-1.5 block text-xs font-semibold text-slate-600">Enkripsi</label>
            <select wire:model="mailScheme"
              class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100">
              <option value="">Tidak ada</option>
              <option value="tls">TLS (STARTTLS)</option>
              <option value="ssl">SSL</option>
            </select>
          </div>

          {{-- Username --}}
          <div>
            <label class="mb-1.5 block text-xs font-semibold text-slate-600">Username</label>
            <input wire:model="mailUsername" type="text" placeholder="user@domain.com"
              class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm placeholder:text-slate-300 focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100" />
          </div>

          {{-- Password --}}
          <div x-data="{ show: false }" class="sm:col-span-2">
            <label class="mb-1.5 block text-xs font-semibold text-slate-600">Password / App Password</label>
            <div class="relative">
              <input wire:model="mailPassword" :type="show ? 'text' : 'password'" placeholder="••••••••••••"
                class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 pr-10 text-sm text-slate-800 shadow-sm placeholder:text-slate-300 focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100" />
              <button type="button" @click="show = !show"
                class="absolute inset-y-0 right-3 flex items-center text-slate-400 hover:text-slate-600">
                <i class="fa" :class="show ? 'fa-eye-slash' : 'fa-eye'" style="font-size:13px;"></i>
              </button>
            </div>
          </div>

          {{-- From Address --}}
          <div>
            <label class="mb-1.5 block text-xs font-semibold text-slate-600">Alamat Pengirim (From)</label>
            <input wire:model="mailFromAddress" type="email" placeholder="noreply@domain.com"
              class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm placeholder:text-slate-300 focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100" />
          </div>

          {{-- From Name --}}
          <div>
            <label class="mb-1.5 block text-xs font-semibold text-slate-600">Nama Pengirim (From Name)</label>
            <input wire:model="mailFromName" type="text" placeholder="IT Support"
              class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm placeholder:text-slate-300 focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100" />
          </div>
        </div>

        <div class="flex justify-end px-6 py-4">
          <button type="submit"
            wire:loading.attr="disabled"
            wire:target="save"
            class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-5 py-2 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-red-700 disabled:opacity-60">
            <span wire:loading.remove wire:target="save">
              <i class="fa fa-floppy-disk"></i>
              Simpan Pengaturan
            </span>
            <span wire:loading wire:target="save" class="inline-flex items-center gap-2">
              <i class="fa fa-spinner fa-spin"></i>
              Menyimpan…
            </span>
          </button>
        </div>
      </form>
    </div>

    {{-- ── Test Send Email ── --}}
    <div class="rounded-xl border border-slate-200 bg-white shadow-sm">
      <div class="border-b border-slate-100 px-6 py-4">
        <div class="flex items-center gap-2">
          <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-red-50 text-red-600">
            <i class="fa fa-paper-plane text-sm"></i>
          </div>
          <div>
            <h2 class="text-sm font-semibold text-slate-800">Uji Coba Pengiriman Email</h2>
            <p class="text-xs text-slate-500">Kirim email percobaan untuk memverifikasi konfigurasi SMTP di atas.</p>
          </div>
        </div>
      </div>

      <div class="px-6 py-5">

        {{-- Test result --}}
        @if ($testStatus === 'success')
          <div class="mb-4 flex items-start gap-2 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            <i class="fa fa-circle-check mt-0.5"></i>
            <span>{{ $testMessage }}</span>
          </div>
        @elseif ($testStatus === 'error')
          <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
            <p class="text-sm font-medium text-red-800">Gagal mengirim email.</p>
            <p class="mt-1 font-mono text-xs text-red-700 break-all">{{ $testMessage }}</p>
          </div>
        @endif

        <div class="flex gap-3">
          <div class="flex-1">
            <label class="mb-1.5 block text-xs font-semibold text-slate-600">Kirim ke alamat email</label>
            <input wire:model="testEmailTo" type="email" placeholder="nama@domain.com"
              class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm placeholder:text-slate-300 focus:border-red-400 focus:outline-none focus:ring-2 focus:ring-red-100" />
            @error('testEmailTo')
              <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
          </div>
          <div class="flex items-end">
            <button type="button"
              wire:click="sendTestEmail"
              wire:loading.attr="disabled"
              wire:target="sendTestEmail"
              class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition-colors hover:bg-slate-50 disabled:opacity-60">
              <span wire:loading.remove wire:target="sendTestEmail">
                <i class="fa fa-paper-plane"></i>
                Kirim Test
              </span>
              <span wire:loading wire:target="sendTestEmail" class="inline-flex items-center gap-2">
                <i class="fa fa-spinner fa-spin"></i>
                Mengirim…
              </span>
            </button>
          </div>
        </div>

        <p class="mt-3 text-xs text-slate-400">
          Pastikan pengaturan sudah disimpan terlebih dahulu sebelum mengirim email uji coba.
        </p>
      </div>
    </div>

  </div>
</div>
