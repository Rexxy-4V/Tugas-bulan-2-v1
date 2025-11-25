<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Tambah Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: #e3e5f7;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
            padding: 20px;
        }

        .container-main {
            max-width: 700px;
            margin: 40px auto;
            background: white;
            border-radius: 16px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            padding: 40px 50px;
        }

        h2 {
            color: #667eea;
            font-weight: 700;
            margin-bottom: 30px;
            user-select: none;
        }

        label {
            font-weight: 600;
            color: #445588;
        }

        input.form-control,
        textarea.form-control {
            border-radius: 12px;
            padding: 12px 18px;
            border: 2px solid #ccd5ff;
            transition: border-color 0.3s ease;
            font-size: 1rem;
            color: #445588;
        }

        input.form-control:focus,
        textarea.form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 8px rgba(102, 126, 234, 0.4);
            outline: none;
        }

        .is-invalid {
            border-color: #dc3545 !important;
            box-shadow: none !important;
        }

        .invalid-feedback {
            color: #dc3545;
            font-weight: 600;
            margin-top: 5px;
            user-select: none;
        }

        .btn-primary, .btn-secondary {
            border-radius: 25px;
            padding: 12px 28px;
            font-weight: 700;
            letter-spacing: 1px;
            box-shadow: 0 5px 15px rgb(102 126 234 / 0.4);
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
            user-select: none;
        }

        .btn-primary {
            background-color: #667eea;
            border: none;
            color: white;
        }

        .btn-primary:hover {
            background-color: #5560d3;
            box-shadow: 0 8px 25px rgb(85 96 211 / 0.6);
        }

        .btn-secondary {
            background-color: transparent;
            border: 2px solid #667eea;
            color: #667eea;
        }

        .btn-secondary:hover {
            background-color: #667eea;
            color: white;
        }

        .btn-group-buttons {
            margin-top: 30px;
            display: flex;
            gap: 20px;
            justify-content: flex-start;
            flex-wrap: wrap;
        }

        @media(max-width: 576px) {
            .container-main {
                padding: 30px 25px;
                margin: 20px auto;
            }

            .btn-group-buttons {
                flex-direction: column;
            }

            .btn-primary, .btn-secondary {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>

<body>
    <div class="container container-main">
        <h2>Tambah Siswa</h2>
        <form action="{{ route('siswa.store') }}" method="POST" novalidate>
            @csrf
            <div class="mb-4">
                <label for="nama" class="form-label">Nama</label>
                <input type="text"
                       class="form-control @error('nama') is-invalid @enderror"
                       id="nama" name="nama"
                       value="{{ old('nama') }}"
                       required
                       placeholder="Masukkan nama lengkap siswa">
                @error('nama')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="email" class="form-label">Email</label>
                <input type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       id="email" name="email"
                       value="{{ old('email') }}"
                       required
                       placeholder="contoh: siswa@email.com">
                @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="kelas" class="form-label">Kelas</label>
                <input type="text"
                       class="form-control @error('kelas') is-invalid @enderror"
                       id="kelas" name="kelas"
                       value="{{ old('kelas') }}"
                       required
                       placeholder="Masukkan kelas siswa, misal: 10 IPA">
                @error('kelas')
                <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-4">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea class="form-control"
                          id="alamat" name="alamat"
                          rows="3"
                          placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
            </div>
            <div class="btn-group-buttons">
                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
