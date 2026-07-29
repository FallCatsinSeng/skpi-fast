<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Movie</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome untuk ikon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .action-buttons {
            white-space: nowrap;
        }
        .action-buttons a {
            color: #000;
            text-decoration: none;
        }
        .table-responsive {
            margin-top: 20px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Daftar Movie</h1>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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

        <!-- ROW ATAS: Form Tambah Data Movie -->
        <div class="p-4 bg-light rounded shadow-sm mb-5">
            <h3 class="mb-3">{{ isset($movieDetail) ? 'Edit Data Movie' : 'Tambah Data Movie' }}</h3>
            <form action="{{ isset($movieDetail) ? route('movie.update', ['id'=>$movieDetail->id]) : route('movie.store') }}" method="post">
                @csrf
                @if (isset($movieDetail))
                    @method('put')
                @endif
                
                <!-- Input Text dalam 1 Row (70% - 20% - 10%) -->
                <div class="d-flex gap-2 mb-3">
                    <div style="width: 70%;">
                        <label for="title" class="form-label fw-bold">Title</label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $movieDetail->title ?? '') }}" placeholder="Judul film" required>
                    </div>
                    <div style="width: 20%;">
                        <label for="director" class="form-label fw-bold">Director</label>
                        <input type="text" class="form-control" id="director" name="director" value="{{ old('director', $movieDetail->director ?? '') }}" placeholder="Nama sutradara" required>
                    </div>
                    <div style="width: 10%;">
                        <label for="yor" class="form-label fw-bold">YOR</label>
                        <input type="number" class="form-control" id="yor" name="yor" value="{{ old('yor', $movieDetail->yor ?? '') }}" min="1900" max="2099" placeholder="Tahun" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
            </form>
        </div>

        <!-- ROW BAWAH: Grid Data Movie -->
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Title</th>
                        <th>Director</th>
                        <th>YOR</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($movies as $item)   
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->director }}</td>
                        <td>{{ $item->yor }}</td>
                        <td class="action-buttons">
                            <a href="{{ route('movie.load_by_id', ['id' => $item->id]) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('movie.delete', ['id' => $item->id]) }}" method="post" class="d-inline">
                                @csrf
                                @method('delete')
                                <button class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
