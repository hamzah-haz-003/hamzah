<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Bawaan Laravel
Route::get('/', function () {
    return view('welcome');
});

// 1. Dasar Routing (Halaman 23)
Route::get('foo', function () {
    return 'Hello World';
});

// // 2. Route Parameter (Halaman 23)
// Route::get('user/{id}', function ($id) {
//     return 'User '.$id;
// });

// Route::get('posts/{post}/comments/{comment}', function ($postId, $commentId) {
//     //
// });

// // 3. Redirect Route (Halaman 25)
// Route::redirect('/here', '/there');

// // 4. Route View (Halaman 26)
// Route::view('/welcome', 'welcome');
// Route::view('/welcome', 'welcome', ['name' => 'Taylor']);

// // 5. Parameter Opsional (Halaman 26)
// Route::get('user/{name?}', function ($name = null) {
//     return $name;
// });

// Route::get('user/{name?}', function ($name = 'John') {
//     return $name;
// });

// // 6. Regular Expression Constraints (Halaman 27)
// Route::get('user/{name}', function ($name) {
//     //
// })->where('name', '[A-Za-z]+');

// Route::get('user/{id}', function ($id) {
//     //
// })->where('id', '[0-9]+');

// Route::get('user/{id}/{name}', function ($id, $name) {
//     //
// })->where(['id' => '[0-9]+', 'name' => '[a-z]+']);


// ==========================================
// ACARA 4: Named Route & Group Routing
// ==========================================

// 1. Named Route (Halaman 31)
Route::get('user/profile', function () {
    return 'Ini adalah halaman Profile Pengguna';
})->name('profile');

// Rute bantuan untuk mengetes Named Route (Halaman 32)
// Saat diakses, rute ini akan menghasilkan URL dari rute bernama 'profile' di atas
Route::get('tes-route', function() {
    $url = route('profile');
    return "Jika memanggil nama 'profile', URL aslinya adalah: " . $url;
});

// 2. Route Group dengan Prefix / Awalan (Halaman 34)
Route::prefix('admin')->group(function () {
    
    // Rute ini URL aslinya menjadi: /admin/users
    Route::get('users', function () {
        return 'Ini adalah halaman Users di dalam grup Admin';
    });

    // Rute ini URL aslinya menjadi: /admin/pengaturan
    Route::get('pengaturan', function () {
        return 'Ini adalah halaman Pengaturan di dalam grup Admin';
    });

});

// Catatan untuk Laporan: 
// Materi Group Route untuk Middleware (Hal 33), Namespace (Hal 34), dan Domain (Hal 34)
// biasanya tidak bisa langsung dites tanpa membuat file Middleware/Domain aslinya terlebih dahulu.
// Jadi, yang dites di atas adalah Group Prefix yang paling mudah didemostrasikan.

