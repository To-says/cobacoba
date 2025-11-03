<?php

namespace App\Http\Controllers;

// Namespace menunjukkan lokasi file controller ini dalam struktur Laravel
// Semua controller disimpan di dalam folder App\Http\Controllers

use App\Models\post; 
// Import model "post" agar bisa digunakan di dalam controller ini
// Model berfungsi untuk menghubungkan logika dengan data (biasanya database)

class BlogController extends Controller
{
    // -----------------------------------------------------------------
    // Fungsi private getPosts() hanya digunakan di dalam controller ini
    // Fungsinya untuk menyediakan data dummy (sementara) berupa daftar post
    // -----------------------------------------------------------------
    private function getPosts()
    {
        return [
            ['id' => 1, 'title' => 'UBG', 'content' => 'komputer'],
            ['id' => 2, 'title' => 'unram', 'content' => 'teknik sipil'],
            ['id' => 3, 'title' => 'uin', 'content' => 'agama'],
        ];
    }

    // -----------------------------------------------------------------
    // Fungsi untuk menampilkan halaman utama (home)
    // -----------------------------------------------------------------
    public function home()
    {
        // Mengambil data dari model "post"
        // post::data() → memanggil fungsi statis di model post yang berisi daftar postingan
        $posts = post::data();

        // Menghitung jumlah postingan total menggunakan fungsi count() dari model
        $totalposts = post::count();

        // Mengirimkan data $posts dan $totalposts ke view 'home.blade.php'
        // compact('posts', 'totalposts') artinya membuat array ['posts' => $posts, 'totalposts' => $totalposts]
        return view('home', compact('posts', 'totalposts'));
    }

    // -----------------------------------------------------------------
    // Fungsi untuk menampilkan satu postingan berdasarkan ID (halaman detail)
    // -----------------------------------------------------------------
    public function show($id)
    {
        // Mengambil semua data posting dari fungsi getPosts()
        $posts = $this->getPosts();

        // Menggunakan helper collect() untuk mencari data berdasarkan 'id'
        // firstWhere berarti ambil data pertama yang sesuai dengan kondisi
        $post = collect($posts)->firstWhere('id', (int)$id);

        // Jika tidak ditemukan, tampilkan halaman 404 (not found)
        if (!$post) {
            abort(404);
        }

        // Jika ditemukan, kirimkan data $post ke view 'post.blade.php'
        return view('post', compact('post'));
    }

    // -----------------------------------------------------------------
    // Fungsi untuk menampilkan halaman "About"
    // -----------------------------------------------------------------
    public function about()
    {
        // Data statis berupa informasi penulis/blog
        $info = [
            'name' => 'deva',
            'bio' => 'penulis.'
        ];

        // Kirim data $info ke view 'about.blade.php'
        return view('about', compact('info'));
    }
}
