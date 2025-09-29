<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pegawai;
use Dotenv\Exception\ValidationException;
use Exception;

class PegawaiApiController extends Controller
{
    public function index(){
        $data = DB::table('view_divisi_pegawai')->get();

        return response()->json($data);
    }

    public function search($nama){
        $data = DB::table('view_divisi_pegawai')
            ->where('nama', 'like', '%' . $nama . "%")
            ->get();

        if ($data->isEmpty()) {
            return response()->json([
                'error' => 'Data pegawai tidak ditemukan.'
            ], 404);
        }
        
        return response()->json($data);
    }

    public function store(Request $request){
        try {
            $validated = $request->validate([
                'nama' => 'required|string|max:100',
                'email' => 'required|email|unique:pegawai,email',
                'id_div' => 'required|integer|exists:divisi,id_div'
            ]);
    
            $pegawai = Pegawai::create($validated);
    
            return response()->json([
                'message' => 'Data pegawai berhasil ditambahkan!',
                'data' => $pegawai
            ], 201);
        } catch (Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan pada server.']);
        }
    }

    public function update(Request $request, $id_peg){
        try {
            $validated = $request->validate([
                'nama' => 'required|string|max:100',
                'email' => 'required|email|unique:pegawai,email,' . $id_peg . ',id_peg',
                'id_div' => 'required|integer|exists:divisi,id_div'
            ]);
    
            $pegawai = Pegawai::findOrFail($id_peg);
    
            $pegawai->update($validated);
    
            return response()->json([
                'message' => 'Data pegawai berhasil diubah!',
                'data' => $pegawai
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan pada server.']);
        }
    }

    public function destroy($id_peg){
        try {
            $pegawai = Pegawai::findOrFail($id_peg);
            $pegawai->delete();
    
            return response()->json([
                'message' => 'Data pegawai berhasil dihapus!',
            ]);
        } catch (Exception $e) {
            return response()->json(['error' => 'Terjadi kesalahan pada server.']);
        }
    }
}
