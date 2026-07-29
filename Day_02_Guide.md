# Day 02 Guide

## 1. Membuat Model 
- Jalankan perintah `php artisan make:model MoviesModel` pada terminal

## 2. Menampikan Data Ke `movie.blade.php`
- Edit file model pada folder `/App/Models/` menggunakan kode:
```php
protected $table = 'tm_movie';
protected $fillable = ['title', 'director', 'yor'];
```
- Buka file `MovieController` dan edit `index` function dengan kode: 
```php
$movies = MoviesModel::all();
return view('movie.movie', compact('movies'));
```
- Pastikan class `use App\Models\MoviesModel;` telah terimport
- Open the file `movie.blade.php` on folder `\resources\views\movie\` 
- Cari tag comment `<!-- Dummy Data 2 -->`
- Kemudian hapus tag dummy data 2 dari `<tr>` sampai dengan `</tr>` 
- Sisakan bagian kode `<!-- Dummy Data 1 -->`
- Dibawah teks `<!-- Dummy Data 1 -->` persis rubah kode berikut: 

**DARI:**
```html
<!-- Dummy Data 1 -->
<tr>
    <td>1</td>
    <td>Inception</td>
    <td>Christopher Nolan</td>
    <td>2010</td>
    <td class="action-buttons">
        <button class="btn btn-sm btn-warning">
            <i class="fas fa-edit"></i> Edit
        </button>
        <button class="btn btn-sm btn-danger">
            <i class="fas fa-trash-alt"></i> Hapus
        </button>
    </td>
</tr>
```

**MENJADI:**
```html
<!-- Dummy Data 1 -->
@foreach ($movies as $item)   
<tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $item->title }}</td>
    <td>{{ $item->director }}</td>
    <td>{{ $item->yor }}</td>
    <td class="action-buttons">
        <button class="btn btn-sm btn-warning">
            <i class="fas fa-edit"></i> Edit
        </button>
        <button class="btn btn-sm btn-danger">
            <i class="fas fa-trash-alt"></i> Hapus
        </button>
    </td>
</tr>
@endforeach
```

## 3. Saving Data 
- Buka file `\routes\web.php` dan buat function menggunakan method post berikut:
```php
Route::post('/movie', [MovieController::class, 'store'])->name('movie.store');
```

- Open `movie.blade.php` and edit following: 
**FROM:**
```html
<form action="" method="post">
```
**TO:**
```html
<form action="{{ route('movie.store') }}" method="post">
@csrf
```

- Buka file `MovieController` dan modifikasi function store menjadi seperti berikut: 
```php
public function store(Request $request)
{
    $validated = request()->validate([
        'title' => 'required|min:3',
        'director' => 'required|min:3',
        'yor' => 'required'
    ]);
    MoviesModel::create($validated);
    return redirect()->route('movie.index')->with('success', 'Data berhasil disimpan');
}
```

- Sekarang coba melakukan aksi input data melalui form input di browser
- Buka file view `movie.blade.php` tuliskan kode berikut dibawah `<h1 class="text-center">Daftar Movie</h1>`:
```html
@if (session('success'))
    <div class="alert alert-success alert-dismissable fade-show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss='alert' aria-label="Close">

        </button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            @foreach ($errors->all() as $item)
                <li>{{ $item }}</li>
            @endforeach
        </ul>
    </div>
@endif
```

## 8. Update Data
- Buka file `\routes\web.php` dan tambahkan kode route berikut: 
```php
Route::get('/movie/{id}/load-by-id', [MovieController::class, 'load_by_id'])->name('movie.load_by_id');
```

- Buka file `MovieController` dan ketikan kode function berikut: 
```php
public function load_by_id(string $id)
{
    
}
```

- Buka file `movie.blade.php` dan ganti kode berikut:
**FROM:** 
```html
<i class="fas fa-edit"></i> Edit
```
**TO:**
```html
<a href="{{ route('movie.load_by_id', ['id'=>$item->id]) }}">
    <i class="fas fa-edit"></i> Edit
</a>
```
- Coba jalankan dan lihat apa yang terjadi 
- Buka file `\routes\web.php` dan tambahkan kode berikut:
```php
Route::put('/movie/{id}/update', [MovieController::class, 'update'])->name('movie.update');
```

- Buka file `MovieController` dan modifikasi kode function berikut: 
```php
public function load_by_id(string $id)
{
    $movies = MoviesModel::all();
    $movieDetail = MoviesModel::findOrFail($id);
    return view('movie.movie', compact('movies', 'movieDetail'));
}
```

- Buka file `movie.blade.php` ganti header Form:
**DARI:** 
```html
<h3>Tambah Data Movie</h3>
```
**MENJADI:**
```html
<h3>{{ isset($movieDetail) ? 'Edit Data Movie' : 'Tambah Data Movie' }}</h3>
```

- Modifkasi action form `movie.blade.php` mengikuti: 
**DARI:**
```html
<form action="{{ route('movie.store') }}" method="post">
@csrf
```
**MENJADI:** 
```html
<form action="{{ isset($movieDetail) ? route('movie.update', ['id'=>$movieDetail->id]) : route('movie.store') }}" method="post">
@csrf
@if (isset($movieDetail))
    @method('put')
@endif
```

- Tambahkan kode berikut disetiap textbox dan jangan lupa sesuaikan dengan name nya:
```html
value="{{ old('title', $movieDetail->title ?? '') }}" 
```

- Modifikasi function update on `MovieController` menggunakan kode berikut:
```php
public function update(Request $request, string $id)
{
    $validated = request()->validate([
        'title' => 'required|min:3',
        'director' => 'required|min:3',
        'yor' => 'required'
    ]);
    MoviesModel::where('id', $id)->update($validated);
    return redirect()->route('movie.index')->with('success', 'Data berhasil diubah');
}
```

## 9. Delete Data 
- Buka file `MovieController` dan modifikasi kode function delete berikut: 
**DARI:** 
```php
public function delete(string $id)
{

}
```

**MENJADI:**
```php
public function delete(string $id)
{
    $movieDetail = MoviesModel::findOrFail($id);
    $movieDetail->delete();
    return redirect()->route('movie.index')->with('success', 'Data berhasil dihapus');
}
```

- Buka file `\routes\web.php` tambahkan kode route baru berikut:
```php
Route::delete('/movie/{id}/delete', [MovieController::class, 'delete'])->name('movie.delete');
```

- Modifikasi `movie.blade.php` following: 
**FROM:**
```html
<button class="btn btn-sm btn-danger">
    <i class="fas fa-trash-alt"></i> Hapus
</button>  
```
**TO:**
```html
<form action="{{ route('movie.delete', ['id'=>$item->id])}}" method="post" class="d-inline">
    @csrf
    @method('delete')
    <button class="btn btn-sm btn-danger">
        <i class="fas fa-trash-alt"></i> Hapus
    </button>  
</form>
```
