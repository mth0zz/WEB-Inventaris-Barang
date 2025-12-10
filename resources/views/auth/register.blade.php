<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - E-Commerce</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #f5f5f0 0%, #efefea 50%, #e8e8e0 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
            padding: 20px;
        }

        body::before {
            content: '';
            position: fixed;
            top: -40%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(76, 130, 80, 0.08) 0%, transparent 70%);
            pointer-events: none;
            animation: float 20s ease-in-out infinite;
        }

        body::after {
            content: '';
            position: fixed;
            bottom: -30%;
            left: -10%;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(76, 130, 80, 0.06) 0%, transparent 70%);
            pointer-events: none;
            animation: float 25s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, 30px); }
        }

        .container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 520px;
        }

        .card {
            background: #fafaf8;
            border-radius: 24px;
            padding: 50px 45px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08),
                        0 0 1px rgba(76, 130, 80, 0.1);
            border: 1px solid rgba(76, 130, 80, 0.08);
            animation: slideUp 0.7s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-header {
            margin-bottom: 32px;
            text-align: center;
        }

        h2 {
            font-size: 32px;
            font-weight: 700;
            color: #2d2d2a;
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 14px;
            color: #888884;
            font-weight: 400;
            letter-spacing: 0.3px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            color: #2d2d2a;
            margin-bottom: 10px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1.5px solid #e0e0da;
            background: #fefefe;
            color: #2d2d2a;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            outline: none;
            font-family: 'Outfit', sans-serif;
        }

        input::placeholder {
            color: #b8b8b4;
        }

        input:focus {
            border-color: #4c8250;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(76, 130, 80, 0.08),
                        inset 0 0 0 1px rgba(76, 130, 80, 0.1);
        }

        button {
            width: 100%;
            padding: 14px 16px;
            font-size: 15px;
            font-weight: 700;
            border: none;
            background: linear-gradient(135deg, #4c8250 0%, #5a9562 100%);
            color: #fafaf8;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 8px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(76, 130, 80, 0.25),
                        0 0 0 1px rgba(76, 130, 80, 0.1);
            letter-spacing: 0.3px;
        }

        button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(76, 130, 80, 0.35),
                        0 0 0 1px rgba(76, 130, 80, 0.15);
        }

        button:hover::before {
            left: 100%;
        }

        button:active {
            transform: translateY(0);
        }

        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert {
            background: rgba(220, 53, 69, 0.08);
            color: #8b3a3f;
            border-color: rgba(220, 53, 69, 0.15);
        }

        .alert.success {
            background: rgba(76, 130, 80, 0.08);
            color: #4c8250;
            border-color: rgba(76, 130, 80, 0.15);
        }

        .login-link {
            text-align: center;
            margin-top: 28px;
            font-size: 14px;
            color: #888884;
        }

        .login-link a {
            color: #4c8250;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
            position: relative;
        }

        .login-link a::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 0;
            height: 2px;
            background: linear-gradient(90deg, #4c8250, #5a9562);
            transition: width 0.3s ease;
        }

        .login-link a:hover {
            color: #5a9562;
        }

        .login-link a:hover::after {
            width: 100%;
        }

        @media (max-width: 480px) {
            .card {
                padding: 40px 28px;
            }

            h2 {
                font-size: 26px;
            }

            body::before,
            body::after {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h2>Daftar Akun</h2>
            <p class="subtitle">Buat akun baru untuk memulai</p>
        </div>

        @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
        @endif

        @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
        @endif

        <form action="/register" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" placeholder="Masukkan nama Anda" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="nama@example.com" required>
            </div>

            <div class="form-group">
                <label>Kata Sandi</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="form-group">
                <label>Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" placeholder="••••••••" required>
            </div>

            <button type="submit">Daftar Sekarang</button>
        </form>

        <div class="login-link">
            Sudah memiliki akun? <a href="/login">Masuk di sini</a>
        </div>
    </div>
</div>

</body>
</html>