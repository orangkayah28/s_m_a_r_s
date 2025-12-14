<?php

namespace App\Http\Controllers;

use App\Models\Warkah;
use Illuminate\Http\Request;

class WarkahController extends Controller
{
    public function create()
    {
        return view('warkah.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_warkah' => 'required|string',
            'tahun'        => 'required|digits:4',
            'status'       => 'required|string',
            'kegiatan'     => 'required|string',

            'gedung' => 'required',
            'lantai' => 'required',
            'lemari' => 'required',
            'rak'    => 'required',
            'baris'  => 'required',
            'kolom'  => 'required',

            'pemilik'   => 'nullable|string',
            'kecamatan' => 'nullable|string',
            'desa'      => 'nullable|string',
            'keterangan'=> 'nullable|string',

            'dokumen' => 'nullable|file|mimes:pdf|max:2048',
        ]);

        if ($request->hasFile('dokumen')) {
            $data['dokumen'] = $request->file('dokumen')->store('warkah', 'public');
        }

        Warkah::create($data);

        return redirect()->back()->with('success', 'Warkah berhasil disimpan');
    }
}
