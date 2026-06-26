<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use App\Models\Berita;
use App\Models\Pengumuman;
use App\Models\Galeri;
use App\Models\Kontak;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $profil = Profil::first();
        $beritas = Berita::orderBy('created_at', 'desc')->take(3)->get();
        $pengumumans = Pengumuman::orderBy('created_at', 'desc')->take(5)->get();
        
        return view('home', compact('profil', 'beritas', 'pengumumans'));
    }

    public function profil()
    {
        $profil = Profil::first();
        return view('profil', compact('profil'));
    }

    public function galeri(Request $request)
    {
        $selectedAlbum = $request->query('album');
        $albums = Galeri::select('album')->distinct()->whereNotNull('album')->pluck('album');
        
        $query = Galeri::orderBy('created_at', 'desc');
        if ($selectedAlbum) {
            $query->where('album', $selectedAlbum);
        }
        $galeris = $query->get();

        return view('galeri', compact('galeris', 'albums', 'selectedAlbum'));
    }

    public function berita(Request $request)
    {
        $search = $request->query('search');
        $query = Berita::orderBy('created_at', 'desc');
        
        if ($search) {
            $query->where('title', 'like', '%' . $search . '%')
                  ->orWhere('content', 'like', '%' . $search . '%')
                  ->orWhere('category', 'like', '%' . $search . '%');
        }
        
        $beritas = $query->paginate(6);
        return view('berita', compact('beritas', 'search'));
    }

    public function beritaDetail($slug)
    {
        $berita = Berita::where('slug', $slug)->firstOrFail();
        $rekomendasi = Berita::where('id', '!=', $berita->id)->orderBy('created_at', 'desc')->take(3)->get();
        
        return view('berita-detail', compact('berita', 'rekomendasi'));
    }

    public function pengumuman()
    {
        $pengumumans = Pengumuman::orderBy('created_at', 'desc')->paginate(10);
        return view('pengumuman', compact('pengumumans'));
    }

    public function kontak()
    {
        return view('kontak');
    }

    public function storeKontak(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pesan' => 'required|string|min:5',
        ]);

        Kontak::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'pesan' => $request->pesan,
        ]);

        return redirect()->back()->with('success', 'Pesan Anda telah berhasil dikirim. Terima kasih!');
    }
}
