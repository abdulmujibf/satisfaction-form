<!-- Sidebar Navigation -->
<aside x-data="{ isSidebarOpen: true }" :class="isSidebarOpen ? 'w-64' : 'w-20'"
  class="flex shrink-0 flex-col border-r border-slate-200 bg-white transition-all duration-300 ease-in-out">
  <div class="flex items-center gap-3 border-b border-slate-50 p-6">
    <div
      class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-primary-600 text-white shadow-lg shadow-primary-900/15">
      <i class="fa fa-ticket"></i>
    </div>
    <span x-show="isSidebarOpen" x-transition class="text-xl font-bold tracking-tight text-slate-800">ITSupport</span>
  </div>

  <nav class="flex-1 space-y-1 overflow-y-auto overflow-x-hidden p-4">
    <template
      x-for="item in [
                { id: 'dashboard', label: 'Dashboard', icon: 'fa-chart-line', href: '{{ route('dashboard') }}' },
                { id: 'tickets', label: 'List Tiket', icon: 'fa-ticket', href: '{{ route('tickets') }}' },
                { id: 'satisfaction_pending', label: 'Belum Isi Survei', icon: 'fa-user-clock', href: '{{ route('satisfaction.pending-users') }}' },
                { id: 'users', label: 'Daftar Karyawan', icon: 'fa-users', href: '{{ route('employees') }}' },
                { id: 'admin_users', label: 'Manajemen Pengguna', icon: 'fa-user-shield', href: '{{ route('users') }}' },
                { id: 'email_logs', label: 'Log Email', icon: 'fa-envelope-open-text', href: '{{ route('email-logs') }}' },
                { id: 'settings', label: 'Pengaturan', icon: 'fa-gear', href: '{{ route('settings') }}' }
            ]"
      :key="item.id">
      <a :href="item.href"
        :class="activeTab === item.id ? 'bg-primary-50 text-primary-600' : 'text-slate-500 hover:bg-slate-50 hover:text-slate-800'"
        class="group flex w-full items-center gap-3 rounded-lg px-3 py-2.5 transition-all duration-200">
        <i :class="item.icon" class="fa h-5 w-5 shrink-0"
          :class="activeTab === item.id ? 'text-primary-600' : 'text-slate-400 group-hover:text-slate-600'"></i>
        <span x-show="isSidebarOpen" x-transition class="text-sm font-medium" x-text="item.label"></span>
        <div x-show="activeTab === item.id && isSidebarOpen" class="ml-auto h-1.5 w-1.5 rounded-full bg-primary-600">
        </div>
      </a>
    </template>
  </nav>

  <div class="border-t border-slate-100 p-4">
    <div :class="isSidebarOpen ? 'justify-between' : 'justify-center'"
      class="flex w-full items-center rounded-lg p-1.5 transition-colors">
      <div x-show="isSidebarOpen" class="flex items-center gap-3">
        <div
          class="flex h-9 w-9 items-center justify-center overflow-hidden rounded-full border border-slate-300 bg-slate-200 text-slate-600">
          <i class="fa fa-user h-5 w-5"></i>
        </div>
        <div class="hidden text-right sm:block">
          <p class="text-xs font-bold leading-tight text-slate-800">{{ Auth::user()->name }}</p>
        </div>
      </div>
      <div>
        <button @click="window.location.href = '{{ route('logout') }}'" title="Logout" class="cursor-pointer">
          <i class="fa fa-arrow-right-from-bracket size-5 text-red-700"></i>
        </button>
      </div>
    </div>

    <button @click="isSidebarOpen = !isSidebarOpen"
      class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-slate-500 transition-all hover:bg-slate-50 hover:text-slate-800">
      <div :class="!isSidebarOpen ? 'rotate-180' : ''" class="transition-transform duration-300">
        <i class="fa fa-ellipsis-vertical h-4.5 w-4.5"></i>
      </div>
      <span x-show="isSidebarOpen" x-transition class="text-sm font-medium">Sembunyikan Menu</span>
    </button>
  </div>
</aside>
