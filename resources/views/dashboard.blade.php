@extends('layouts.app')

@section('content')
    <div class="container">
      <div class="grid grid-cols-5 gap-4">

        <div class="bg-blue-900 text-white p-4 rounded">
            <div class="text-sm mb-2">Tahun
                <select class="text-black text-xs ml-2">
                    <option>Total</option>
                </select>
            </div>
            <div class="text-xl font-semibold">410.009 Warkah</div>
        </div>

        <div class="bg-green-500 text-white p-4 rounded">
            <div class="text-sm">Ada</div>
            <div class="text-xl font-semibold">410.009 Warkah</div>
        </div>

        <div class="bg-sky-500 text-white p-4 rounded">
            <div class="text-sm">Dipinjam</div>
            <div class="text-xl font-semibold">0 Warkah</div>
        </div>

        <div class="bg-orange-600 text-white p-4 rounded">
            <div class="text-sm">Lengkapi Data</div>
            <div class="text-xl font-semibold">0 Warkah</div>
        </div>

        <div class="bg-red-600 text-white p-4 rounded">
            <div class="text-sm">Terlambat</div>
            <div class="text-xl font-semibold">0 Warkah</div>
        </div>

    </div>
    </div>
@endsection


