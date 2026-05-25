<div id="login-screen" class="flex h-screen overflow-hidden bg-gray-50 text-gray-800">
  <div
    class="relative hidden items-center justify-center overflow-hidden bg-gradient-to-br from-primary-900 via-primary-700 to-primary-600 lg:flex lg:w-1/2">
    <!-- Dekorasi Latar Belakang -->
    <div
      class="absolute left-0 top-0 h-full w-full bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-20">
    </div>
    <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-white opacity-30 mix-blend-overlay blur-3xl filter">
    </div>
    <div
      class="absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-primary-500 opacity-30 mix-blend-overlay blur-3xl filter">
    </div>

    <!-- Konten Branding -->
    <div class="relative z-10 w-full max-w-lg px-12 text-white">
      <div class="mb-8 flex items-center space-x-3">
        <div class="rounded-xl bg-white p-3 text-primary-600 shadow-lg">
          <i class="fa fa-chart-pie"></i>
        </div>
        <h1 class="text-3xl font-bold tracking-tight">IT<span class="text-primary-100">Satisfaction</span></h1>
      </div>

      <h2 class="mb-6 text-4xl font-bold leading-tight">Pantau Kepuasan Pelanggan IT Support.</h2>
    </div>
  </div>

  <!-- Sisi Kanan: Form Login -->
  <div x-data="login()"
    class="relative flex w-full items-center justify-center bg-white p-8 sm:p-12 md:p-16 lg:w-1/2">
    <!-- Lingkaran Dekorasi Mobile -->
    <div
      class="absolute right-0 top-0 h-64 w-64 -translate-y-1/2 translate-x-1/2 transform rounded-full bg-primary-50 opacity-70 mix-blend-multiply blur-3xl filter lg:hidden">
    </div>
    <div
      class="absolute bottom-0 left-0 h-64 w-64 -translate-x-1/2 translate-y-1/2 transform rounded-full bg-primary-50 opacity-70 mix-blend-multiply blur-3xl filter lg:hidden">
    </div>

    <div class="relative z-10 w-full max-w-md">
      <!-- Header Form -->
      <div class="mb-10 text-center lg:text-left">
        <div class="mb-6 flex justify-center lg:hidden">
          <div class="rounded-xl bg-primary-600 p-3 text-white shadow-lg">
            <i class="fa fa-chart-pie"></i>
          </div>
        </div>
        <h2 class="mb-2 text-3xl font-bold text-gray-900">Selamat Datang!</h2>
        <p class="text-gray-500">Silakan masuk untuk mengakses panel admin.</p>
      </div>

      @error('password')
        <div
          class="mb-6 flex items-start space-x-3 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800 transition-all duration-300">
          {{-- <div x-ref="alertIcon" class="mt-0.5"></div> --}}
          <div class="text-sm font-medium">{{ $message }}</div>
        </div>
      @enderror

      @error('email')
        <div
          class="mb-6 flex items-start space-x-3 rounded-lg border border-red-200 bg-red-50 p-4 text-red-800 transition-all duration-300">
          {{-- <div x-ref="alertIcon" class="mt-0.5"></div> --}}
          <div class="text-sm font-medium">{{ $message }}</div>
        </div>
      @enderror

      <!-- Form (Alpine.js) -->
      <form wire:submit.prevent="login" class="space-y-6">
        <!-- Input Email -->
        <div>
          <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Alamat Email</label>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
              <i class="fa fa-envelope h-5 w-5 text-gray-400"></i>
            </div>
            <input type="email" id="email" name="email" wire:model="email" required
              class="block w-full rounded-lg border border-gray-300 py-2.5 pl-10 pr-3 outline-none transition-colors focus:border-primary-500 focus:ring-2 focus:ring-primary-500 sm:text-sm"
              placeholder="admin@perusahaan.com">
          </div>
        </div>

        <!-- Input Kata Sandi -->
        <div>
          <div class="mb-1.5 flex items-center justify-between">
            <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
          </div>
          <div class="relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
              <i class="fa fa-lock h-5 w-5 text-gray-400"></i>
            </div>
            <input wire:model="password" type="password" id="password" name="password" x-ref="password" required
              class="block w-full rounded-lg border border-gray-300 py-2.5 pl-10 pr-10 outline-none transition-colors focus:border-primary-500 focus:ring-2 focus:ring-primary-500 sm:text-sm"
              placeholder="••••••••">
            <button type="button" id="toggle-password" @click="togglePassword"
              class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600 focus:outline-none">
              <span x-ref="toggleIcon"><i class="fa fa-eye h-5 w-5"></i></span>
            </button>
          </div>
        </div>

        <!-- Opsi Tambahan -->
        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <input id="remember-me" name="remember-me" type="checkbox"
              class="h-4 w-4 cursor-pointer rounded border-gray-300 text-primary-600 transition-colors focus:ring-primary-500">
            <label for="remember-me" class="ml-2 block cursor-pointer text-sm text-gray-700">
              Ingat saya
            </label>
          </div>
        </div>

        <!-- Tombol Submit -->
        <div>
          <button type="submit" id="submit-btn" wire.loading
            class="flex w-full items-center justify-center rounded-lg border border-transparent bg-primary-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition-all duration-200 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-70">
            <span wire:loading>Memverifikasi...</span>
            <span wire:loading.remove>Masuk ke Dashboard</span>
            <i wire:loading.remove class="fa fa-arrow-right ml-2 h-4 w-4"></i>
            <!-- Spinner -->
            <svg wire:loading x-show="loading" class="ml-2 h-4 w-4 animate-spin text-white"
              xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
              <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4">
              </circle>
              <path class="opacity-75" fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
              </path>
            </svg>
          </button>
        </div>
      </form>

      <div class="mt-8 text-center text-sm text-gray-500">
        <p>&copy; 2026 IT Satisfaction.</p>
      </div>
    </div>
  </div>

  @push('foot_scripts')
    <script>
      function login() {
        return {
          loading: false,
          alert: {
            show: false,
            type: '',
            message: ''
          },
          togglePassword() {
            const pw = this.$refs.password;
            if (!pw) return;
            pw.type = pw.type === 'password' ? 'text' : 'password';

            const iconContainer = this.$refs.toggleIcon;
            if (iconContainer) {
              iconContainer.innerHTML = '';
              const newIcon = document.createElement('i');
              newIcon.className = pw.type === 'password' ? 'fa fa-eye' : 'fa fa-eye-slash' + ' h-5 w-5';
              iconContainer.appendChild(newIcon);
            }
          },
        };
      }
    </script>
  @endpush
</div>
