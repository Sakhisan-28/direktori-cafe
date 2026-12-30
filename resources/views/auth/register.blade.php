<x-guest-layout>
    <div class="flex flex-col gap-1 text-center">
        <h1 class="font-display text-2xl font-semibold text-on-surface text-balance">Buat Akun JogjaPaws</h1>
        <p class="text-sm text-on-surface-variant text-pretty">
            Daftar untuk menyimpan kafe pet-friendly favoritmu di Yogyakarta.
        </p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
        @csrf

        <!-- Name -->
        <div class="flex flex-col gap-1.5">
            <label for="name" class="text-xs font-semibold text-on-surface-variant">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   placeholder="Contoh: Raka Pratama"
                   class="block w-full min-h-12 px-4 py-2 rounded-md bg-surface-container-lowest text-on-surface text-sm border border-outline-variant placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors @error('name') border-error @enderror">
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <!-- Email Address -->
        <div class="flex flex-col gap-1.5">
            <label for="email" class="text-xs font-semibold text-on-surface-variant">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   placeholder="nama@email.com"
                   class="block w-full min-h-12 px-4 py-2 rounded-md bg-surface-container-lowest text-on-surface text-sm border border-outline-variant placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors @error('email') border-error @enderror">
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <!-- Password -->
        <div class="flex flex-col gap-1.5">
            <label for="password" class="text-xs font-semibold text-on-surface-variant">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   placeholder="Minimal 8 karakter"
                   class="block w-full min-h-12 px-4 py-2 rounded-md bg-surface-container-lowest text-on-surface text-sm border border-outline-variant placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors @error('password') border-error @enderror">
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <!-- Confirm Password -->
        <div class="flex flex-col gap-1.5">
            <label for="password_confirmation" class="text-xs font-semibold text-on-surface-variant">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   placeholder="Ulangi kata sandi"
                   class="block w-full min-h-12 px-4 py-2 rounded-md bg-surface-container-lowest text-on-surface text-sm border border-outline-variant placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 focus:outline-none transition-colors @error('password_confirmation') border-error @enderror">
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <button type="submit"
                class="w-full inline-flex items-center justify-center min-h-12 px-6 py-3 rounded-md bg-primary text-on-primary text-sm font-semibold hover:bg-primary-container transition-colors focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary mt-1">
            Daftar Akun
        </button>
    </form>

    <div class="flex items-center gap-3" aria-hidden="true">
        <span class="h-px flex-1 bg-outline-variant"></span>
        <span class="text-xs font-medium text-on-surface-variant">atau</span>
        <span class="h-px flex-1 bg-outline-variant"></span>
    </div>

    <a href="{{ route('auth.google') }}"
       class="w-full inline-flex items-center justify-center gap-3 min-h-12 px-6 py-3 rounded-md bg-surface-container-lowest text-on-surface text-sm font-semibold border border-outline-variant hover:bg-surface-container-low transition-colors focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
        <svg class="w-5 h-5 shrink-0" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.76h3.57c2.08-1.92 3.27-4.74 3.27-8.09z"/>
            <path fill="#34A853" d="M12 23c2.97 0 5.47-.98 7.29-2.66l-3.57-2.76c-.98.66-2.23 1.06-3.72 1.06-2.87 0-5.3-1.94-6.17-4.54H2.14v2.84A11 11 0 0 0 12 23z"/>
            <path fill="#FBBC05" d="M5.83 14.1A6.6 6.6 0 0 1 5.48 12c0-.73.13-1.44.35-2.1V7.06H2.14A11 11 0 0 0 1 12c0 1.78.43 3.45 1.14 4.94l3.69-2.84z"/>
            <path fill="#EA4335" d="M12 5.38c1.61 0 3.06.55 4.2 1.64l3.16-3.16C17.45 2.09 14.97 1 12 1A11 11 0 0 0 2.14 7.06l3.69 2.84C6.7 7.32 9.13 5.38 12 5.38z"/>
        </svg>
        Daftar dengan Google
    </a>

    <p class="text-sm text-center text-on-surface-variant">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline rounded-sm focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            Masuk sekarang
        </a>
    </p>
</x-guest-layout>
