<?php

namespace App\Http\Controllers;

use App\Models\Alat;
use App\Models\Log;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

use function Symfony\Component\Clock\now;

class PeminjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = Peminjaman::with('alat')->get();
        $alat = Alat::where('status', 'tersedia')->get();
        return view('peminjaman.index', compact('data', 'alat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $r)
    {
            Peminjaman::create([
            'id_alat'=>$r->id_alat,
            'nama_peminjam'=>$r->nama_peminjam,
            'tgl_pinjam'=>$r->tgl_pinjam,
            'tgl_kembali'=>null,
            'status'=>'belum kembali',
        ]);

        Alat::where('id', $r->id_alat)
            ->update(['status' => 'dipinjam']);
        Log::create(['aktivitas'=>'pinjam alat']);
        return back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    public function kembali($id) {
    $p = Peminjaman::find($id);

    $p->update([
        'tgl_kembali' => now(),
        'status' => 'selesai',
    ]);


         Alat::where('id', $p->id_alat)
            ->update(['status' => 'tersedia']);
        Log::create(['aktivitas'=>'kembaikan alat']);
        return back();        
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
