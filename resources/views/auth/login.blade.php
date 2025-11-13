<x-guest-layout>
    <div class="p-6 bg-white shadow-2xl rounded-xl border-t-8 border-orange-500">
        
        <div class="text-center mb-6">
            <h1 class="text-3xl font-bold text-orange-600">Selamat Datang Kembali</h1>
            <p class="text-gray-500 mt-1">Silakan masuk untuk melanjutkan transaksi Anda.</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4">
                <x-input-label for="email" :value="__('Email')" />
                <x-text-input id="email" class="block mt-1 w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div class="mt-4 mb-6">
                <x-input-label for="password" :value="__('Password')" />

                <x-text-input id="password" class="block mt-1 w-full border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-md shadow-sm"
                                type="password"
                                name="password"
                                required autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="block">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500" name="remember">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Ingat Saya') }}</span>
                </label>
            </div>

            <div class="flex items-center justify-between mt-6"> 
                <div class="flex items-center gap-4"> 
                    @if (Route::has('register'))
                        <a class="underline text-sm text-gray-600 hover:text-orange-700 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500" href="{{ route('register') }}">
                            {{ __('Buat Akun') }}
                        </a>
                    @endif

                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-gray-600 hover:text-orange-700 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500" href="{{ route('password.request') }}">
                            {{ __('Lupa Password?') }}
                        </a>
                    @endif
                </div>

                <x-primary-button class="bg-orange-500 hover:bg-orange-600 focus:ring-orange-500 active:bg-orange-700">
                    {{ __('MASUK') }}
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>