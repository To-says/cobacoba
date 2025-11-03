<?php

use Illuminate\Support\Facades\Route; 
use App\Http\Controllers\BlogController; 

// -------------------------------------------------------------------
// Bagian ini memanggil class Route bawaan Laravel dan BlogController
// Route digunakan untuk mendefinisikan URL yang bisa diakses di web
// BlogController berisi logika untuk menangani setiap permintaan halaman
// -------------------------------------------------------------------

// Halaman utama (root) → URL: http://kelas1.test
// Ketika user membuka halaman utama, Laravel memanggil method "home" di BlogController
// ->name('home') memberikan nama untuk route ini agar bisa dipanggil dengan route('home')
Route::get('/', [BlogController::class, 'home'])->name('home');

// -------------------------------------------------------------------
// Rute tambahan untuk halaman lain
// -------------------------------------------------------------------

// URL: /home → memanggil fungsi home() di BlogController juga
Route::get('/home', [BlogController::class, 'home']);

// URL: /post/{id} → rute dinamis dengan parameter {id}
// Contoh: /post/1 atau /post/2 → akan dikirim ke fungsi show($id)
// Controller menerima nilai {id} dari URL untuk menampilkan postingan tertentu
Route::get('/post/{id}', [BlogController::class, 'show']);

// URL: /about → memanggil fungsi about() di BlogController
// Biasanya digunakan untuk menampilkan halaman "Tentang Blog" atau "Profil Pembuat"
Route::get('/about', [BlogController::class, 'about']);

// -------------------------------------------------------------------
// Contoh rute tambahan yang saat ini dikomentari (tidak dijalankan)
// -------------------------------------------------------------------

// Route::get('/kedua', function () {
//     // Jika diaktifkan, akan menampilkan view 'halamandua.blade.php'
//     return view('halamandua');
// });

// Route::get('/fitur', function () {
//     // Mengirim data 'nama' langsung dari route ke view 'fitur.blade.php'
//     // Data bisa ditampilkan di view menggunakan {{ $nama }}
//     return view('fitur', ['nama' => 'selamat datang lutfi']);
// });

// Route::get('/product/{id}', function ($id) {
//     // Contoh route dinamis lain untuk menampilkan detail produk berdasarkan ID
//     // Data $product dikirim ke view 'product.blade.php'
//     $product = [
//         'id' => $id,
//         'barang' => 'ticket',
//         'harga' => 100000
//     ];
//     return view('product', ['product' => $product]);
// });

// -------------------------------------------------------------------
// Kesimpulan:
// - Route digunakan untuk mengatur jalur URL aplikasi
// - Setiap route bisa mengarah ke controller atau langsung ke view
// - Parameter {id} memungkinkan route bersifat dinamis
// -------------------------------------------------------------------
