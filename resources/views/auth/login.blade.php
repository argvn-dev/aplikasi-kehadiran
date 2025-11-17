<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email or Phone -->
        <div>
            <x-input-label for="identifier" :value="__('Email atau Nomor Telepon')" />
            <x-text-input id="identifier" type="text" name="identifier" :value="old('identifier')" required autofocus
                autocomplete="username" placeholder="Masukkan email atau nomor telepon" />
            <x-input-error :messages="$errors->get('identifier')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-12 mb-6">

            <x-primary-button class="w-full text-center">Masuk</x-primary-button>
        </div>
    </form>
</x-guest-layout>
