<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Materi;
use App\Models\Orangtua;
use App\Models\PengumumanSekolah;
use App\Models\Siswa;
use App\Models\Tugas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     */
    public function index()
    {
        return view('home');
    }

    public function admin()
    {
        $siswa = Siswa::count();
        $guru = Guru::count();
        $kelas = Kelas::count();
        $mapel = Mapel::count();
        $siswaBaru = Siswa::orderByDesc('id')->take(5)->get();
        $pengaturan = \App\Models\Pengaturan::first();
        $pengumumanCount = \App\Models\PengumumanSekolah::count();
        $siswaBulanIni = Siswa::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();

        return view('pages.admin.dashboard', compact('siswa', 'guru', 'kelas', 'mapel', 'siswaBaru', 'pengaturan', 'pengumumanCount', 'siswaBulanIni'));
    }

    public function guru()
    {
        $guru = Guru::where('user_id', Auth::id())->first();

        if (!$guru) {
            return redirect()->route('login')->with('error', 'Data guru tidak ditemukan. Pastikan akun sudah terhubung.');
        }

        $materi = Materi::where('guru_id', $guru->id)->count();
        $jadwal = Jadwal::where('mapel_id', $guru->mapel_id)->get();
        $tugas = Tugas::where('guru_id', $guru->id)->count();
        $hari = Carbon::now()->locale('id')->isoFormat('dddd');

        return view('pages.guru.dashboard', compact('guru', 'materi', 'jadwal', 'hari', 'tugas'));
    }

    public function siswa()
    {
        // Coba cari siswa berdasarkan NIS
        $siswa = Siswa::where('nis', Auth::user()->nis)->first();

        // Jika tidak ditemukan, tampilkan pesan error agar tidak crash
        if (!$siswa) {
            return redirect()->route('login')->with('error', 'Data siswa tidak ditemukan. Pastikan NIS sudah terhubung dengan akun Anda.');
        }

        // Pastikan siswa punya kelas
        if (!$siswa->kelas_id) {
            return redirect()->route('login')->with('error', 'Siswa belum memiliki data kelas. Hubungi admin sekolah.');
        }

        $kelas = Kelas::find($siswa->kelas_id);

        if (!$kelas) {
            return redirect()->route('login')->with('error', 'Data kelas tidak ditemukan.');
        }

        $materi = Materi::where('kelas_id', $kelas->id)->limit(3)->get();
        $tugas = Tugas::where('kelas_id', $kelas->id)->limit(3)->get();
        $jadwal = Jadwal::where('kelas_id', $kelas->id)->get();
        $hari = Carbon::now()->locale('id')->isoFormat('dddd');
        $pengumumans = PengumumanSekolah::active()->get();

        return view('pages.siswa.dashboard', compact(
            'materi',
            'siswa',
            'kelas',
            'tugas',
            'jadwal',
            'hari',
            'pengumumans'
        ));
    }

    public function orangtua()
    {
        $orangtua = Orangtua::with('siswas.kelas')
            ->where('user_id', Auth::id())
            ->first();

        if (!$orangtua) {
            return redirect()->route('login')->with('error', 'Data orang tua tidak ditemukan. Pastikan akun sudah terhubung.');
        }

        $pengumumans = PengumumanSekolah::active()->get();

        return view('pages.orangtua.dashboard', compact('orangtua', 'pengumumans'));
    }
}
