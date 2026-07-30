<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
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
        <h1 class="text-center">Daftar Mahasiswa</h1>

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

        <!-- ROW ATAS: Form Tambah Data -->
        <div class="p-4 bg-light rounded shadow-sm mb-5">
            <h3 class="mb-3">{{ isset($studentDetail) ? 'Edit Data Mahasiswa' : 'Tambah Data Mahasiswa' }}</h3>
            <form action="{{ isset($studentDetail) ? route('student.update', ['id'=>$studentDetail->id]) : route('student.store') }}" method="post">
                @csrf
                @if (isset($studentDetail))
                    @method('put')
                @endif
                
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label for="nim" class="form-label fw-bold">NIM</label>
                        <input type="text" class="form-control" id="nim" name="nim" value="{{ old('nim', $studentDetail->nim ?? '') }}" placeholder="Nomor Induk Mahasiswa" required>
                    </div>
                    <div class="col-md-4">
                        <label for="nama" class="form-label fw-bold">Nama</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $studentDetail->nama ?? '') }}" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="col-md-3">
                        <label for="email" class="form-label fw-bold">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $studentDetail->email ?? '') }}" placeholder="Email" required>
                    </div>
                    <div class="col-md-2">
                        <label for="jurusan" class="form-label fw-bold">Jurusan</label>
                        <input type="text" class="form-control" id="jurusan" name="jurusan" value="{{ old('jurusan', $studentDetail->jurusan ?? '') }}" placeholder="Jurusan" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
            </form>
        </div>

        <!-- ROW BAWAH: Grid Data -->
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Jurusan</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $item)   
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nim }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->jurusan }}</td>
                        <td class="action-buttons">
                            <a href="{{ route('student.load_by_id', ['id' => $item->id]) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{ route('student.delete', ['id' => $item->id]) }}" method="post" class="d-inline">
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
