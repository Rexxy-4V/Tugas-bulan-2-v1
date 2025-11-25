<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<style>
    body, html {
        height: 100%;
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f9faff;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px; /* padding untuk cela di pinggir layar */
        box-sizing: border-box;
        min-height: 100vh;
    }

    .container-login {
        width: 900px;
        max-width: 100%;
        height: 600px;
        max-height: 100%;
        display: flex;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        border-radius: 10px;
        overflow: hidden;
        background-color: white;
    }

    /* Sisi kiri - login form */
    .left-side {
        background: #fff;
        width: 50%;
        padding: 50px 40px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .left-side h2 {
        color: #6b7dd1;
        font-weight: 700;
        margin-bottom: 30px;
    }
    .social-icons {
        display: flex;
        gap: 20px;
        margin-bottom: 20px;
    }
    .social-icons button {
        border: 1.5px solid #6b7dd1;
        color: #6b7dd1;
        background: transparent;
        border-radius: 50%;
        width: 40px;
        height: 40px;
        font-size: 18px;
        cursor: pointer;
        transition: background 0.3s, color 0.3s;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .social-icons button:hover {
        background: #6b7dd1;
        color: white;
    }
    .or-text {
        color: #a0a7d1;
        font-size: 14px;
        margin-bottom: 20px;
    }
    form {
        width: 100%;
        max-width: 300px;
    }
    form input {
        width: 100%;
        padding: 12px 15px;
        margin-bottom: 20px;
        border: none;
        border-bottom: 2px solid #6b7dd1;
        outline: none;
        font-size: 16px;
        color: #333;
        background: transparent;
    }
    form input::placeholder {
        color: #a0a7d1;
    }
    .forgot-password {
        font-size: 13px;
        color: #6b7dd1;
        text-align: right;
        margin-top: -15px;
        margin-bottom: 25px;
        cursor: pointer;
        text-decoration: underline;
        background: none;
        border: none;
    }
    .btn-login {
        width: 100%;
        padding: 12px 0;
        background-color: #6b7dd1;
        border: none;
        border-radius: 30px;
        color: white;
        font-weight: 600;
        letter-spacing: 1px;
        cursor: pointer;
        transition: background 0.3s;
    }
    .btn-login:hover {
        background-color: #5968c8;
    }

    /* Sisi kanan - gambar & tulisan */
    .right-side {
        width: 50%;
        background: url('https://images.unsplash.com/photo-1606761568499-6d2451b23c66?ixlib=rb-4.1.0&ixid') right center/cover no-repeat;
        color: white;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 50px 40px;
        box-sizing: border-box;
        text-align: center;
    }
    .right-side h1 {
        font-weight: 800;
        font-size: 2rem;
        margin-bottom: 15px;
        text-shadow: 0 0 6px rgba(0,0,0,0.5);
        user-select: none;
    }
    .right-side p {
        font-weight: 400;
        font-size: 1rem;
        margin-bottom: 30px;
        line-height: 1.5;
        max-width: 270px;
        user-select: none;
        text-shadow: 0 0 4px rgba(0,0,0,0.4);
    }
    .btn-click {
        padding: 12px 40px;
        background: white;
        color: #333;
        border: none;
        border-radius: 30px;
        font-weight: 600;
        cursor: pointer;
        transition: background 0.3s;
        user-select: none;
    }
    .btn-click:hover {
        background: #ddd;
    }

    /* Media Query untuk tampilan tablet dan mobile */
    @media (max-width: 768px) {
        .container-login {
            flex-direction: column;
            height: auto;
            max-height: 100%;
            width: 100%;
            border-radius: 12px;
            padding: 20px 0;
        }
        .left-side, .right-side {
            width: 100%;
            padding: 30px 25px;
            max-width: 600px;
        }
        .right-side {
            height: 250px;
            background-position: center center;
            margin-bottom: 30px;
            border-radius: 10px;
        }
        form {
            max-width: 100%;
        }
    }

    /* Media Query untuk tampilan mobile kecil */
    @media (max-width: 480px) {
        body, html {
            padding: 15px !important;
        }
        .container-login {
            padding: 10px 0;
            height: auto;
        }
        .left-side, .right-side {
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
    <div class="container-login" role="main" aria-label="Login container">
        <div class="right-side" aria-label="Welcome message with image">
            <h1>Welcome Back!</h1>
            <p>To keep connected with us please login with your personal info</p>
            <button class="btn-click" onclick="window.location.href='{{ route('register.form') }}'">Register</button>
        </div>
        <div class="left-side" aria-label="Login form section">
            <h2>Login</h2>
            <div class="social-icons" role="group" aria-label="Social media login options">
                <button aria-label="Login with Facebook"><i class="fab fa-facebook-f"></i></button>
                <button aria-label="Login with Google"><i class="fab fa-google"></i></button>
                <button aria-label="Login with LinkedIn"><i class="fab fa-linkedin-in"></i></button>
            </div>
            <div class="or-text">or use your account</div>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <input type="email" name="email" placeholder="Email" required value="{{ old('email') }}" />
                <input type="password" name="password" placeholder="Password" required />
                <button type="button" class="forgot-password" onclick="alert('Fitur lupa password belum tersedia')">Forgot your password?</button>
                <button type="submit" class="btn-login">LOGIN</button>
            </form>
        </div>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
