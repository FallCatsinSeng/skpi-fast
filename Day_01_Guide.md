# Day 01 Guide

## 1. Install XAMPP
- Rubah konfigurasi file `php.ini`
- Uncomment extension `zip` dan `intl` (Catatan: teks sli tertulis 'int', mungkin maksudnya 'intl')

## 2. Install Composer 
- Pada saat instalasi jangan lupa checklist "add this PHP to your path" 
- Masuk command prompt (cmd) dan cek hasil instalasinya dengan perintah `composer -v` kemudian tekan enter

## 3. Memulai Project Laravel
- Masuk CMD buat folder project (sesuaikan pathnya) dengan perintah `mkdir nama_project` tekan enter 
- Masuk ke folder project yang telah dibuat tadi dengan perintah `cd nama_folder_project` tekan enter
- Ketikan perintah:
```bash
composer create-project laravel/laravel="12.*" .
```

## 4. Setting Workspace VS Code
- Install library `php-intelephense` package 
- Install library `laravel blade snippets` package 

## 5. Menjalankan Laravel
- Masuk terminal VS Code klik menu **Terminal > New Terminal** 
- Ketikan perintah `php artisan serve` tekan enter 
- Kemudian akses di browser melalui http://localhost:8000

## 6. Folder dan File yang Akan Paling Banyak Diakses
- `routes` -> folder yang berisi file dimana kita akan membuat routes 
- `resources` -> folder yang menampung folder `{css, js dan views}` dimana kode tampilan aplikasi dan library disimpan 
- `app` -> folder yang menampung file kode untuk controllers, models and providers 

## 7. Mengenal Routes 
- Masuk ke folder `routes -> web.php` 
- Tulis kode function berikut: 
```php
Route::get('/selamat-datang', function(){
    return ("Halo SWU");
});
```
- Kemudian akses di browser melalui http://localhost:8000/selamat-datang

## 8. Mengenal Blade Template 
- Masuk ke folder `resources -> views` 
- Buat folder baru bernama `movie`
- Buat file baru dengan nama `movie.blade.php`
- Akses file template yang sudah disediakan di link: https://github.com/ian888888-git/skpi_laravel/blob/main/movie_view_blade.txt
- Copy dan paste kode file templatenya didalam file `movie.blade.php` 

## 9. Membuat Routing ke `movie.blade.php`
- Masuk ke folder `routes`
- Buka file `web.php`
- Kemudian tuliskan function berikut: 
```php
Route::get('/movie', function(){
    return view('movie.movie');
});
```

## 10. Akses Template Movie melalui Controller 
- Tambahkan terminal baru pada VS Code anda  
- Kemudian pada terminal ketikan perintah:
```bash
php artisan make:controller MovieController --resource
```
- Akses dan buka file controller pada `\app\Http\Controllers\MovieController.php`
- Buat function index dengan mengetikan kode berikut: 
```php
function index(){
    return view('movie.movie');
}
```

- Modifikasi route yang mengarah ke template view movie dengan membuka file `\routes\web.php`

**Ganti function movie dari kode:** 
```php
Route::get('/movie', function(){
    return view('movie.movie');
});
```

**Menjadi kode:** 
```php
Route::get('/movie', [MovieController::class, 'index'])->name('movie.index');
```

## 11. Setup Database 
- Pastikan MySQL pada XAMPP anda sudah berjalan
- Setting koneksi datase dengan mengkonfigurasi file `.env` dengan mengaktifkan (uncomment) kode: 
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=moviedb
DB_USERNAME=root
DB_PASSWORD=
```
- Akses ke http://localhost/phpmyadmin
- Buat database `moviedb`
 
## 12. Laravel Migration 
- Pada terminal VS Code ketikan perintah `php artisan make:migration create_tm_movie_table`
- Edit file `xxxxxx_create_tm_movie_table.php` yang berada dalam folder `/database/migrations/` dengan kode berikut: 
```php
public function up(): void
{
    Schema::create('tm_movie', function (Blueprint $table) {
        $table->id();
        $table->string('title', 200);
        $table->string('director', 100);
        $table->year('yor');
        $table->timestamps();
    });
}
```
- Execute command `php artisan migrate` on terminal 

## 13. Seeder 
- Pada terminal jalankan perintah `php artisan make:seeder MoviesSeeder` 
- Edit file `MoviesSeeder.php` pada folder `/database/seeders/` 
- Buat array data dengan contoh kode berikut:
```php
$movie = [
    [
        'title' => 'Death Note',
        'director' => 'Murayama Yoshiki',
        'yor' => '2023',
        'created_at' => now(),
        'updated_at' => now()
    ],
    [
        'title' => 'High & Low the Worst',
        'director' => 'Murayama Yoshiki',
        'yor' => '2022',
        'created_at' => now(),
        'updated_at' => now()
    ]
];
DB::table('tm_movie')->insert($movie);
```

- Pastikan class `use Illuminate\Support\Facades\DB;` telah terimport 
- Jalankan perintah `php artisan db:seed --class=MoviesSeeder` pada terminal
