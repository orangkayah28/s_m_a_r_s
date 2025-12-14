<?php

namespace App\Http\Controllers;

use App\Models\Warkah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class WarkahController extends Controller
{
    /**
     * DAFTAR WARKAH    
     */
 public function index(Request $request)
{
    $query = Warkah::with('dokumen');

    // SEARCH GLOBAL
    if ($request->filled('q')) {
        $q = $request->q;

        $query->where(function ($sub) use ($q) {
            $sub->where('nomor_warkah', 'like', "%$q%")
                ->orWhere('kegiatan', 'like', "%$q%")
                ->orWhere('pemilik', 'like', "%$q%")
                ->orWhere('kecamatan', 'like', "%$q%")
                ->orWhere('desa', 'like', "%$q%")
                ->orWhereRaw("
                    CONCAT(
                        gedung,'-',lantai,'-',lemari,'-',rak,'-',baris,'-',kolom
                    ) LIKE ?
                ", ["%$q%"]);
        });
    }

    // FILTER TAHUN
    if ($request->filled('tahun')) {
        $query->where('tahun', $request->tahun);
    }

    // FILTER STATUS
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $warkah = $query->latest()->paginate(10)
        ->withQueryString(); // penting!

    return view('warkah.index', compact('warkah'));
}


    /**
     * FORM INPUT
     */
    public function create()
    {
        return view('warkah.create');
    }

    /**
     * SIMPAN DATA
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_warkah' => 'required|string|max:100',
            'tahun'        => 'required|digits:4',
            'status'       => 'required|in:Ada,Dipinjam,Terlambat',
            'kegiatan'     => 'required|string',

            'gedung' => 'required|string|max:10',
            'lantai' => 'required|string|max:10',
            'lemari' => 'required|string|max:10',
            'rak'    => 'required|string|max:10',
            'baris'  => 'required|string|max:10',
            'kolom'  => 'required|string|max:10',

            'pemilik'    => 'nullable|string|max:100',
            'kecamatan'  => 'nullable|string|max:100',
            'desa'       => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',

            // multi upload pdf
            'dokumen.*' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        // SIMPAN WARKAH
        $warkah = Warkah::create($data);

        // UPLOAD DOKUMEN (MULTI)
        if ($request->hasFile('dokumen')) {
            foreach ($request->file('dokumen') as $file) {
                $path = $file->store('warkah', 'public');

                // simpan ke relasi (jika nanti pakai tabel dokumen)
                $warkah->dokumen()->create([
                    'path' => $path
                ]);
            }
        }

        return redirect()
            ->route('warkah.index')
            ->with('success', 'Warkah berhasil disimpan');
    }

    /**
     * FORM EDIT
     */
    public function edit(Warkah $warkah)
    {
        return view('warkah.edit', compact('warkah'));
    }

    /**
     * UPDATE
     */
    public function update(Request $request, Warkah $warkah)
    {
        $data = $request->validate([
            'status'       => 'required|in:Ada,Dipinjam,Terlambat',
            'kegiatan'     => 'required|string',
            'pemilik'      => 'nullable|string',
            'kecamatan'    => 'nullable|string',
            'desa'         => 'nullable|string',
            'keterangan'   => 'nullable|string',
        ]);

        $warkah->update($data);

        return redirect()
            ->route('warkah.index')
            ->with('success', 'Warkah berhasil diperbarui');
    }

  public function dashboard(): View
    {
        return view('dashboard');
    }


}
