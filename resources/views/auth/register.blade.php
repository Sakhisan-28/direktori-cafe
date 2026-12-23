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

    <p class="text-sm text-center text-on-surface-variant">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-primary hover:underline rounded-sm focus:outline-none focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            Masuk sekarang
        </a>
    </p>
</x-guest-layout>
