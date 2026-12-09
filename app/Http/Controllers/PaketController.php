<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paket;

class PaketController extends Controller
{
    public function index ()
    {
        $paket = Paket::orderBy('id_paket','desc')->get();
        $totalPaket = Paket::count();
        $paketDiproses = Paket::where('status','Diproses')->count();

        return view('index',compact('paket','totalPaket','paketDiproses'));
    }
    public function create() 
    {
        return view('tambah');
    }
    public function store(Request $request) 
    {
        Paket::create([
            'id_paket' => $request->id_paket,
            'kode_resi' => $request -> kode_resi,
            'nama_pengirim' => $request -> nama_pengirim,
            'tujuan_kode' => $request-> tujuan_kode,
            'berat_kg' => $request -> berat_kg,
            'tanggal_kirim' => $request -> tanggal_kirim,
            'status' => $request -> status ??'Diproses',
        ]);

        $validated = $request ->validate([
        'kode_resi' => 'required|unique:tb_paket,kode_resi',
        'nama_pengirim' => 'required',
        'tujuan_kota' => 'required',
        'berat_kg' => 'required|integer|min:1',
        'tanggal_kirim' => 'required|date',
    ]);

    
        return redirect('/paket')->with('succes','Data paket berhasil ditambahkan!');
    }

    public function destroy($id) 
    {
        $paket = Paket::findOrFail($id);
        $paket->delete();

        return redirect('/paket')->with('success', 'Data paket berhasil dihapus!');
    }

}