<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profil;
use App\Models\Berita;
use App\Models\Pengumuman;
use App\Models\Galeri;
use App\Models\Kontak;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Users
        User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
        ]);

        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Profil
        Profil::create([
            'sejarah' => 'SD Negeri 02 Karangduren berlokasi di Desa Karangduren. Sekolah ini didirikan pada tahun 1982 untuk menyediakan sarana pendidikan dasar bagi anak-anak di lingkungan sekitar. Seiring berjalannya waktu, sekolah terus berkembang dengan menambahkan fasilitas belajar yang memadai serta meningkatkan kompetensi para pengajar guna menghasilkan lulusan yang cerdas dan berbudi pekerti luhur.',
            'visi' => 'Terwujudnya Generasi yang Cerdas, Terampil, Berkarakter Mulia, dan Berwawasan Lingkungan Berlandaskan Iman dan Taqwa.',
            'misi' => "1. Menyelenggarakan proses pembelajaran yang inovatif, efektif, dan menyenangkan.\n2. Menumbuhkembangkan kebiasaan ibadah sesuai dengan agama masing-masing.\n3. Menanamkan karakter disiplin, jujur, toleran, dan cinta tanah air.\n4. Membiasakan budaya hidup bersih, sehat, dan peduli terhadap pelestarian lingkungan hidup.\n5. Meningkatkan keterampilan vokasional siswa melalui kegiatan ekstrakurikuler terprogram.",
            'tujuan' => "1. Mempersiapkan lulusan yang kompeten untuk melanjutkan ke jenjang pendidikan menengah.\n2. Mencapai prestasi akademik dan non-akademik di tingkat kecamatan maupun kabupaten.\n3. Mengaplikasikan nilai-nilai karakter bangsa dalam keseharian siswa baik di sekolah maupun di rumah.\n4. Menciptakan lingkungan sekolah yang asri, aman, nyaman, dan kondusif bagi pembelajaran.",
            'struktur_organisasi_image' => null,
        ]);

        // 3. Berita
        $beritas = [
            [
                'title' => 'SDN 02 Karangduren Raih Juara Umum Lomba Pramuka Tingkat Kecamatan',
                'category' => 'Prestasi',
                'author' => 'Admin Sekolah',
                'content' => 'Regu Pramuka SD Negeri 02 Karangduren berhasil meraih prestasi gemilang sebagai Juara Umum dalam Lomba Tingkat (LT) I Pramuka Penggalang yang diselenggarakan di Buper Kecamatan Karangduren pada tanggal 12-14 Juni 2026. Dengan perjuangan yang gigih, regu putra dan putri berhasil menyabet emas di cabang lomba pioneering, sandi-sandi, dan tali-temali. Kepala Sekolah mengungkapkan rasa bangganya terhadap dedikasi para siswa dan pembina pramuka sekolah.',
            ],
            [
                'title' => 'Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027 Dibuka',
                'category' => 'Pendaftaran',
                'author' => 'Panitia PPDB',
                'content' => 'SD Negeri 02 Karangduren secara resmi membuka pendaftaran bagi calon peserta didik baru untuk tahun ajaran 2026/2027. Pendaftaran gelombang pertama dimulai pada tanggal 1 Juli hingga 15 Juli 2026. Syarat pendaftaran antara lain akta kelahiran, kartu keluarga, dan pas foto 3x4. Sekolah kami menyediakan fasilitas kelas ber-AC, laboratorium komputer, perpustakaan digital, serta berbagai ekstrakurikuler menarik.',
            ],
            [
                'title' => 'Peringatan Hari Pendidikan Nasional Berlangsung Khidmat',
                'category' => 'Kegiatan',
                'author' => 'Guru Kelas V',
                'content' => 'Pada tanggal 2 Mei 2026, seluruh staf pendidik, karyawan, dan siswa SD Negeri 02 Karangduren melaksanakan upacara bendera memperingati Hari Pendidikan Nasional. Dalam pidatonya, Kepala Sekolah menyampaikan pesan dari Kementerian Pendidikan mengenai pentingnya merdeka belajar dan pembentukan karakter Pancasila. Upacara ini juga dimeriahkan dengan pentas seni tari tradisional yang dibawakan oleh siswi kelas IV dan V.',
            ]
        ];

        foreach ($beritas as $b) {
            Berita::create([
                'title' => $b['title'],
                'slug' => Str::slug($b['title']),
                'category' => $b['category'],
                'author' => $b['author'],
                'content' => $b['content'],
                'thumbnail' => null,
            ]);
        }

        // 4. Pengumuman
        Pengumuman::create([
            'title' => 'Pembagian Rapor Semester Genap Tahun Ajaran 2025/2026',
            'content' => 'Diberitahukan kepada seluruh orang tua / wali murid kelas I - VI bahwa pembagian rapor semester genap akan dilaksanakan pada hari Jumat, 26 Juni 2026, mulai pukul 08.00 WIB di ruang kelas masing-masing. Diharapkan kehadiran orang tua murid secara langsung tanpa diwakilkan.',
        ]);

        Pengumuman::create([
            'title' => 'Jadwal Libur Akhir Semester Genap',
            'content' => 'Berdasarkan kalender akademik sekolah, libur akhir semester genap tahun ajaran 2025/2026 akan dimulai pada tanggal 27 Juni hingga 12 Juli 2026. Kegiatan belajar mengajar tahun ajaran baru 2026/2027 akan dimulai kembali pada hari Senin, 13 Juli 2026.',
        ]);

        // 5. Galeri
        $galeris = [
            [
                'caption' => 'Keseruan anak-anak saat mengikuti Lomba Pramuka Penggalang',
                'album' => 'Kegiatan Pramuka',
            ],
            [
                'caption' => 'Upacara bendera memperingati Hari Kemerdekaan RI ke-80',
                'album' => 'Upacara Bendera',
            ],
            [
                'caption' => 'Suasana belajar mengajar interaktif di Lab Komputer sekolah',
                'album' => 'Kegiatan Belajar',
            ],
            [
                'caption' => 'Kerja bakti bersama guru dan siswa menjaga kebersihan lingkungan sekolah',
                'album' => 'Kebersihan Lingkungan',
            ]
        ];

        foreach ($galeris as $g) {
            Galeri::create([
                'image' => 'default_gallery.jpg', // we can display a default or generated image, let's create a beautiful helper or static image.
                'caption' => $g['caption'],
                'album' => $g['album'],
            ]);
        }

        // 6. Kontak (Messages)
        Kontak::create([
            'nama' => 'Budi Santoso',
            'email' => 'budis@gmail.com',
            'pesan' => 'Halo Admin, saya ingin menanyakan apakah ada biaya pendaftaran untuk PPDB tahun ini? Terima kasih.',
        ]);

        Kontak::create([
            'nama' => 'Siti Aminah',
            'email' => 'sitiaminah@yahoo.com',
            'pesan' => 'Selamat siang, kapan jadwal latihan ekskul drumband dimulai kembali setelah liburan selesai?',
        ]);
    }
}
