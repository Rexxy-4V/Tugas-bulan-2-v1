<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Detail Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background: #e6e8f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 30px 20px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container-main {
            background: white;
            border-radius: 18px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            width: 100%;
            padding: 40px 60px;
            user-select: none;
        }

        h3 {
            color: #667eea;
            margin-bottom: 30px;
            font-weight: 700;
            letter-spacing: 0.9px;
            border-left: 6px solid #667eea;
            padding-left: 12px;
            user-select: none;
        }

        .profile-details {
            font-size: 16px;
            color: #34406e;
            line-height: 1.6;
            max-width: 500px;
            margin: 0 auto;
        }

        .profile-details div {
            margin-bottom: 20px;
        }

        .profile-details strong {
            width: 150px;
            display: inline-block;
            color: #667eea;
            font-weight: 600;
        }

        /* Tombol edit profile */
        .btn-edit-profile {
            display: block;
            margin: 40px auto 0 auto;
            border: 2px solid #667eea;
            background: transparent;
            color: #667eea;
            padding: 12px 42px;
            border-radius: 25px;
            font-weight: 700;
            cursor: pointer;
            user-select: none;
            transition: background-color 0.3s, color 0.3s;
            text-decoration: none;
            width: fit-content;
            text-align: center;
        }

        .btn-edit-profile:hover {
            background-color: #667eea;
            color: white;
            text-decoration: none;
        }

        /* Tombol kembali */
        .btn-back {
            margin-bottom: 30px;
            border-radius: 25px;
            border: 2px solid #667eea;
            background: transparent;
            color: #667eea;
            padding: 10px 28px;
            font-weight: 700;
            cursor: pointer;
            user-select: none;
            display: inline-block;
            transition: background-color 0.3s, color 0.3s;
            text-decoration: none;
        }

        .btn-back:hover {
            background-color: #667eea;
            color: white;
            text-decoration: none;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container-main {
                padding: 30px 25px;
            }

            .profile-details {
                max-width: 100%;
                font-size: 15px;
            }

            .btn-edit-profile {
                width: 100%;
                margin-top: 25px;
            }

            .btn-back {
                width: 100%;
                text-align: center;
                margin-bottom: 20px;
            }
        }
    </style>

</head>

<body>
    <main class="container container-main">

        <a href="{{ route('siswa.index') }}" class="btn-back"><i class="bi bi-arrow-left" style="margin-right:6px;"></i>Kembali</a>

        <h3>Profile</h3>

        <div class="profile-details" aria-label="Detail Informasi Siswa">
            <div><strong>Nama:</strong> {{ $siswa->nama }}</div>
            <div><strong>Email:</strong> {{ $siswa->email }}</div>
            <div><strong>Kelas:</strong> {{ $siswa->kelas }}</div>
            <div><strong>Alamat:</strong> {{ $siswa->alamat }}</div>
            @if(!empty($siswa->phone))
                <div><strong>Phone Number:</strong> {{ $siswa->phone }}</div>
            @endif
            @if(!empty($siswa->additional_info))
                <div><strong>Info Tambahan:</strong> {{ $siswa->additional_info }}</div>
            @endif
        </div>

        <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn-edit-profile" aria-label="Edit Profil">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" style="width:16px; height:16px; margin-right:6px; vertical-align:middle; stroke:currentColor; stroke-width:2; fill:none; stroke-linecap:round; stroke-linejoin:round;">
                <path d="M12 20h9"></path>
                <path d="M16.5 3.5a2.121 2.121 0 013 3L7 19l-4 1 1-4 12.5-12.5z"></path>
            </svg>
            Edit Profile
        </a>

    </main>

    <!-- Bootstrap Icons CDN for arrow left icon -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.3/font/bootstrap-icons.css" rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
