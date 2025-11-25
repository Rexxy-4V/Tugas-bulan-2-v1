<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9faff;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px; /* Padding sebagai cela di sisi layar */
            box-sizing: border-box;
            min-height: 100vh;
        }

        .container-register {
            width: 900px;
            max-width: 100%;
            height: 600px;
            max-height: 100%;
            display: flex;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
            border-radius: 10px;
            overflow: hidden;
            background: white;
        }

        /* Bagian kiri adalah form register */
        .left-side {
            width: 50%;
            padding: 50px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #4457a4;
            box-sizing: border-box;
        }

        .left-side h2 {
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 25px;
            text-align: center;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 15px;
            color: black;
        }

        .social-icons button {
            border: 1.5px solid #4457a4;
            color: #4457a4;
            background: transparent;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            font-size: 18px;
            cursor: pointer;
            transition: background 0.3s, color 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .social-icons button:hover {
            background: #4457a4;
            color: white;
        }

        .or-text {
            color: #a0a7d1;
            font-size: 13px;
            text-align: center;
            margin-bottom: 25px;
            font-weight: 400;
            user-select: none;
        }

        form {
            max-width: 320px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        form input[type="text"],
        form input[type="email"],
        form input[type="password"],
        form input[type="file"] {
            padding: 12px 15px;
            font-size: 14px;
            border: none;
            border-bottom: 2px solid #4457a4;
            outline: none;
            background: transparent;
            color: #4457a4;
            border-radius: 0;
        }

        form input::placeholder {
            color: #a0a7d1;
            font-weight: 400;
        }

        .note-upload {
            font-size: 11px;
            color: #a0a7d1;
            margin-top: -10px;
            margin-bottom: 10px;
            font-style: italic;
            user-select: none;
        }

        .btn-register {
            margin-top: 15px;
            padding: 12px 0;
            background-color: #667eea;
            border: none;
            border-radius: 30px;
            color: white;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            transition: background 0.3s;
            font-size: 16px;
        }

        .btn-register:hover {
            background-color: #5563c1;
        }

        /* Bagian kanan: gambar dan teks */
        .right-side {
            width: 50%;
            background: url('https://images.unsplash.com/photo-1606761568499-6d2451b23c66?ixlib=rb-4.1.0&ixid') center center/cover no-repeat;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 50px 40px;
            box-sizing: border-box;
            text-align: center;
            user-select: none;
        }

        .right-side h1 {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 15px;
            filter: drop-shadow(0 0 3px rgba(0, 0, 0, 0.8));
        }

        .right-side p {
            font-weight: 400;
            font-size: 1rem;
            margin-bottom: 30px;
            line-height: 1.5;
            max-width: 320px;
            filter: drop-shadow(0 0 2px rgba(0, 0, 0, 0.7));
        }

        .btn-click {
            padding: 12px 40px;
            background: white;
            color: #4457a4;
            border: none;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            width: 130px;
        }

        .btn-click:hover {
            background: #ddd;
        }

        /* Media Query untuk responsif */
        @media (max-width: 768px) {
            .container-register {
                flex-direction: column;
                height: auto;
                max-height: 100%;
                width: 100%;
                border-radius: 12px;
                padding: 20px 0;
            }

            .right-side {
                width: 100%;
                height: 250px;
                padding: 30px 25px;
                border-radius: 10px;
                background-position: center center;
                margin-bottom: 30px;
            }

            .left-side {
                width: 100%;
                padding: 30px 25px;
            }

            form {
                max-width: 100%;
            }
        }

        @media (max-width: 480px) {
            body,
            html {
                padding: 15px !important;
            }

            .container-register {
                padding: 10px 0;
                height: auto;
            }

            .left-side,
            .right-side {
                padding: 20px 20px;
            }

            .right-side {
                height: 220px;
                margin-bottom: 25px;
            }

            .left-side h2 {
                font-size: 1.5rem;
            }
        }
    </style>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>

<body>
    <div class="container-register" role="main" aria-label="Register container">
        <!-- kiri form register -->
        <div class="left-side" aria-label="Form registrasi">
            <h2>Register Akun</h2>

            <!-- pesan notifikasi (optional, jika pakai blade) -->
            <!-- @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif -->
            <!-- Tambahkan notifikasi error dan sukses sesuai kebutuhan -->

            <div class="social-icons" role="group" aria-label="Social media register options">
                <button aria-label="Register with Facebook"><i class="fab fa-facebook-f"></i></button>
                <button aria-label="Register with Google"><i class="fab fa-google"></i></button>
                <button aria-label="Register with LinkedIn"><i class="fab fa-linkedin-in"></i></button>
            </div>

            <div class="or-text">or use your email for registration</div>

            <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" aria-label="Form register">
                @csrf
                <input type="text" name="name" placeholder="Name" required value="{{ old('name') }}" />
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}" />
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <input type="password" name="password" placeholder="Password" required />
                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <input type="password" name="password_confirmation" placeholder="Confirm Password" required />

                <input type="file" name="foto_profil" accept="image/*" />
                <div class="note-upload">Format: JPG, PNG, GIF. Maksimal 2MB.</div>
                @error('foto_profil')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <button type="submit" class="btn-register" aria-label="Daftar">Daftar</button>
            </form>
        </div>

        <!-- kanan gambar / welcome -->
        <div class="right-side" aria-label="Welcome message with image">
            <h1>Hello, Friend!</h1>
            <p>Enter your personal details and start journey with us</p>

            <button class="btn-click" onclick="window.location.href='{{ route('login.form') }}'" aria-label="Button Login">
                Login
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
