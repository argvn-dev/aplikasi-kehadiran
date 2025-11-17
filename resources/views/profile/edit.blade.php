<x-app-layout>
    <x-slot name="header">
        Profil Setting
    </x-slot>

    @php
        // Tentukan tab aktif berdasarkan form_type dari session atau old input
        $activeTab = 'update-profile'; // default

        // Cek dari session form_type (untuk success message)
        if (session('form_type') === 'password' || $errors->updatePassword->isNotEmpty()) {
            $activeTab = 'update-password';
        }
        elseif (session('form_type') === 'company' || session('error') || old('form_type') === 'company' || $errors->has('delay')) {
            $activeTab = 'setting-company';
        }
        elseif (session('form_type') === 'profile' || session('success')) {
            $activeTab = 'update-profile';
        }
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-4" x-data="{ activeTab: '{{ $activeTab }}' }">
        {{-- Card Profil (Kiri) --}}
        <div class="lg:col-span-4">
            <div
                class="bg-white dark:bg-secondary-800 rounded p-6 shadow-sm border border-secondary-100 dark:border-secondary-700">
                {{-- Avatar --}}
                <div class="flex flex-col items-center mb-6">
                    <div
                        class="w-24 h-24 bg-gradient-to-r from-primary-400 to-primary-500 rounded-full flex items-center justify-center text-white text-2xl font-bold shadow-lg mb-4">
                        {{ $user->getInitials() }}
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $user->name }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        @role('admin')
                            Admin
                        @else
                            User
                        @endrole
                    </p>
                </div>

                {{-- Informasi User --}}
                <div class="space-y-4">
                    <div class="pb-4 border-b border-gray-200 dark:border-gray-700">
                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Nama
                            Lengkap</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $user->name }}</p>
                    </div>

                    @if ($user->phone_number)
                        <div class="pb-4 border-b border-gray-200 dark:border-gray-700">
                            <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">No.
                                Telepon</label>
                            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $user->phone_number }}</p>
                        </div>
                    @endif

                    <div class="pb-4 border-b border-gray-200 dark:border-gray-700">
                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Email</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ $user->email }}</p>
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Bergabung
                            Sejak</label>
                        <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">
                            {{ $user->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Card Pengaturan (Kanan) --}}
        <div class="lg:col-span-8">
            <div
                class="bg-white dark:bg-secondary-800 rounded shadow-sm border border-secondary-100 dark:border-secondary-700">
                {{-- Navigation Tabs --}}
                <div class="border-b border-gray-200 dark:border-gray-700">
                    <nav class="flex -mb-px px-6" aria-label="Tabs">
                        <button @click="activeTab = 'update-profile'"
                            :class="activeTab === 'update-profile' ? 'border-blue-500 text-blue-600 dark:text-blue-400' :
                                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm mr-8 transition-colors duration-200">
                            Perbarui Profil
                        </button>
                        <button @click="activeTab = 'update-password'"
                            :class="activeTab === 'update-password' ? 'border-blue-500 text-blue-600 dark:text-blue-400' :
                                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 dark:text-gray-400 dark:hover:text-gray-300'"
                            class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm transition-colors duration-200">
                            Ubah Password
                        </button>
                    </nav>
                </div>

                {{-- Tab Content --}}
                <div class="p-6">
                    {{-- Tab: Update Profile --}}
                    <div x-show="activeTab === 'update-profile'" x-transition>
                        <header class="mb-6">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                Perbarui Informasi Profil
                            </h2>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Perbarui informasi profil dan alamat email akun Anda.
                            </p>
                        </header>

                        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                            @csrf
                        </form>

                        <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
                            @csrf
                            @method('patch')

                            <div>
                                <x-input-label for="name" value="Nama Lengkap" />
                                <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required
                                    autofocus autocomplete="name" class="mt-1 w-full" />
                                <x-input-error class="mt-2" :messages="$errors->get('name')" />
                            </div>

                            <div>
                                <x-input-label for="phone_number" value="Nomor Telepon (Opsional)" />
                                <x-text-input id="phone_number" name="phone_number" type="text" :value="old('phone_number', $user->phone_number)"
                                    autocomplete="phone_number" class="mt-1 w-full"
                                    placeholder="Contoh: 081234567890" />
                                <x-input-error class="mt-2" :messages="$errors->get('phone_number')" />
                            </div>

                            <div>
                                <x-input-label for="email" value="Alamat Email" />
                                <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required
                                    autocomplete="username" class="mt-1 w-full" />
                                <x-input-error class="mt-2" :messages="$errors->get('email')" />

                                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
                                    <div class="mt-2 p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                                        <p class="text-sm text-yellow-800 dark:text-yellow-300">
                                            Email Anda belum diverifikasi.
                                            <button form="send-verification"
                                                class="underline font-medium hover:text-yellow-900 dark:hover:text-yellow-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 rounded">
                                                Klik di sini untuk mengirim ulang email verifikasi.
                                            </button>
                                        </p>

                                        @if (session('status') === 'verification-link-sent')
                                            <p class="mt-2 text-sm font-medium text-green-600 dark:text-green-400">
                                                Link verifikasi baru telah dikirim ke alamat email Anda.
                                            </p>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center gap-4 pt-4">
                                <x-primary-button>Simpan Perubahan</x-primary-button>

                                @if (session('success') && session('form_type') === 'profile')
                                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                                        class="text-sm text-green-600 dark:text-green-400 font-medium">{{ session('success') }}</p>
                                @endif
                            </div>
                        </form>
                    </div>

                    {{-- Tab: Setting Perusahaan --}}
                    @role('user')
                        <div x-show="activeTab === 'setting-company'" x-transition>
                            <header class="mb-6">
                                <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                    Perbarui Informasi Perusahaan
                                </h2>
                                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                    Atur nama perusahaan dan waktu delay untuk pengiriman pesan.
                                </p>
                            </header>

                            @if (session('error'))
                                <div class="mb-4 p-3 bg-red-50 dark:bg-red-900/20 rounded-lg">
                                    <p class="text-sm text-red-800 dark:text-red-300">
                                        {{ session('error') }}
                                    </p>
                                </div>
                            @endif

                            <form method="post" action="{{ route('tenant.setting', $user->tenant->id) }}"
                                class="space-y-4">
                                @csrf
                                @method('patch')
                                <input type="hidden" name="form_type" value="company">

                                <div>
                                    <x-input-label for="name" value="Nama Perusahaan" />
                                    <x-text-input id="name" name="name" type="text" :value="old('name', $user->tenant->name)" required
                                        autofocus autocomplete="name" class="mt-1 w-full" />
                                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                                </div>
                                <div>
                                    <x-input-label for="delay" value="Waktu Delay Kirim Pesan (detik)" />
                                    <x-select-input id="delay" name="delay" :selected="old('delay', $user->tenant->delay)" required
                                        class="mt-1">
                                        <option value="10"
                                            {{ old('delay', $user->tenant->delay) == 10 ? 'selected' : '' }}>10 Detik
                                        </option>
                                        <option value="20"
                                            {{ old('delay', $user->tenant->delay) == 20 ? 'selected' : '' }}>20 Detik
                                        </option>
                                        <option value="30"
                                            {{ old('delay', $user->tenant->delay) == 30 ? 'selected' : '' }}>30 Detik
                                        </option>
                                    </x-select-input>
                                    <x-input-error class="mt-2" :messages="$errors->get('delay')" />
                                </div>

                                <div class="flex items-center gap-4 pt-4">
                                    <x-primary-button>Simpan Perubahan</x-primary-button>

                                    @if (session('success') && session('form_type') === 'company')
                                        <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                                            class="text-sm text-green-600 dark:text-green-400 font-medium">{{ session('success') }}</p>
                                    @endif
                                </div>
                            </form>
                        </div>
                    @endrole

                    {{-- Tab: Update Password --}}
                    <div x-show="activeTab === 'update-password'" x-transition>
                        <header class="mb-6">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                                Ubah Password
                            </h2>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Pastikan akun Anda menggunakan password yang panjang dan acak agar tetap aman.
                            </p>
                        </header>

                        <form method="post" action="{{ route('password.update') }}" class="space-y-4">
                            @csrf
                            @method('put')

                            <div>
                                <x-input-label for="update_password_current_password" value="Password Saat Ini" />
                                <x-text-input id="update_password_current_password" name="current_password"
                                    type="password" autocomplete="current-password" class="mt-1 w-full" />
                                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="update_password_password" value="Password Baru" />
                                <x-text-input id="update_password_password" name="password" type="password"
                                    autocomplete="new-password" class="mt-1 w-full" />
                                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="update_password_password_confirmation"
                                    value="Konfirmasi Password Baru" />
                                <x-text-input id="update_password_password_confirmation" name="password_confirmation"
                                    type="password" autocomplete="new-password" class="mt-1 w-full" />
                                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                            </div>

                            <div class="flex items-center gap-4 pt-4">
                                <x-primary-button>Simpan Password</x-primary-button>

                                @if (session('success') && session('form_type') === 'password')
                                    <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
                                        class="text-sm text-green-600 dark:text-green-400 font-medium">{{ session('success') }}</p>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
