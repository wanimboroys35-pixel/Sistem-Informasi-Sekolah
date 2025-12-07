<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;

class MapelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jurusan = Jurusan::orderBy('nama_jurusan', 'asc')->get();
        $mapel = Mapel::orderBy('nama_mapel', 'asc')->get();

        return view('pages.admin.mapel.index', compact('mapel', 'jurusan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        abort(404);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'nama_mapel' => 'required|unique:mapels,nama_mapel',
            'jurusan_id' => 'required|exists:jurusans,id',
            'logo'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama_mapel.unique' => 'Nama Mapel sudah ada',
            'jurusan_id.required' => 'Silakan pilih jurusan',
        ]);

        $mapel = new Mapel();
        $mapel->nama_mapel = $request->nama_mapel;
        $mapel->jurusan_id = $request->jurusan_id;

        // Upload logo/foto jika ada
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $namaFile = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('img/mapel'), $namaFile);
            $mapel->logo = $namaFile;
        }

        $mapel->save();

        return back()->with('success', 'Data mapel berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $mapel = Mapel::findOrFail($id);
        $jurusan = Jurusan::orderBy('nama_jurusan', 'asc')->get();

        return view('pages.admin.mapel.edit', compact('mapel', 'jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $mapel = Mapel::findOrFail($id);

        $this->validate($request, [
            'nama_mapel' => 'required|unique:mapels,nama_mapel,' . $mapel->id,
            'jurusan_id' => 'required|exists:jurusans,id',
            'logo'       => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'nama_mapel.unique' => 'Nama Mapel sudah ada',
            'jurusan_id.required' => 'Silakan pilih jurusan',
        ]);

        $mapel->nama_mapel = $request->nama_mapel;
        $mapel->jurusan_id = $request->jurusan_id;

        // Upload logo baru, hapus logo lama jika ada
        if ($request->hasFile('logo')) {
            $lokasiLama = public_path('img/mapel/' . $mapel->logo);
            if ($mapel->logo && File::exists($lokasiLama)) {
                File::delete($lokasiLama);
            }

            $file = $request->file('logo');
            $namaFile = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('img/mapel'), $namaFile);
            $mapel->logo = $namaFile;
        }

        $mapel->save();

        return redirect()->route('mapel.index')->with('success', 'Data mapel berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $mapel = Mapel::findOrFail($id);

        // Hapus logo/foto lama jika ada
        if ($mapel->logo) {
            $lokasi = public_path('img/mapel/' . $mapel->logo);
            if (File::exists($lokasi)) {
                File::delete($lokasi);
            }
        }

        $mapel->delete();

        return back()->with('success', 'Data mapel berhasil dihapus!');
    }
}
