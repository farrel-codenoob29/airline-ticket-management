<x-guest-layout>
    <div class="mb-6 text-center">
        <h2 class="text-2xl font-bold text-gray-800">Lupa Password?</h2>
        <p class="text-gray-500 text-sm mt-1">Jangan khawatir, kami akan membantu Anda.</p>
    </div>

    <div class="mb-4 text-sm text-gray-600 text-center">
        {{ __('Masukkan alamat email Anda dan kami akan mengirimkan tautan untuk mengatur ulang password Anda.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" value="Alamat Email" class="text-gray-600 font-medium" />
            <div class="relative mt-1">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </span>
                <x-text-input id="email"
                    class="block w-full pl-10 border-gray-200 focus:border-blue-500 focus:ring focus:ring-blue-200 rounded-xl shadow-sm transition-all"
                    type="email" name="email" :value="old('email')" required autofocus placeholder="nama@email.com" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-6">
            <x-primary-button
                class="w-full justify-center py-3 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold rounded-xl shadow-lg transform transition hover:-translate-y-0.5">
                {{ __('Kirim Link Reset') }}
            </x-primary-button>
        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-sm font-bold text-blue-600 hover:text-blue-800 transition">
                &larr; Kembali ke Login
            </a>
        </div>
    </form>
</x-guest-layout>
