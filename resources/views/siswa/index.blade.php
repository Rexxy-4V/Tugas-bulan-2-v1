<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Manajemen Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: #e3e5f7;
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px 20px;
            color: #444b6e;
        }

        h2 {
            font-weight: 700;
            color: #667eea;
            margin-bottom: 30px;
        }

        .container-main {
            max-width: 1100px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            padding: 40px 50px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        /* Tombol Utama */
        .btn-primary, .btn-success, .btn-back {
            border-radius: 25px;
            padding: 10px 26px;
            font-weight: 600;
            letter-spacing: 0.8px;
            transition: background-color 0.3s ease;
            user-select: none;
        }
        .btn-primary {
            background-color: #667eea;
            border: none;
            color: white;
        }
        .btn-primary:hover {
            background-color: #5a6fd8;
        }
        .btn-success {
            background-color: #43b581;
            border: none;
            color: white;
        }
        .btn-success:hover {
            background-color: #368762;
        }
        .btn-back {
            background-color: transparent;
            border: 2px solid #667eea;
            color: #667eea;
            margin-bottom: 25px;
        }
        .btn-back:hover {
            background-color: #667eea;
            color: white;
            text-decoration: none;
        }

        /* Form Search */
        .input-group input.form-control {
            border-radius: 25px 0 0 25px;
            border: 2px solid #667eea;
            border-right: none;
        }
        .input-group button, .input-group a.btn {
            border-radius: 0 25px 25px 0;
            border: 2px solid #667eea;
            background-color: transparent;
            color: #667eea;
            font-weight: 600;
            transition: all 0.3s ease;
            user-select: none;
        }
        .input-group button:hover {
            background-color: #667eea;
            color: white;
        }
        .input-group a.btn:hover {
            background-color: #dc3545;
            color: white;
            border-color: #dc3545;
        }

        /* Table */
        table {
            border-collapse: separate;
            border-spacing: 0 15px;
        }
        thead tr th {
            color: #667eea;
            font-weight: 700;
            border-bottom: 2px solid #667eea;
            padding-bottom: 15px;
        }
        tbody tr {
            background: #f9faff;
            border-radius: 12px;
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.15);
        }
        tbody tr td {
            vertical-align: middle !important;
            padding: 15px 12px;
            color: #333;
        }
        tbody tr:hover {
            background: #e2e8ff;
        }
        /* Aksi Tombol */
        .btn-sm {
            font-weight: 600;
            border-radius: 20px;
            padding: 6px 14px;
            user-select: none;
        }
        .btn-info {
            background-color: #43b581;
            border: none;
            color: white;
        }
        .btn-info:hover {
            background-color: #368762;
        }
        .btn-warning {
            background-color: #f0ad4e;
            border: none;
            color: white;
        }
        .btn-warning:hover {
            background-color: #d49e3e;
        }
        .btn-danger {
            background-color: #dc3545;
            border: none;
            color: white;
        }
        .btn-danger:hover {
            background-color: #b52a35;
        }

        /* Responsive: Tablet (768px - 991px) */
        @media (min-width: 768px) and (max-width: 991px) {
            .container-main {
                padding: 35px 30px;
            }
            h2 {
                font-size: 1.8rem;
            }
            .d-flex.justify-content-between.mb-3 {
                flex-direction: column;
                align-items: stretch;
                gap: 1rem;
            }
            .btn-primary, .btn-success {
                width: 48%; /* Hampir full, tapi biarkan gap */
            }
            .input-group {
                max-width: 100%;
            }
            table thead tr th {
                font-size: 0.9rem;
            }
            tbody tr td {
                padding: 12px 8px;
                font-size: 0.9rem;
            }
        }

        /* Responsive: Mobile (max-width: 767px) */
        @media (max-width: 767.98px) {
            body {
                padding: 20px 10px;
            }
            .container-main {
                padding: 25px 15px;
                border-radius: 15px;
            }
            h2 {
                font-size: 1.5rem;
                margin-bottom: 20px;
            }
            .btn-back {
                font-size: 0.9rem;
                padding: 8px 20px;
            }
            .d-flex.justify-content-between.mb-3 {
                flex-direction: column;
                gap: 1rem;
            }
            .btn-primary, .btn-success {
                width: 100%;
            }
            .input-group {
                display: flex;
                flex-direction: column;
            }
            .input-group input.form-control {
                border-radius: 25px;
                border-right: 2px solid #667eea;
                margin-bottom: 10px;
            }
            .input-group button, .input-group a.btn {
                border-radius: 25px;
                width: 100%;
            }
            table, thead, tbody, th, td, tr {
                display: block;
            }
            thead tr {
                display: none;
            }
            tbody tr {
                background: white;
                margin-bottom: 20px;
                box-shadow: 0 10px 20px rgb(102 126 234 / 0.12);
                border-radius: 12px;
                padding: 15px;
                transition: transform 0.2s ease;
            }
            tbody tr:hover {
                transform: scale(1.02);
            }
            tbody tr td {
                padding: 8px 15px;
                text-align: right;
                position: relative;
                border: none;
                font-size: 0.9rem;
            }
            tbody tr td::before {
                content: attr(data-label);
                position: absolute;
                left: 15px;
                font-weight: 700;
                color: #667eea;
                text-transform: capitalize;
                white-space: nowrap;
                text-align: left;
            }
            .btn-sm {
                width: 100%;
                margin-bottom: 5px;
            }
        }

        /* Responsive: Desktop Kecil (992px - 1199px) */
        @media (min-width: 992px) and (max-width: 1199px) {
            .container-main {
                padding: 35px 40px;
            }
            .d-flex.justify-content-between.mb-3 {
                gap: 1rem;
            }
            .input-group {
                max-width: 300px;
            }
        }
    </style>
</head>

<body>
    <div class="container container-main">
        <a href="{{ route('dashboard') }}" class="btn btn-back"><i class="bi bi-arrow-left" style="margin-right: 6px;"></i> Kembali ke Dashboard</a>

        <h2>Daftar Siswa</h2>

        <div class="d-flex justify-content-between mb-3 flex-wrap gap-2">
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('siswa.create') }}" class="btn btn-primary">Tambah Siswa</a>
                <a href="{{ route('siswa.export') }}" class="btn btn-success">Export Data</a>
            </div>
            <form method="GET" action="{{ route('siswa.index') }}" class="mb-0" style="max-width: 350px; flex-grow: 1;">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari berdasarkan nama, email, atau kelas..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">Cari</button>
                    @if (request('search'))
                        <a href="{{ route('siswa.index') }}" class="btn btn-outline-danger">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Kelas</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswa as $s)
                    <tr>
                        <td data-label="ID">{{ $s->id }}</td>
                        <td data-label="Nama">{{ $s->nama }}</td>
                        <td data-label="Email">{{ $s->email }}</td>
                        <td data-label="Kelas">{{ $s->kelas }}</td>
                        <td data-label="Alamat">{{ $s->alamat }}</td>
                        <td data-label="Aksi">
                            <a href="{{ route('siswa.show', $s->id) }}" class="btn btn-info btn-sm">Lihat</a>
                            <a href="{{ route('siswa.edit', $s->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin hapus data siswa ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data siswa ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="mt-3">
            {{ $siswa->appends(request()->query())->links() }}
        </div>
    </div>

    <!-- Bootstrap Icons CDN for arrow left (optional) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
