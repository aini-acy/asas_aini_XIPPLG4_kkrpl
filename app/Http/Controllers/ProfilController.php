<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profil;
use Illuminate\Support\Facades\File;

class ProfilController extends Controller
{
    public function index()
    {
        $profils = Profil::all();
        return view('profil', compact('profils'));
    }

    public function create()
    {
        return view('tambah-profil');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'jurusan' => 'required',
            'telepon' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['nama', 'email', 'jurusan', 'telepon']);

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/profil'), $namaFile);
            $data['foto'] = $namaFile;
        }

        Profil::create($data);

        return redirect()->route('profil.index')->with('success', 'Profil baru berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $profil = Profil::findOrFail($id);
        return view('edit-profil', compact('profil'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email',
            'jurusan' => 'required',
            'telepon' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $profil = Profil::findOrFail($id);
        $data = $request->only(['nama', 'email', 'jurusan', 'telepon']);

        if ($request->hasFile('foto')) {
            if ($profil->foto && File::exists(public_path('images/profil/' . $profil->foto))) {
                File::delete(public_path('images/profil/' . $profil->foto));
            }
            $file = $request->file('foto');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('images/profil'), $namaFile);
            $data['foto'] = $namaFile;
        }

        $profil->update($data);

        return redirect()->route('profil.index')->with('success', 'Profil berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $profil = Profil::findOrFail($id);
        if ($profil->foto && File::exists(public_path('images/profil/' . $profil->foto))) {
            File::delete(public_path('images/profil/' . $profil->foto));
        }
        $profil->delete();

        return redirect()->route('profil.index')->with('success', 'Profil berhasil dihapus!');
    }
}
