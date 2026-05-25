@props([
    '' => '',
    'clickAway' => false,
])

<div x-show="open" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog"
  aria-modal="true">
  <div class="flex min-h-screen items-center justify-center px-4 pb-20 pt-4 text-center sm:block sm:p-0">

    <!-- Overlay Backdrop -->
    <div x-show="open" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
      x-transition:enter-end="opacity-75" x-transition:leave="ease-in duration-200"
      x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
      {{ $clickAway ? '@click="open = false"' : '' }}
      class="fixed inset-0 -z-10 bg-gray-900 opacity-75 transition-opacity" aria-hidden="true"></div>

    <!-- Spacer untuk memusatkan modal di layar -->
    <span class="hidden sm:inline-block sm:h-screen sm:align-middle" aria-hidden="true">&#8203;</span>

    <!-- Konten Modal -->
    <div x-show="open" x-transition:enter="ease-out duration-300"
      x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
      x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200"
      x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
      x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
      @keydown.escape.window="open = false" {{ $clickAway ? '@click.away="open = false"' : '' }}
      class="inline-block transform overflow-hidden rounded-2xl border border-gray-200 bg-white text-left align-bottom shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-lg sm:align-middle">
      <div class="bg-white px-6 pb-4 pt-6 sm:p-8 sm:pb-6">
        {{ $slot }}
      </div>
    </div>
  </div>
</div>
