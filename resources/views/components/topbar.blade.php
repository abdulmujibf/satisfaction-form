<header x-data="{

}"
  class="flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-8">
  <div class="flex max-w-md flex-1 items-center">
    <div class="relative w-full">
      <i class="fa fa-search h-4.5 w-4.5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
      <input type="text" placeholder="Cari laporan atau umpan balik..."
        class="w-full rounded-full border-none bg-slate-100 py-2 pl-10 pr-4 text-sm outline-none transition-all focus:bg-white focus:ring-2 focus:ring-primary-500" />
    </div>
  </div>

  <div class="flex items-center gap-4">
    <button class="relative rounded-full p-2 text-slate-500 transition-colors hover:bg-slate-100">
      <i class="fa fa-bell h-5 w-5"></i>
      <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full border-2 border-white bg-red-500"></span>
    </button>
    <div class="mx-2 h-8 w-px bg-slate-200"></div>
    <div class="flex cursor-pointer items-center gap-3 rounded-lg p-1.5 transition-colors hover:bg-slate-100">
      <div class="hidden text-right sm:block">
        <p class="text-xs font-bold leading-tight text-slate-800">{{ Auth::user()->name }}</p>
      </div>
      <div
        class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-full border border-slate-300 bg-slate-200 text-slate-600">
        <i class="fa fa-user h-5 w-5"></i>
      </div>
    </div>
  </div>

  <div x-show="">

  </div>
</header>
