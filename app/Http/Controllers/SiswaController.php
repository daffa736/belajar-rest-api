<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Exception;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siswa = Siswa::latest()->paginate(5);
        return response()->json([
            'status' =>'success',
            'massage' => 'data berhasil di ambil',
            'data' => $siswa
        ],200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
       $request->validate([
        'nama' => ['required','string','max:12'],
        'kelas' => ['required','string','max:12'],
        'jk' => ['required','string','max:12']
       ]);

        Siswa::create([
            'nama' => $request->nama,
            'kelas' => $request->kelas,
            'jk' => $request->jk
        ]);

         return response()->json([
                'status' => 'success',
                'massage' => 'Berhasil menambahkan data'
            ],201);

        }catch(\Exception $e){
            return response()->json([
                'status' => 'Gaga',
                'massage' => 'Gagal Menambahkan Data, ' . $e->getMessage()
            ],500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Siswa $siswa)
    {
         $siswa = Siswa::findOrFail($siswa->id);
        if(!$siswa){
            return response()->json([
                'status' => 'Gagal',
                'massage' => 'Data Tidak ditemukan',
            ],404);
        }

        return response()->json([
            'status' => 'berhasil',
            'massage' => 'data ditemukan',
            'data' => $siswa
        ],200);
    }

    /**
     * Update the specified resource in storage.
    */
    public function update(Request $request, Siswa $siswa)
    {
        $s = Siswa::findOrFail($siswa->id);
        if(!$s){
            return response()->json([
                'status' => 'Gagal',
                'massage' => 'Data Tidak ditemukan',
            ],404);
        }

        $validasi = $request->validate([
            'nama' => ['required','string','max:12'],
            'kelas' => ['required','string','max:12'],
            'jk' => ['required','string','max:12'],
        ]);
        $s->update($validasi);
           return response()->json([
            'status' => 'berhasil',
            'massage' => 'data diperbarui',
            'data' => $s
        ],200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Siswa $siswa)
    {
        $s = Siswa::findOrFail($siswa->id);
          if(!$s){
            return response()->json([
                'status' => 'Gagal',
                'massage' => 'Data Tidak ditemukan',
            ],404);
        }
         $s->delete();
           return response()->json([
            'status' => 'berhasil',
            'massage' => 'data dihapus',
        ],200);
    }
}
