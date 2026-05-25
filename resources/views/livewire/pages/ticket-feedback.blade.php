<div class="flex-1 overflow-y-auto p-6 sm:p-8">
  <div class="mx-auto max-w-3xl">

    @if (session('status'))
      <div
        class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900 shadow-sm"
        role="status">
        {{ session('status') }}
      </div>
    @endif

    @if ($pendingCount === 0)
      <div
        class="rounded-2xl border border-red-100 bg-white/95 p-8 text-center shadow-md shadow-red-900/5 backdrop-blur-sm">
        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-red-100 text-red-600">
          <i class="fa fa-clipboard-check text-2xl"></i>
        </div>
        <h1 class="text-xl font-bold text-red-950">Tidak ada tiket untuk disurvei</h1>
        <p class="mt-2 text-sm text-slate-600">
          Saat ini tidak ada tiket yang sudah ditutup (closed) dan membutuhkan tanggapan Anda, atau semua survei sudah
          terkirim.
        </p>
        <p class="mt-4 text-xs text-slate-500">Anda dapat menutup halaman ini. Terima kasih atas waktunya.</p>
      </div>
    @else
      @php
        $ticketStatusLabels = [
            'open' => 'Terbuka',
            'on_progress' => 'Sedang dikerjakan',
            'done' => 'Selesai',
        ];
      @endphp

      <div class="mb-6 border-l-4 border-red-600 pl-4">
        <h1 class="text-2xl font-bold text-red-950">Survei kepuasan IT Support</h1>
        <p class="mt-1 text-sm text-slate-600">Mohon luangkan waktu untuk menilai penanganan tiket berikut.</p>
      </div>

      @if ($this->initialTotal > 0)
        <div class="mb-6 rounded-xl border border-red-100 bg-white/80 px-4 py-3 shadow-sm">
          <div class="mb-2 flex items-center justify-between text-xs font-semibold text-red-900/80">
            <span>Progress</span>
            <span>Tiket {{ $currentStep }} dari {{ $this->initialTotal }}</span>
          </div>
          <div class="h-2 overflow-hidden rounded-full bg-red-100">
            <div
              class="h-full rounded-full bg-gradient-to-r from-red-600 to-red-500 transition-all duration-300"
              style="width: {{ $this->initialTotal > 0 ? (($this->initialTotal - $pendingCount) / $this->initialTotal) * 100 : 0 }}%">
            </div>
          </div>
        </div>
      @endif

      <div class="overflow-hidden rounded-2xl border border-red-100 bg-white shadow-lg shadow-red-900/10">
        <div class="border-b border-red-100 bg-gradient-to-br from-red-50 to-white px-6 py-5">
          <dl class="space-y-3 text-sm">
            <div class="flex flex-wrap gap-x-2 gap-y-1">
              <dt class="font-semibold text-red-900/70">Nomor tiket IT Support</dt>
              <dd class="font-mono font-bold text-red-700">{{ $currentTicket->ticket_number }}</dd>
            </div>
            <div class="flex flex-wrap gap-x-2 gap-y-1">
              <dt class="font-semibold text-red-900/70">Status</dt>
              <dd class="font-medium text-slate-800">
                {{ $ticketStatusLabels[$currentTicket->ticket_status] ?? $currentTicket->ticket_status }}</dd>
            </div>
            <div>
              <dt class="font-semibold text-red-900/70">Ringkasan permintaan</dt>
              <dd class="mt-0.5 font-medium leading-relaxed text-slate-800">{{ $currentTicket->summary }}</dd>
            </div>
            <div class="flex flex-wrap gap-x-2 gap-y-1">
              <dt class="font-semibold text-red-900/70">Tanggal tutup</dt>
              <dd class="tabular-nums text-slate-800">
                {{ $currentTicket->closed_date?->timezone('Asia/Jakarta')->format('Y-m-d H:i:s') ?? '—' }}
                <span class="text-slate-500">WIB</span>
              </dd>
            </div>
          </dl>
        </div>

        <form wire:submit.prevent="submit" class="px-6 py-6">
          @error('form')
            <div class="mb-4 rounded-lg border border-red-300 bg-red-50 px-3 py-2 text-sm text-red-900">{{ $message }}
            </div>
          @enderror

          <fieldset class="mb-8 space-y-2">
            <legend class="text-sm font-semibold text-slate-800">
              Apakah product/service yang diberikan sesuai dengan yang diminta?
              <span class="text-red-600" aria-hidden="true">*</span>
            </legend>
            <p class="sr-only">Wajib. Pilih 1 sampai 4 bintang.</p>
            <div class="flex flex-wrap items-center gap-1 sm:gap-2" role="group" aria-label="Rating kesesuaian">
              @foreach (range(1, 4) as $value)
                <button type="button" wire:click="$set('request_match_rating', {{ $value }})"
                  class="rounded-lg p-1 transition-transform hover:scale-110 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                  aria-pressed="{{ (int) $request_match_rating === $value ? 'true' : 'false' }}"
                  aria-label="Beri nilai {{ $value }} dari 4">
                  <i
                    class="fa fa-star text-2xl sm:text-3xl {{ ($request_match_rating ?? 0) >= $value ? 'text-red-500' : 'text-red-200' }}"></i>
                </button>
              @endforeach
            </div>
            @error('request_match_rating')
              <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
          </fieldset>

          <fieldset class="mb-8 space-y-2">
            <legend class="text-sm font-semibold text-slate-800">
              Apakah product/service yang diberikan tepat pada waktunya?
              <span class="text-red-600" aria-hidden="true">*</span>
            </legend>
            <p class="sr-only">Wajib. Pilih 1 sampai 4 bintang.</p>
            <div class="flex flex-wrap items-center gap-1 sm:gap-2" role="group" aria-label="Rating ketepatan waktu">
              @foreach (range(1, 4) as $value)
                <button type="button" wire:click="$set('on_time_rating', {{ $value }})"
                  class="rounded-lg p-1 transition-transform hover:scale-110 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                  aria-pressed="{{ (int) $on_time_rating === $value ? 'true' : 'false' }}"
                  aria-label="Beri nilai {{ $value }} dari 4">
                  <i
                    class="fa fa-star text-2xl sm:text-3xl {{ ($on_time_rating ?? 0) >= $value ? 'text-red-500' : 'text-red-200' }}"></i>
                </button>
              @endforeach
            </div>
            @error('on_time_rating')
              <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
          </fieldset>

          <fieldset class="mb-8 space-y-2">
            <legend class="text-sm font-semibold text-slate-800">
              Apakah Anda puas dengan product/service yang diberikan secara menyeluruh?
              <span class="text-red-600" aria-hidden="true">*</span>
            </legend>
            <p class="sr-only">Wajib. Pilih 1 sampai 4 bintang.</p>
            <div class="flex flex-wrap items-center gap-1 sm:gap-2" role="group" aria-label="Rating kepuasan menyeluruh">
              @foreach (range(1, 4) as $value)
                <button type="button" wire:click="$set('satisfaction_rating', {{ $value }})"
                  class="rounded-lg p-1 transition-transform hover:scale-110 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                  aria-pressed="{{ (int) $satisfaction_rating === $value ? 'true' : 'false' }}"
                  aria-label="Beri nilai {{ $value }} dari 4">
                  <i
                    class="fa fa-star text-2xl sm:text-3xl {{ ($satisfaction_rating ?? 0) >= $value ? 'text-red-500' : 'text-red-200' }}"></i>
                </button>
              @endforeach
            </div>
            @error('satisfaction_rating')
              <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror
          </fieldset>

          <div class="mb-8">
            <label for="feedback-extra" class="block text-sm font-semibold text-slate-800">
              Ada masukan lain yang ingin Anda berikan?
              <span class="font-normal text-slate-500">(opsional)</span>
            </label>
            <textarea id="feedback-extra" wire:model="feedback" rows="3" maxlength="2000"
              placeholder="Masukan tambahan…"
              class="mt-2 block w-full rounded-lg border border-red-100 bg-white px-3 py-2 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500/25"></textarea>
            @error('feedback')
              <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <button type="submit"
            class="flex w-full items-center justify-center gap-2 rounded-xl bg-red-600 px-4 py-3 text-sm font-semibold text-white shadow-md shadow-red-900/20 transition-colors hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 disabled:opacity-60"
            wire:loading.attr="disabled" wire:target="submit">
            <span wire:loading.remove wire:target="submit">Kirim tanggapan</span>
            <span wire:loading wire:target="submit" class="inline-flex items-center gap-2">
              <i class="fa fa-spinner fa-spin"></i>
              Mengirim…
            </span>
          </button>

          @if ($pendingCount > 1)
            <p class="mt-3 text-center text-xs text-slate-500">Setelah mengirim, Anda akan melihat formulir untuk tiket
              berikutnya di daftar Anda.</p>
          @endif
        </form>
      </div>
    @endif
  </div>
</div>
