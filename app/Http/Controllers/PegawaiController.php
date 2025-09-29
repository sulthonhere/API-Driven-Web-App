<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pegawai;
use Dotenv\Exception\ValidationException;
use Exception;

class PegawaiController extends Controller
{
    public function index(){
        // $divisis = DB::table('view_divisi_pegawai')->get();
        $divisis = DB::table('divisi')->select('id_div', 'nama_div')->distinct()->get();


        return view('pegawai', ['divisis' => $divisis]);
    }
}
