<!DOCTYPE html>
<html lang="en">
<x-layouts::parts.head :title="$title" />

<body>

  <div class="bg-slate-50 font-sans text-slate-900" x-data="{
      activeTab: '{{ $activeBar ?? 'dashboard' }}',
      isSidebarOpen: true,
  }">
    <div class="flex h-screen overflow-hidden">
      <x-sidebar />
      <main class="flex flex-1 flex-col overflow-hidden">
        <!-- Top Navbar -->
        {{-- <x-topbar /> --}}
        {{ $slot }}
      </main>
    </div>

    @livewireScripts()
    @stack('foot_scripts')
</body>

</html>
