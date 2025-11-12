<?php

namespace App\Http\Controllers;

use App\Models\Komentar;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // Import untuk Str::limit

class AdminKomentarController extends Controller
{
    // Method untuk menampilkan daftar semua komentar
    public function index()
    {
        // Ambil semua komentar, eager load relasi 'news', dan urutkan dari yang terbaru
        $komentar_list = Komentar::with('news')
            ->orderBy('created_at', 'desc') 
            ->get();

        return view('admin.komentar.index', [
            'komentar_list' => $komentar_list
        ]);
    }

    // Method untuk menghapus komentar
    public function destroy(Komentar $komentar)
    {
        $komentar->delete();
        
        // Redirect kembali ke halaman daftar komentar
        return redirect()->route('admin.komentar.index')->with('success', 'Komentar berhasil dihapus!');
    }
}