<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'SMArs Warkah') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-white border-r">

        <!-- LOGO -->
        <div class="px-4 py-4 border-b flex items-center gap-2">
            <img src="{{ asset('images/logo-bpn.png') }}" class="h-8">
            <span class="font-semibold text-sm text-gray-700">
                SMArs WARKAH
            </span>
        </div>

        <!-- MENU -->
   
            <nav class="text-sm mt-4 space-y-1" x-data="{ openWarkah: true, openPengguna: false, openLaporan: false }">

                <!-- DASHBOARD -->
                <a href="{{ route('dashboard') }}"
                class="flex items-center gap-2 px-4 py-2 hover:bg-blue-50 text-gray-700">
                    📊 Dashboard
                </a>

                <!-- WARKAH -->
                <button
                    @click="openWarkah = !openWarkah"
                    class="w-full flex justify-between items-center px-4 py-2 text-gray-600 font-semibold hover:bg-gray-100">
                    <span>📁 Warkah</span>
                    <span :class="{ 'rotate-90': openWarkah }" class="transition-transform">▶</span>
                </button>

                <div x-show="openWarkah" x-transition>
                    <a href="{{ route('warkah.input') }}" class="block px-8 py-2 hover:bg-gray-100">
                        • Input Data
                    </a>
                    <a href="{{ route('warkah.index') }}" class="block px-8 py-2 hover:bg-gray-100">
                        • Cari Data
                    </a>
                </div>

                <!-- PENGGUNA -->
                <button
                    @click="openPengguna = !openPengguna"
                    class="w-full flex justify-between items-center px-4 py-2 text-gray-600 font-semibold hover:bg-gray-100">
                    <span>👤 Pengguna</span>
                    <span :class="{ 'rotate-90': openPengguna }" class="transition-transform">▶</span>
                </button>

                <div x-show="openPengguna" x-transition>
                    <a href="{{ route('pengguna.index') }}" class="block px-8 py-2 hover:bg-gray-100">
                        • Daftar Pengguna
                    </a>
                    <a href="{{ route('pengguna.create') }}" class="block px-8 py-2 hover:bg-gray-100">
                        • Input Pengguna
                    </a>
                </div>

                <!-- LAPORAN -->
                <button
                    @click="openLaporan = !openLaporan"
                    class="w-full flex justify-between items-center px-4 py-2 text-gray-600 font-semibold hover:bg-gray-100">
                    <span>📄 Laporan</span>
                    <span :class="{ 'rotate-90': openLaporan }" class="transition-transform">▶</span>
                </button>

                <div x-show="openLaporan" x-transition>
                    <a href="{{ route('laporan.dpa') }}" class="block px-8 py-2 hover:bg-gray-100">
                        • DPA
                    </a>
                </div>

            </nav>



    </aside>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col">

        <!-- TOPBAR -->
        <header class="bg-white border-b px-6 py-3 flex justify-between items-center">
            <div class="flex items-center gap-4">
                ☰
            </div>

            <div class="flex gap-2 text-sm text-gray-600">
                {{ auth()->user()->name ?? 'User' }}
                👤
            </div>
            <div><form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit"
        class="text-red-600 hover:text-red-800 text-sm">
        Logout
    </button>
</form>
            </div>
        </header>

        <!-- CONTENT -->
        <main class="p-6 flex-1">
      @yield('content')

        </main>

        <!-- FOOTER -->
        <footer class="text-center text-xs text-gray-500 py-3">
            SMArs WARKAH © {{ date('Y') }} KANTOR PERTANAHAN KABUPATEN TANGERANG
        </footer>

    </div>
</div>

</body>
</html>
