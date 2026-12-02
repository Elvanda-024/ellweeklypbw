<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index()
    {
        $datas = Mahasiswa::all();

        return view('mahasiswa', compact('datas'));
    }

    public function tambahmahasiswa()
    {
        return view('tambahmahasiswa');
    }

    public function inserttambahmahasiswa(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required|numeric|unique:mahasiswas,nim',
            'prodi' => 'required',
            'email' => 'required|email|unique:mahasiswas,email',
            'nohp' => 'required|numeric|unique:mahasiswas,nohp',
            'foto' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $foto = $request->file('foto')->store('foto-mahasiswa', 'public');

        Mahasiswa::create([
            'nama' => $request->nama,
            'nim' => $request->nim,
            'prodi' => $request->prodi,
            'email' => $request->email,
            'nohp' => $request->nohp,
            'foto' => $foto
        ]);

        return redirect()->route('datamahasiswa')
            ->with('success', 'Data mahasiswa berhasil ditambahkan!');
    }

    public function editmahasiswa($id)
    {
        $datas = Mahasiswa::all();
        $editData = Mahasiswa::findOrFail($id);

        return view('mahasiswa', compact('datas', 'editData'));
    }

    public function updatemahasiswa(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'nim' => 'required|numeric|unique:mahasiswas,nim,' . $id,
            'prodi' => 'required',
            'email' => 'required|email|unique:mahasiswas,email,' . $id,
            'nohp' => 'required|numeric|unique:mahasiswas,nohp,' . $id,
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        $mahasiswa->nama = $request->nama;
        $mahasiswa->nim = $request->nim;
        $mahasiswa->prodi = $request->prodi;
        $mahasiswa->email = $request->email;
        $mahasiswa->nohp = $request->nohp;

        if ($request->hasFile('foto')) {
            $fotoLama = $mahasiswa->foto;

            $mahasiswa->foto = $request->file('foto')
                ->store('foto-mahasiswa', 'public');

            if ($fotoLama) {
                Storage::disk('public')->delete($fotoLama);
            }
        }

        $mahasiswa->save();

        return redirect()->route('datamahasiswa')
            ->with('success', 'Data mahasiswa berhasil diperbarui!');
    }

    public function hapusmahasiswa($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        if ($mahasiswa->foto) {
            Storage::disk('public')->delete($mahasiswa->foto);
        }

        $mahasiswa->delete();

        return redirect()->route('datamahasiswa')
            ->with('success', 'Data mahasiswa berhasil dihapus!');
    }
}
