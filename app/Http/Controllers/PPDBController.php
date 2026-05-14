<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CalonSiswa;
use App\Models\OrangtuaPPDB;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Storage;

class PPDBController extends Controller
{
    public function index()
    {
        return view('ppdb.home');
    }

    public function siswaForm()
    {
        $pendaftaran = Pendaftaran::whereHas('calonSiswa', function($q) {
            $q->where('user_id', Auth::id());
        })->with('calonSiswa.orangtua')->first();
        
        if ($pendaftaran) {
            return redirect()->route('siswa.dashboard')->with('info', 'Pendaftaran sudah dibuat. Cek status di dashboard.');
        }

        return view('siswa.ppdb.form');
    }

    public function siswaStore(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => 'required|string|unique:calon_siswas,nisn',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Pria,Wanita',
            'agama' => 'required|string|max:50',
            'alamat' => 'required|string',
            'asal_sekolah' => 'required|string|max:255',
            'tahun_lulus' => 'required|integer|min:2000|max:2030',
            'no_hp' => 'required|string|max:20',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ayah' => 'required|string|max:255',
            'pekerjaan_ibu' => 'required|string|max:255',
            'alamat_orangtua' => 'required|string',
            'no_hp_orangtua' => 'required|string|max:20',
            'berkas_foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'berkas_kk' => 'required|file|mimes:pdf,jpg,png|max:5120',
            'berkas_ijazah' => 'required|file|mimes:pdf,jpg,png|max:5120',
        ]);

        $calonSiswa = CalonSiswa::create(array_merge($request->only([
            'nama_lengkap', 'nisn', 'tempat_lahir', 'tanggal_lahir', 
            'jenis_kelamin', 'agama', 'alamat', 'asal_sekolah', 'tahun_lulus', 'no_hp'
        ]), ['user_id' => Auth::id()]));

        OrangtuaPPDB::create([
            'calon_siswa_id' => $calonSiswa->id,
            'nama_ayah' => $request->nama_ayah,
            'nama_ibu' => $request->nama_ibu,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'alamat' => $request->alamat_orangtua,
            'no_hp' => $request->no_hp_orangtua,
        ]);

        $fotoPath = $request->file('berkas_foto')->store('berkas/ppdb/foto', 'public');
        $kkPath = $request->file('berkas_kk')->store('berkas/ppdb/kk', 'public');
        $ijazahPath = $request->file('berkas_ijazah')->store('berkas/ppdb/ijazah', 'public');

        Pendaftaran::create([
            'calon_siswa_id' => $calonSiswa->id,
            'berkas_foto' => $fotoPath,
            'berkas_kk' => $kkPath,
            'berkas_ijazah' => $ijazahPath,
        ]);

        return redirect()->route('siswa.dashboard')->with('success', 'Pendaftaran berhasil disubmit! Tunggu verifikasi admin.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nisn' => 'required|string|unique:calon_siswas,nisn',
            'tempat_lahir' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:Pria,Wanita',
            'agama' => 'required|string|max:50',
            'alamat' => 'required|string',
            'asal_sekolah' => 'required|string|max:255',
            'tahun_lulus' => 'required|integer|min:2000|max:2030',
            'no_hp' => 'required|string|max:20',
            'nama_ayah' => 'required|string|max:255',
            'nama_ibu' => 'required|string|max:255',
            'pekerjaan_ayah' => 'required|string|max:255',
            'pekerjaan_ibu' => 'required|string|max:255',
            'alamat_orangtua' => 'required|string',
            'no_hp_orangtua' => 'required|string|max:20',
            'berkas_foto' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'berkas_kk' => 'required|file|mimes:pdf,jpg,png|max:5120',
            'berkas_ijazah' => 'required|file|mimes:pdf,jpg,png|max:5120',
        ]);

        $calonSiswa = CalonSiswa::create($request->only([
            'nama_lengkap', 'nisn', 'tempat_lahir', 'tanggal_lahir', 
            'jenis_kelamin', 'agama', 'alamat', 'asal_sekolah', 'tahun_lulus', 'no_hp'
        ]));

        OrangtuaPPDB::create([
            'calon_siswa_id' => $calonSiswa->id,
            'nama_ayah' => $request->nama_ayah,
            'nama_ibu' => $request->nama_ibu,
            'pekerjaan_ayah' => $request->pekerjaan_ayah,
            'pekerjaan_ibu' => $request->pekerjaan_ibu,
            'alamat' => $request->alamat_orangtua,
            'no_hp' => $request->no_hp_orangtua,
        ]);

        $fotoPath = $request->file('berkas_foto')->store('berkas/ppdb/foto', 'public');
        $kkPath = $request->file('berkas_kk')->store('berkas/ppdb/kk', 'public');
        $ijazahPath = $request->file('berkas_ijazah')->store('berkas/ppdb/ijazah', 'public');

        Pendaftaran::create([
            'calon_siswa_id' => $calonSiswa->id,
            'berkas_foto' => $fotoPath,
            'berkas_kk' => $kkPath,
            'berkas_ijazah' => $ijazahPath,
        ]);

        return redirect()->route('ppdb.index')->with('success', 'Pendaftaran berhasil! Tunggu pengumuman.');
    }

    public function adminIndex()
    {
        $pendaftarans = Pendaftaran::with('calonSiswa.orangtua')->paginate(10);
        return view('ppdb.admin.dashboard', compact('pendaftarans'));
    }

    public function adminUpdateStatus(Request $request, Pendaftaran $pendaftaran)
    {
        $request->validate([
            'status' => 'required|in:Lulus,Tidak Lulus',
        ]);

        $pendaftaran->update(['status' => $request->status]);

        return redirect()->route('ppdb.admin.index')->with('success', 'Status updated.');
    }

    public function pengumuman()
    {
        $lulus = Pendaftaran::where('status', 'Lulus')->with('calonSiswa')->latest()->take(50)->get();
        return view('ppdb.pengumuman', compact('lulus'));
    }

    public function adminShow(Pendaftaran $pendaftaran)
    {
        $pendaftaran->load('calonSiswa.orangtua');
        return view('ppdb.admin.show', compact('pendaftaran'));
    }

    public function adminDestroy(Pendaftaran $pendaftaran)
    {
        // Delete files
        if ($pendaftaran->berkas_foto) Storage::disk('public')->delete($pendaftaran->berkas_foto);
        if ($pendaftaran->berkas_kk) Storage::disk('public')->delete($pendaftaran->berkas_kk);
        if ($pendaftaran->berkas_ijazah) Storage::disk('public')->delete($pendaftaran->berkas_ijazah);
        
        $pendaftaran->calonSiswa->orangtua()->delete();
        $pendaftaran->calonSiswa->delete();
        $pendaftaran->delete();

        return redirect()->route('ppdb.admin.index')->with('success', 'Data dihapus.');
    }
}
