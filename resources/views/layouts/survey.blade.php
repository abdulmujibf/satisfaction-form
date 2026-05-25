<!DOCTYPE html>
<html lang="id">
<x-layouts::parts.head :title="$title" />

<body class="min-h-screen bg-gradient-to-b from-red-50 via-white to-red-50/60 antialiased text-slate-900">

  {{ $slot }}

  @livewireScripts()
  @stack('foot_scripts')
</body>

</html>
