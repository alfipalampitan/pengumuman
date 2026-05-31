<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Imports\SantriImport;
use Maatwebsite\Excel\Facades\Excel;

class SantriController extends Controller
{
    public function check(Request $request)
    {
        // Validasi input
        $request->validate([
            'nisn' => 'required',
            'tanggal_lahir' => 'required',
        ]);

        // Ambil setting
        $setting = Setting::first();

        // Cek apakah pengumuman dibuka
        if (!$setting || !$setting->is_open) {

            return response()->json([
                'success' => false,
                'message' => 'Pengumuman belum dibuka.'
            ]);
        }

        // Cari data santri
        $santri = Santri::where('nisn', $request->nisn)
            ->where('tanggal_lahir', $request->tanggal_lahir)
            ->first();

        // Jika data tidak ditemukan
        if (!$santri) {

            return response()->json([
                'success' => false,
                'message' => 'Data tidak ditemukan.'
            ]);
        }

        // Return data
        return response()->json([
            'success' => true,
            'data' => $santri
        ]);
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new SantriImport, $request->file('file'));

        return back()->with('success', 'Data berhasil diimport.');
    }
}
