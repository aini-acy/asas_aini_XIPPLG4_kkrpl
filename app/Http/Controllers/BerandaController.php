<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Beranda;
use App\Models\Guru;

class BerandaController extends Controller
{
    private function getBeranda()
    {
        $beranda = Beranda::first();

        if (!$beranda) {
            $beranda = Beranda::create([
                'judul' => 'Selamat Datang Di Jurusan PPLG',
                'subjudul' => '"Pengembangan Perangkat Lunak Dan Gim"',
                'tentang' => 'PPLG adalah jurusan yang fokus pada pengembangan perangkat lunak dan gim. Di sini, siswa belajar tentang pemrograman, desain, dan teknologi terkini.',
                'fasilitas_1' => 'Laboratorium Komputer',
                'fasilitas_2' => 'Ruang Belajar Nyaman',
                'fasilitas_3' => 'Akses Internet',
                'nama_siswa' => 'Aini Cahyaa',
                'kelas_siswa' => 'XI PPLG A',
                'jurusan_siswa' => 'PPLG',
            ]);
        }

        return $beranda;
    }

    public function index()
    {
        $beranda = $this->getBeranda();
        $gurus = Guru::take(3)->get();
        return view('dashboard', compact('beranda', 'gurus'));
    }

    public function edit()
    {
        $beranda = $this->getBeranda();
        return view('edit-beranda', compact('beranda'));
    }

    public function update(Request $request)
    {
        $beranda = $this->getBeranda();
        $beranda->update($request->only([
            'judul', 'subjudul', 'tentang',
            'fasilitas_1', 'fasilitas_2', 'fasilitas_3',
            'nama_siswa', 'kelas_siswa', 'jurusan_siswa'
        ]));

        return redirect()->route('beranda.index')->with('success', 'Konten Beranda berhasil diperbarui!');
    }
}
