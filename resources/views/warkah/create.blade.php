@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-lg font-semibold text-center mb-6">
        FORM INPUT WARKAH
    </h2>

    <form method="POST" action="{{ route('warkah.store') }}" enctype="multipart/form-data">
        @csrf

        <!-- BARIS 1 -->
        <div class="grid grid-cols-3 gap-4 mb-4">

            <div>
                <label class="label">
                    Nomor Warkah
                    <span class="required">*</span>
                    <span title="Nomor unik warkah" class="cursor-help text-gray-400">ⓘ</span>
                </label>
                <input name="nomor_warkah" class="input" placeholder="W 0007 / 1990" required>
            </div>

            <div>
                <label class="label">
                    Tahun
                    <span class="required">*</span>
                    <span title="Tahun warkah diterbitkan" class="cursor-help text-gray-400">ⓘ</span>
                </label>
                <input name="tahun" type="number" class="input" placeholder="1990" required>
            </div>

            <div>
                <label class="label">
                    Status
                    <span class="required">*</span>
                     <span title="Status warkah" class="cursor-help text-gray-400">ⓘ</span>
                </label>
                
                <select name="status" class="input" required>
                    <option value="">-- pilih --</option>
                    <option value="Ada">Ada</option>
                    <option value="Dipinjam">Dipinjam</option>
                    <option value="Terlambat">Terlambat</option>
                </select>
            </div>

        </div>

        <!-- KEGIATAN -->
        <div class="mb-4">
            <label class="label">
                Kegiatan
                <span class="required">*</span>
            </label>
            <input name="kegiatan" class="input" placeholder="Peralihan Hak - Jual Beli" required>
        </div>

        <!-- LOKASI -->
        <div class="mb-4">
           

      <div class="mb-4">
    <label class="label mb-2">
        Lokasi
        <span class="required">*</span>
    </label>

    <div class="grid grid-cols-6 gap-3">

        <!-- GEDUNG -->
        <div>
            <label class="label text-xs">
                Gedung <span class="required">*</span>
                <div class="relative group inline-block">
                    <span class="cursor-help text-gray-400">ⓘ</span>
                    <div
                        class="absolute z-10 hidden group-hover:block
                               bg-gray-800 text-white text-xs rounded px-2 py-1
                               -top-8 left-1/2 -translate-x-1/2 whitespace-nowrap">
                        Gedung tempat warkah disimpan
                    </div>
                </div>
            </label>
            <input name="gedung" class="input" required>
        </div>

        <!-- LANTAI -->
        <div>
            <label class="label text-xs">
                Lantai <span class="required">*</span>
                  <div class="relative group inline-block">
                    <span class="cursor-help text-gray-400">ⓘ</span>
                    <div
                        class="absolute z-10 hidden group-hover:block
                               bg-gray-800 text-white text-xs rounded px-2 py-1
                               -top-8 left-1/2 -translate-x-1/2 whitespace-nowrap">
                        Lantai tempat warkah disimpan
                    </div>
                </div>
            </label>
            <input name="lantai" class="input" required>
        </div>

        <!-- LEMARI -->
        <div>
            <label class="label text-xs">
                Lemari <span class="required">*</span>
                  <div class="relative group inline-block">
                    <span class="cursor-help text-gray-400">ⓘ</span>
                    <div
                        class="absolute z-10 hidden group-hover:block
                               bg-gray-800 text-white text-xs rounded px-2 py-1
                               -top-8 left-1/2 -translate-x-1/2 whitespace-nowrap">
                        Lemari tempat warkah disimpan
                    </div>
                </div>
            </label>
            <input name="lemari" class="input" required>
        </div>

        <!-- RAK -->
        <div>
            <label class="label text-xs">
                Rak <span class="required">*</span>
                  <div class="relative group inline-block">
                    <span class="cursor-help text-gray-400">ⓘ</span>
                    <div
                        class="absolute z-10 hidden group-hover:block
                               bg-gray-800 text-white text-xs rounded px-2 py-1
                               -top-8 left-1/2 -translate-x-1/2 whitespace-nowrap">
                        Rak tempat warkah disimpan
                    </div>
                </div>
            </label>
            <input name="rak" class="input" required>
        </div>

        <!-- BARIS -->
        <div>
            <label class="label text-xs">
                Baris <span class="required">*</span>
                  <div class="relative group inline-block">
                    <span class="cursor-help text-gray-400">ⓘ</span>
                    <div
                        class="absolute z-10 hidden group-hover:block
                               bg-gray-800 text-white text-xs rounded px-2 py-1
                               -top-8 left-1/2 -translate-x-1/2 whitespace-nowrap">
                        Gedung tempat warkah disimpan
                    </div>
                </div>
            </label>
            <input name="baris" class="input" required>
        </div>

        <!-- KOLOM -->
        <div>
            <label class="label text-xs">
                Kolom <span class="required">*</span>
                  <div class="relative group inline-block">
                    <span class="cursor-help text-gray-400">ⓘ</span>
                    <div
                        class="absolute z-10 hidden group-hover:block
                               bg-gray-800 text-white text-xs rounded px-2 py-1
                               -top-8 left-1/2 -translate-x-1/2 whitespace-nowrap">
                        Kolom tempat warkah disimpan
                    </div>
                </div>
            </label>
            <input name="kolom" class="input" required>
        </div>

    </div>
</div>

        </div>

        <!-- PEMILIK -->
        <div class="grid grid-cols-3 gap-4 mb-4">
            <div>
                
                  <label class="label text-xs">
                        Pemilik <span class="required">*</span>
                        <div class="relative group inline-block">
                            <span class="cursor-help text-gray-400">ⓘ</span>
                            <div
                                class="absolute z-10 hidden group-hover:block
                                    bg-gray-800 text-white text-xs rounded px-2 py-1
                                    -top-8 left-1/2 -translate-x-1/2 whitespace-nowrap">
                                Pemilik
                            </div>
                        </div>
                    </label>
                <input name="pemilik" class="input" placeholder="Agus S">
            </div>
            <div>
                <label class="label">Kecamatan</label>
                <input name="kecamatan" class="input" placeholder="Karang Pamulang">
            </div>
            <div>
                <label class="label">Desa</label>
                <input name="desa" class="input" placeholder="Mandala Jati">
            </div>
        </div>

        <!-- KETERANGAN -->
        <div class="mb-4">
            <label class="label">Keterangan</label>
            <textarea name="keterangan" rows="4" class="input" placeholder="-"></textarea>
        </div>

        <!-- UPLOAD -->
        <div class="mb-6">
            <label class="label mb-2">
                Dokumen Warkah
                <span class="required">*</span>
            </label>

            <label
                class="flex flex-col items-center justify-center border-2 border-dashed rounded h-40 cursor-pointer hover:border-blue-400 transition text-center">

                <svg class="w-10 h-10 text-blue-500 mb-2" fill="none" stroke="currentColor" stroke-width="2"
                     viewBox="0 0 24 24">
                    <path d="M3 15v4a2 2 0 002 2h14a2 2 0 002-2v-4"/>
                    <path d="M7 10l5-5 5 5"/>
                    <path d="M12 15V5"/>
                </svg>

                <p class="text-sm text-gray-600">
                    Klik atau tarik berkas <b>PDF</b> disini
                </p>
                <p class="text-xs text-gray-400">
                    Mendukung single atau multi upload
                </p>

                <input type="file" name="dokumen[]" accept="application/pdf" multiple class="hidden">
            </label>
        </div>

        <!-- SUBMIT -->
        <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded text-sm">
            Submit
        </button>

    </form>
</div>
@endsection
