<?php

namespace App\Http\Controllers;

use App\Models\GaleriSekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GaleriSekolahController extends Controller
{
    /**
     * Display a listing of the resource (admin).
     */
    public function index()
    {
        $galeris = GaleriSekolah::orderBy('id', 'desc')->get();
        return view('pages.admin.galeri.index', compact('galeris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // 5MB
        ], [
            'judul.required' => 'Judul harus diisi.',
            'judul.string' => 'Judul harus teks.',
            'gambar.image' => 'Gambar harus file gambar.',
            'gambar.mimes' => 'Gambar harus jpeg, png, jpg, gif.',
            'gambar.max' => 'Gambar max 5MB.',
        ]);

        try {
            DB::beginTransaction();

            $data = $validatedData;
            $data['is_active'] = true;

            if ($request->hasFile('gambar')) {
                $data['gambar'] = $request->file('gambar')->store('images/galeri', 'public');
            }

            GaleriSekolah::create($data);

            DB::commit();

            return redirect()->route('galeri.index')->with('success', 'Galeri berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $galeri = GaleriSekolah::findOrFail(Crypt::decrypt($id));
        return view('pages.admin.galeri.edit', compact('galeri'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        try {
            DB::beginTransaction();

            $galeri = GaleriSekolah::findOrFail($id);
            $data = $validatedData;
            $data['is_active'] = isset($request->is_active) ? true : false;

            if ($request->hasFile('gambar')) {
                // Delete old image
                if ($galeri->gambar) {
                    Storage::disk('public')->delete($galeri->gambar);
                }
                $data['gambar'] = $request->file('gambar')->store('images/galeri', 'public');
            }

            $galeri->update($data);

            DB::commit();

            return redirect()->route('galeri.index')->with('success', 'Galeri berhasil diupdate.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();

            $galeri = GaleriSekolah::findOrFail($id);
            if ($galeri->gambar) {
                Storage::disk('public')->delete($galeri->gambar);
            }
            $galeri->delete();

            DB::commit();

            return redirect()->route('galeri.index')->with('success', 'Galeri berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * Public gallery list for student/public.
     */
    public function indexPublic()
    {
        $galeris = GaleriSekolah::active()->orderBy('created_at', 'desc')->paginate(12);
        return view('galeri.index', compact('galeris'));
    }
}

