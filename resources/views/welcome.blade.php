<x-guest-layout>
    <div class="min-h-screen bg-gray-100 flex flex-col">

        <!-- HEADER -->
        <header class="bg-white border-b">
            <div class="max-w-7xl mx-auto px-6 py-3 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/logo-bpn.png') }}" class="h-8" alt="BPN">
                    <span class="font-semibold text-blue-600 text-sm">
                        SMArs WARKAH
                    </span>
                       <span class="text-sm text-grey-600 font-medium">
                         <a
                                href="{{ route('login') }}">
                                Masuk
                        </a>

                    
                </span>
                </div>
            </div>
        </header>

  <!-- CONTENT -->
<main class="flex-grow flex justify-center items-start pt-16 bg-white">

    <!-- LOGIN CARD -->
    <div class="text-center">
        <!-- LOGO -->
        <div class="flex justify-center mb-6">
            <img src="{{ asset('images/logo-bpn.png') }}"
                 class="h-40 w-auto"
                 alt="Logo Kementerian ATR/BPN">
        </div>

        <!-- TITLE -->
        <h1 class="text-xl font-bold tracking-wide text-gray-900">
            KANTOR PERTANAHAN KABUPATEN TANGERANG
        </h1><br>

        <!-- SUBTITLE -->
        <h1 class="text-xl font-bold tracking-wide text-gray-900">
            SISTEM MANAJEMEN ARSIP WARKAH
        </h2>
    </div>

</main>

        <!-- FOOTER -->
        <footer class="text-center text-xs text-gray-500 py-4">
            SMArs WARKAH © {{ date('Y') }} Kantor Pertanahan Kabupaten Tangerang
        </footer>

    </div>
</x-guest-layout>
