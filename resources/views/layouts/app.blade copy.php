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
        <nav class="text-sm mt-4 space-y-1">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-2 px-4 py-2 hover:bg-blue-50 text-gray-700">
                📊 Dashboard
            </a>

            <!-- WARKAH -->
            <div class="px-4 py-2 text-gray-600 font-semibold">Warkah</div>
            <a href="{{ route('warkah.input') }}" class="block px-8 py-2 hover:bg-gray-100">
                • Input Data
            </a>
            <a href="{{ route('warkah.cari') }}" class="block px-8 py-2 hover:bg-gray-100">
                • Cari Data
            </a>

            <!-- PENGGUNA -->
            <div class="px-4 py-2 text-gray-600 font-semibold">Pengguna</div>
            <a href="{{ route('pengguna.index') }}" class="block px-8 py-2 hover:bg-gray-100">
                • Daftar Pengguna
            </a>
            <a href="{{ route('pengguna.create') }}" class="block px-8 py-2 hover:bg-gray-100">
                • Input Pengguna
            </a>

            <!-- LAPORAN -->
            <div class="px-4 py-2 text-gray-600 font-semibold">Laporan</div>
            <a href="{{ route('laporan.dpa') }}" class="block px-8 py-2 hover:bg-gray-100">
                • DPA
            </a>

        </nav>
    </aside>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col">

        <!-- TOPBAR -->
        <header class="bg-white border-b px-6 py-3 flex justify-between items-center">
            <div class="flex items-center gap-4">
                ☰
            </div>

            <div class="flex items-center gap-2 text-sm text-gray-600">
                {{ auth()->user()->name ?? 'User' }}
                👤
            </div>
        </header>

        <!-- CONTENT -->
        <main class="p-6 flex-1">
            {{ $slot }}
        </main>

        <!-- FOOTER -->
        <footer class="text-center text-xs text-gray-500 py-3">
            SMArs WARKAH © {{ date('Y') }} KANTOR PERTANAHAN KABUPATEN TANGERANG
        </footer>

    </div>
</div>

</body>
</html>
