<!DOCTYPE html>
<html lang="en">
<x-layouts::parts.head :title="$title" />

<body>

  {{ $slot }}

  @livewireScripts()

  @stack('foot_scripts')
</body>

</html>
