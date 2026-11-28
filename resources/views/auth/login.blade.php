<x-guest-layout>
    <div class="mb-4 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-700 text-white shadow-md mb-2">
            <svg class="w-8 h-8 text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <h2 class="text-2xl font-bold text-gray-900">KSP Timor-Leste</h2>
        <p class="text-sm text-gray-500">Sistema Kooperativa Poupança no Kréditu Multi-Sukursál</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-emerald-600 shadow-sm focus:ring-emerald-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-between mt-4">
            <a class="text-sm text-emerald-700 hover:text-emerald-900 font-medium" href="{{ route('home') }}">
                &larr; Fila ba Pájina Inisiál
            </a>

            <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-emerald-700 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-emerald-800 focus:bg-emerald-800 active:bg-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition ease-in-out duration-150 shadow">
                Tama (Login)
            </button>
        </div>
    </form>

    <!-- Quick Demo Accounts Helper -->
    <div class="mt-8 pt-4 border-t border-gray-200">
        <p class="text-xs font-bold text-gray-500 uppercase tracking-wider text-center mb-2">
            Konta Ezemplu ba Teste (Password: password):
        </p>
        <div class="grid grid-cols-2 gap-2 text-xs">
            <button type="button" onclick="setLogin('superadmin@koperativa.tl')" class="p-2 border rounded hover:bg-emerald-50 text-left border-emerald-300">
                <span class="font-bold text-emerald-800 d-block">Super Admin</span>
                <span class="text-gray-500 block truncate">superadmin@koperativa.tl</span>
            </button>
            <button type="button" onclick="setLogin('manager.dili@koperativa.tl')" class="p-2 border rounded hover:bg-emerald-50 text-left border-emerald-300">
                <span class="font-bold text-emerald-800 d-block">Branch Manager</span>
                <span class="text-gray-500 block truncate">manager.dili@...</span>
            </button>
            <button type="button" onclick="setLogin('teller.dili@koperativa.tl')" class="p-2 border rounded hover:bg-emerald-50 text-left border-emerald-300">
                <span class="font-bold text-emerald-800 d-block">Teller (Kasir)</span>
                <span class="text-gray-500 block truncate">teller.dili@...</span>
            </button>
            <button type="button" onclick="setLogin('loanofficer.dili@koperativa.tl')" class="p-2 border rounded hover:bg-emerald-50 text-left border-emerald-300">
                <span class="font-bold text-emerald-800 d-block">Loan Officer</span>
                <span class="text-gray-500 block truncate">loanofficer.dili@...</span>
            </button>
            <button type="button" onclick="setLogin('auditor@koperativa.tl')" class="p-2 border rounded hover:bg-emerald-50 text-left border-emerald-300">
                <span class="font-bold text-emerald-800 d-block">Auditor Internu</span>
                <span class="text-gray-500 block truncate">auditor@koperativa.tl</span>
            </button>
            <button type="button" onclick="setLogin('member1@koperativa.tl')" class="p-2 border rounded hover:bg-emerald-50 text-left border-emerald-300">
                <span class="font-bold text-emerald-800 d-block">Membru Kooperativa</span>
                <span class="text-gray-500 block truncate">member1@koperativa.tl</span>
            </button>
        </div>
    </div>

    <script>
        function setLogin(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
        }
    </script>
</x-guest-layout>
