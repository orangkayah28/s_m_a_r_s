@extends('layouts.app')

@section('content')
<div class="bg-white p-6 rounded shadow">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-lg font-semibold">Daftar Warkah</h2>

        <a href="{{ route('warkah.input') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
            + Input Warkah
        </a>

        <!-- SEARCH & FILTER -->
<form method="GET" class="mb-4 grid grid-cols-4 gap-3 text-sm">

    <!-- SEARCH -->
    <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        placeholder="Cari nomor, pemilik, kegiatan, lokasi..."
        class="input col-span-2">

    <!-- TAHUN -->
    <input
        type="number"
        name="tahun"
        value="{{ request('tahun') }}"
        placeholder="Tahun"
        class="input">

    <!-- STATUS -->
    <select name="status" class="input">
        <option value="">Semua Status</option>
        <option value="Ada" {{ request('status')=='Ada'?'selected':'' }}>Ada</option>
        <option value="Dipinjam" {{ request('status')=='Dipinjam'?'selected':'' }}>Dipinjam</option>
        <option value="Terlambat" {{ request('status')=='Terlambat'?'selected':'' }}>Terlambat</option>
    </select>

    <!-- BUTTON -->
    <div class="col-span-4 flex gap-2">
        <button
            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
            Cari
        </button>

        <a href="{{ route('warkah.index') }}"
           class="bg-gray-200 hover:bg-gray-300 px-4 py-2 rounded">
            Reset
        </a>
    </div>
</form>

    </div>

    <!-- FLASH MESSAGE -->
    @if(session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-2 rounded text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- TABLE -->
    <div class="overflow-x-auto">
        <table class="min-w-full border text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="border px-3 py-2 w-12 text-center">No</th>
                    <th class="border px-3 py-2">Nomor Warkah</th>
                    <th class="border px-3 py-2">Tahun</th>
                    <th class="border px-3 py-2">Lokasi</th>
                    <th class="border px-3 py-2">Status</th>
                    <th class="border px-3 py-2">Kegiatan</th>
                    <th class="border px-3 py-2">Pemilik</th>
                    <th class="border px-3 py-2">Kecamatan</th>
                    <th class="border px-3 py-2">Desa</th>
                    <th class="border px-3 py-2 text-center">Dokumen</th>
                    <th class="border px-3 py-2 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($warkah as $index => $w)
                <tr class="hover:bg-gray-50">
                    <!-- NOMOR -->
                    <td class="border px-3 py-2 text-center">
                        {{ $warkah->firstItem() + $index }}
                    </td>

                    <td class="border px-3 py-2">
                        {{ $w->nomor_warkah }}
                    </td>

                    <td class="border px-3 py-2">
                        {{ $w->tahun }}
                    </td>

                    <!-- LOKASI GABUNGAN -->
                    <td class="border px-3 py-2 text-xs font-mono">
                        {{ $w->lokasi }}
                    </td>

                    <!-- STATUS -->
                    <td class="border px-3 py-2">
                        @php
                            $badge = [
                                'Ada'       => 'bg-green-100 text-green-700',
                                'Dipinjam'  => 'bg-yellow-100 text-yellow-700',
                                'Terlambat' => 'bg-red-100 text-red-700',
                            ];
                        @endphp

                        <span class="px-2 py-1 rounded text-xs {{ $badge[$w->status] ?? 'bg-gray-100' }}">
                            {{ $w->status }}
                        </span>
                    </td>

                    <td class="border px-3 py-2">
                        {{ $w->kegiatan }}
                    </td>

                    <td class="border px-3 py-2">
                        {{ $w->pemilik ?? '-' }}
                    </td>

                    <td class="border px-3 py-2">
                        {{ $w->kecamatan ?? '-' }}
                    </td>

                    <td class="border px-3 py-2">
                        {{ $w->desa ?? '-' }}
                    </td>

                    <!-- JUMLAH DOKUMEN -->
                    <td class="border px-3 py-2 text-center">
                        <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded text-xs">
                          
                        </span>
                    </td>

                    <!-- AKSI -->
                    <td class="border px-3 py-2 text-center">
                        <a href=""
                           class="text-blue-600 hover:underline text-sm">
                            Edit
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" class="text-center py-4 text-gray-500">
                        Data warkah belum tersedia
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $warkah->links() }}
    </div>

</div>
@endsection
