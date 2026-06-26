<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Profil;
use App\Models\Berita;
use App\Models\Pengumuman;
use App\Models\Galeri;
use App\Models\Kontak;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // Dashboard stats
    public function index()
    {
        $stats = [
            'berita' => Berita::count(),
            'galeri' => Galeri::count(),
            'kontak' => Kontak::count(),
            'pengumuman' => Pengumuman::count(),
        ];

        // get recent activity
        $recent_messages = Kontak::orderBy('created_at', 'desc')->take(5)->get();
        $recent_news = Berita::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_messages', 'recent_news'));
    }

    // Kelola Profil
    public function profil()
    {
        $profil = Profil::first();
        if (!$profil) {
            $profil = Profil::create([
                'sejarah' => '',
                'visi' => '',
                'misi' => '',
                'tujuan' => '',
            ]);
        }
        return view('admin.profil', compact('profil'));
    }

    public function updateProfil(Request $request)
        {
            $profil = Profil::first();

            if (!$profil) {
                $profil = new Profil();
            }

            $request->validate([
                'sejarah' => 'required|string',
                'visi' => 'required|string',
                'misi' => 'required|string',
                'tujuan' => 'required|string',
                'struktur_organisasi_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            $profil->sejarah = $request->sejarah;
            $profil->visi = $request->visi;
            $profil->misi = $request->misi;
            $profil->tujuan = $request->tujuan;

            // Hapus gambar
            if ($request->has('hapus_struktur') && $request->hapus_struktur == 1) {
                if ($profil->struktur_organisasi_image) {
                    Storage::disk('public')->delete($profil->struktur_organisasi_image);
                    $profil->struktur_organisasi_image = null;
                    $profil->save();
                }

                return back()->with('success', 'Gambar berhasil dihapus.');
            }

            // Upload gambar baru
            if (
                $request->hasFile('struktur_organisasi_image') &&
                $request->file('struktur_organisasi_image')->isValid()
            ) {
                if ($profil->struktur_organisasi_image) {
                    Storage::disk('public')->delete($profil->struktur_organisasi_image);
                }

                $file = $request->file('struktur_organisasi_image');
                $filename = time() . '.' . $file->getClientOriginalExtension();
                $destination = storage_path('app/public/profil');

                if (!file_exists($destination)) {
                    mkdir($destination, 0777, true);
                }

                $file->move($destination, $filename);

                $profil->struktur_organisasi_image = 'profil/' . $filename;
            }

            $profil->save();

            return back()->with('success', 'Profil sekolah berhasil diperbarui.');
        }

    // Kelola Berita
    public function berita()
    {
        $beritas = Berita::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.berita.index', compact('beritas'));
    }

    public function createBerita()
    {
        return view('admin.berita.create');
    }

    public function storeBerita(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'author' => 'required|string|max:100',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $berita = new Berita();
        $berita->title = $request->title;
        $berita->slug = Str::slug($request->title) . '-' . time();
        $berita->category = $request->category;
        $berita->author = $request->author;
        $berita->content = $request->content;

        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('berita', 'public');
            $berita->thumbnail = $path;
        }

        $berita->save();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diterbitkan.');
    }

    public function editBerita($id)
    {
        $berita = Berita::findOrFail($id);
        return view('admin.berita.edit', compact('berita'));
    }

    public function updateBerita(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'author' => 'required|string|max:100',
            'content' => 'required|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $berita->title = $request->title;
        // Regenerate slug if title changed, or keep it
        if ($berita->title !== $request->title) {
            $berita->slug = Str::slug($request->title) . '-' . time();
        }
        $berita->category = $request->category;
        $berita->author = $request->author;
        $berita->content = $request->content;

    if (
        $request->hasFile('thumbnail') &&
        $request->file('thumbnail')->isValid()
        ) {
        if ($berita->thumbnail) {
            Storage::disk('public')->delete($berita->thumbnail);
        }

        $file = $request->file('thumbnail');

        $filename = time() . '.' . $file->getClientOriginalExtension();

        $destination = storage_path('app/public/berita');

        if (!file_exists($destination)) {
            mkdir($destination, 0777, true);
        }

        $file->move($destination, $filename);

        $berita->thumbnail = 'berita/' . $filename;
    }

        $berita->save();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroyBerita($id)
    {
        $berita = Berita::findOrFail($id);
        if ($berita->thumbnail) {
            Storage::disk('public')->delete($berita->thumbnail);
        }
        $berita->delete();

        return redirect()->route('admin.berita.index')->with('success', 'Berita berhasil dihapus.');
    }

    // Kelola Galeri
    public function galeri()
    {
        $galeris = Galeri::orderBy('created_at', 'desc')->paginate(12);
        return view('admin.galeri.index', compact('galeris'));
    }

    public function storeGaleri(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:4096',
            'caption' => 'nullable|string|max:255',
            'album' => 'nullable|string|max:100',
        ]);

        $galeri = new Galeri();
        $galeri->caption = $request->caption;
        $galeri->album = $request->album ?: 'Umum';

        if (
            $request->hasFile('image') &&
            $request->file('image')->isValid()
        ) {
            $file = $request->file('image');

            $filename = time() . '.' . $file->getClientOriginalExtension();

            $destination = storage_path('app/public/galeri');

            if (!file_exists($destination)) {
                mkdir($destination, 0777, true);
            }

            $file->move($destination, $filename);

            $galeri->image = 'galeri/' . $filename;
        }

        $galeri->save();

        return redirect()
            ->route('admin.galeri.index')
            ->with('success', 'Foto berhasil ditambahkan ke galeri.');
    }

    public function destroyGaleri($id)
    {
        $galeri = Galeri::findOrFail($id);
        if ($galeri->image && $galeri->image !== 'default_gallery.jpg') {
            Storage::disk('public')->delete($galeri->image);
        }
        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto berhasil dihapus.');
    }

    public function updateGaleri(Request $request, $id)
    {
        $galeri = Galeri::findOrFail($id);

        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:4096',
            'caption' => 'nullable|string|max:255',
            'album' => 'nullable|string|max:100',
        ]);

        $galeri->caption = $request->caption;
        $galeri->album = $request->album ?: 'Umum';

        if ($request->hasFile('image')) {
            if ($galeri->image && $galeri->image !== 'default_gallery.jpg') {
                Storage::disk('public')->delete($galeri->image);
            }
            $path = $request->file('image')->store('galeri', 'public');
            $galeri->image = $path;
        }

        $galeri->save();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    // Kelola Pengumuman
    public function pengumuman()
    {
        $pengumumans = Pengumuman::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.pengumuman.index', compact('pengumumans'));
    }

    public function storePengumuman(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Pengumuman::create([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diterbitkan.');
    }

    public function updatePengumuman(Request $request, $id)
    {
        $pengumuman = Pengumuman::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $pengumuman->update([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroyPengumuman($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        $pengumuman->delete();

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus.');
    }

    // Kelola Kontak (Pesan)
    public function kontak()
    {
        $kontaks = Kontak::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.kontak.index', compact('kontaks'));
    }

    public function destroyKontak($id)
    {
        $kontak = Kontak::findOrFail($id);
        $kontak->delete();

        return redirect()->route('admin.kontak.index')->with('success', 'Pesan berhasil dihapus.');
    }

    // User Management (Super Admin Only)
    public function users()
    {
        if (auth()->user()->role !== 'super_admin') {
            abort(403, 'Hanya Super Admin yang dapat mengakses halaman ini.');
        }

        $users = User::orderBy('name', 'asc')->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function storeUser(Request $request)
    {
        if (auth()->user()->role !== 'super_admin') {
            abort(403, 'Hanya Super Admin yang dapat mengakses halaman ini.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|string|in:super_admin,admin',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil ditambahkan.');
    }

    public function destroyUser($id)
    {
        if (auth()->user()->role !== 'super_admin') {
            abort(403, 'Hanya Super Admin yang dapat mengakses halaman ini.');
        }

        $user = User::findOrFail($id);

        if ($user->id === auth()->user()->id) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus.');
    }
}
