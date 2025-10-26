<?php

namespace App\Http\Controllers;

use App\Models\Pengunjung;
use GrahamCampbell\ResultType\Success;
use Illuminate\Http\Request;

class PengunjungController extends Controller
{
    public function index()
    {
        $pengunjungs = Pengunjung::all();
        return view ('pages.pengunjung.index',[
        'pengunjungs' => $pengunjungs,
        ]);
    }

    public function create ()
    {
    return view ('pages.pengunjung.create');
    }

    public function store(Request $request)
    {
        $validateData = $request->validate([
            'nama_tamu' => ['required', 'max:100'],
            'email_tamu' => ['required', 'max:100'],
            'telp' => ['nullable', 'max:15'],
            'tanggal_kunjungan' => ['required', 'string'],
            'tujuan_kunjungan' => ['required', 'max:100'],
            'status_reservasi' => ['required', 'max:100']
        ]);

        Pengunjung::create($validateData);

        return redirect ('/pengunjung')->with('success', 'Berhasil menambahkan data');
    }

    public function edit ($id)
    {
    $pengunjungs = Pengunjung::findOrFail($id);
    
    return view('pages.pengunjung.edit', [
        'pengunjung' => $pengunjungs,
    ]);
}

public function update(Request $request, $id)
{
    $validateData = $request->validate([
            'nama_tamu' => ['required', 'max:100'],
            'email_tamu' => ['required', 'max:100'],
            'telp' => ['nullable', 'max:15'],
            'tanggal_kunjungan' => ['required', 'string'],
            'tujuan_kunjungan' => ['required', 'max:100'],
            'status_reservasi' => ['required', 'max:100']
        ]);

        Pengunjung::findOrFail($id)->update($validateData);

        return redirect ('/pengunjung')->with('success', 'Berhasil mengubah data');
}

public function destroy($id)
{
    $pengunjungs = Pengunjung::findOrFail($id);
    $pengunjungs->delete();
    
    return redirect('/pengunjung')->with('success', 'Berhasil menghapus data');
}
}
