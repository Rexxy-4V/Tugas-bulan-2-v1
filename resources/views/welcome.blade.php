<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang di Sistem Manajemen Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: url('https://images.unsplash.com/photo-1707189571354-863e46efbbcd?ixlib') no-repeat center center fixed;
            /* Ganti dengan path gambar nyata, misalnya /images/welcome-bg.jpg */
            background-size: cover;
            min-height: 100vh;
            position: relative;
            color: white;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            /* Overlay transparan untuk kontras teks */
            z-index: -1;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.1);
            /* Transparan sedikit */
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .navbar-brand,
        .navbar-nav .nav-link {
            color: white !important;
        }

        .hero {
            text-align: center;
            padding: 100px 20px;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-top: 80px;
            /* Ruang untuk navbar */
        }

        .hero h1 {
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .btn-custom {
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 25px;
            margin: 0 10px;
            transition: all 0.3s ease;
        }

        .btn-primary-custom {
            background: #667eea;
            border: none;
        }

        .btn-primary-custom:hover {
            background: #5a6fd8;
            transform: translateY(-2px);
        }

        .btn-secondary-custom {
            background: transparent;
            border: 2px solid white;
            color: white;
        }

        .btn-secondary-custom:hover {
            background: white;
            color: #667eea;
        }

        .features {
            margin-top: 50px;
            padding-bottom: 100px;
            /* Ruang untuk footer */
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 20px;
            margin: 10px;
            text-align: center;
            backdrop-filter: blur(5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }

        .feature-card h5 {
            margin-bottom: 10px;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.5);
        }

        .footer {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            padding: 20px 0;
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .footer a {
            color: #667eea;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .foot a {
            color: white;
            text-decoration: none;
        }

        .foot a:hover {
            color: #5a6fd8;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="">Sistem Manajemen Siswa</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#hero">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fitur</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- Hero Section -->
        <div class="hero" id="hero">
            <h1>Selamat Datang di Sistem Manajemen Siswa</h1>
            <p>Kelola data siswa dengan mudah, aman, dan efisien. Daftar atau masuk untuk mulai mengelola.</p>
            <div>
                <a href="{{ route('login.form') }}" class="btn btn-primary-custom btn-custom">Login</a>
                <a href="{{ route('register.form') }}" class="btn btn-secondary-custom btn-custom">Register</a>
            </div>
        </div>

        <!-- Features Section -->
        <div class="features row" id="features">
            <div class="col-md-4">
                <div class="feature-card">
                    <h5>📚 Manajemen Siswa</h5>
                    <p>Tambah, edit, dan hapus data siswa dengan interface yang user-friendly.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <h5>🔒 Keamanan Data</h5>
                    <p>Data siswa dan user dilindungi dengan autentikasi yang kuat.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card">
                    <h5>📱 Responsif</h5>
                    <p>Akses dari desktop atau mobile dengan tampilan yang optimal.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2025 Sistem Manajemen Siswa. Semua hak dilindungi.</p>
            <p class="foot">
                <a href="#hero">Home</a> |
                <a href="#features">Fitur</a> |
                <a href="">Kontak</a>
            </p>
            <p>Dikembangkan oleh Rexxy</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
