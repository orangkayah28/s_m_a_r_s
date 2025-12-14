<x-guest-layout>
    <div class="min-h-screen bg-gray-100 flex flex-col">

        <!-- HEADER -->
        <header class="bg-white border-b">
            <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logo-bpn.png') }}" class="h-8" alt="BPN">
                    <span class="font-semibold text-gray-700 text-sm">
                        SMArs WARKAH
                    </span>
                       <span class="text-sm text-blue-600 font-medium">
                    Masuk
                </span>
                </div>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="flex-grow flex justify-center items-start pt-20">

            <!-- LOGIN CARD -->
            <div class="bg-white shadow-md rounded w-[360px] px-8 py-6">

                <!-- LOGO -->
                <div class="flex justify-center mb-4">
                    <img src="{{ asset('images/logo-bpn.png') }}"
                         class="h-20"
                         alt="Logo BPN">
                </div>

                <h2 class="text-center text-sm font-semibold text-gray-700 mb-4">
                    LOGIN
                </h2>

                <x-auth-session-status class="mb-3 text-sm" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- NIP / NIK -->
                    <div class="mb-3 relative">
                        <span class="absolute left-3 top-2.5 text-gray-400">
                            👤
                        </span>
                        <input
                            type="text"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                             placeholder="NIK / NIP"
                            inputmode="numeric"
                            pattern="[0-9]+"
                            class="w-full pl-9 pr-3 py-2 border rounded text-sm focus:outline-none focus:ring-1 focus:ring-blue-500"
                        >
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-xs" />
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-4 relative">
                        <span class="absolute left-3 top-2.5 text-gray-400">
                            🔒
                        </span>
                        <input
                            type="password"
                            name="password"
                            required
                            placeholder="Password"
                            class="w-full pl-9 pr-3 py-2 border rounded text-sm focus:outline-none focus:ring-1 focus:ring-blue-500"
                        >
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
                    </div>

                    <!-- BUTTON -->
                    <button
                        type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white text-sm py-2 rounded">
                        Masuk
                    </button>
                </form>
            </div>
        </main>

        <!-- FOOTER -->
        <footer class="text-center text-xs text-gray-500 py-4">
            SMArs WARKAH © {{ date('Y') }} Kantor Pertanahan Kabupaten Tangerang
        </footer>

    </div>
</x-guest-layout>
