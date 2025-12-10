<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - E-Commerce</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #f5f5f0 0%, #efefea 50%, #e8e8e0 100%);
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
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

        nav {
            background: #fafaf8;
            padding: 16px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
            border-bottom: 1px solid rgba(76, 130, 80, 0.08);
            position: relative;
            z-index: 100;
        }

        .nav-brand {
            font-size: 22px;
            font-weight: 700;
            color: #4c8250;
            text-decoration: none;
            letter-spacing: -0.5px;
        }

        .nav-links {
            display: flex;
            gap: 10px;
            align-items: center;
            list-style: none;
        }

        .nav-links a {
            color: #2d2d2a;
            text-decoration: none;
            font-weight: 500;
            padding: 10px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .nav-links a:hover {
            background: rgba(76, 130, 80, 0.1);
            color: #4c8250;
        }

        .logout-btn {
            background: #dc3545 !important;
            color: white !important;
            padding: 10px 18px !important;
        }

        .logout-btn:hover {
            background: #c82333 !important;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            position: relative;
            z-index: 10;
        }

        .header {
            margin-bottom: 50px;
        }

        h1 {
            font-size: 42px;
            font-weight: 800;
            color: #2d2d2a;
            margin-bottom: 8px;
            letter-spacing: -0.8px;
        }

        .subtitle {
            font-size: 16px;
            color: #888884;
            font-weight: 400;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 28px;
            margin-top: 30px;
        }

        .card {
            background: #fafaf8;
            border-radius: 20px;
            padding: 32px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08),
                        0 0 1px rgba(76, 130, 80, 0.1);
            border: 1px solid rgba(76, 130, 80, 0.08);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            animation: fadeInUp 0.6s ease;
            cursor: default;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.12),
                        0 0 1px rgba(76, 130, 80, 0.15);
        }

        .card-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, rgba(76, 130, 80, 0.1), rgba(90, 149, 98, 0.1));
            border-radius: 14px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 28px;
            margin-bottom: 18px;
        }

        .card h3 {
            font-size: 20px;
            font-weight: 700;
            color: #2d2d2a;
            margin-bottom: 8px;
        }

        .card p {
            font-size: 14px;
            color: #888884;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .card-stats {
            display: flex;
            align-items: baseline;
            gap: 12px;
            margin-bottom: 20px;
        }

        .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: #4c8250;
        }

        .stat-label {
            font-size: 13px;
            color: #888884;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .card-action {
            display: flex;
            gap: 10px;
        }

        .btn {
            flex: 1;
            padding: 11px 16px;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            font-family: 'Outfit', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4c8250 0%, #5a9562 100%);
            color: #fafaf8;
            box-shadow: 0 8px 20px rgba(76, 130, 80, 0.25),
                        0 0 0 1px rgba(76, 130, 80, 0.1);
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(76, 130, 80, 0.35),
                        0 0 0 1px rgba(76, 130, 80, 0.15);
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-secondary {
            background: rgba(76, 130, 80, 0.08);
            color: #4c8250;
            border: 1px solid rgba(76, 130, 80, 0.15);
        }

        .btn-secondary:hover {
            background: rgba(76, 130, 80, 0.12);
        }

        .welcome-section {
            background: #fafaf8;
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08),
                        0 0 1px rgba(76, 130, 80, 0.1);
            border: 1px solid rgba(76, 130, 80, 0.08);
            border-left: 4px solid #4c8250;
            animation: slideInLeft 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-30px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .welcome-section h2 {
            color: #2d2d2a;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .welcome-section p {
            color: #888884;
            line-height: 1.8;
        }

        @media (max-width: 768px) {
            nav {
                padding: 16px 20px;
                flex-direction: column;
                gap: 15px;
            }

            .nav-links {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }

            .container {
                padding: 20px;
            }

            h1 {
                font-size: 28px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .welcome-section {
                padding: 24px;
            }

            body::before,
            body::after {
                display: none;
            }
        }
    </style>
</head>
<body>

<nav>
    <a href="/" class="nav-brand">E-Commerce</a>
    <ul class="nav-links">
        <li><a href="/products">Produk</a></li>
        <li><a href="/stores">Kelola Toko</a></li>
        <li><a href="/stocks">Kelola Stok</a></li>
        <li><a href="/logout" class="logout-btn">Keluar</a></li>
    </ul>
</nav>

<div class="container">
    <div class="header">
        <h1>Selamat Datang!</h1>
        <p class="subtitle">Kelola toko dan produk Anda dengan mudah</p>
    </div>

    <div class="welcome-section">
        <h2>👋 Halo, {{ session('user_name') ?? 'User' }}!</h2>
        <p>Anda berhasil login. Dashboard ini menampilkan ringkasan lengkap dari data bisnis Anda yang tersimpan di database.</p>
    </div>

    <div class="grid">
        <div class="card">
            <div class="card-icon">📦</div>
            <h3>Produk</h3>
            <p>Lihat dan kelola semua produk yang tersedia dalam sistem Anda.</p>
            <div class="card-stats">
                <span class="stat-number">{{ $productCount }}</span>
                <span class="stat-label">Total Produk</span>
            </div>
            <div class="card-action">
                <a href="/products" class="btn btn-primary">Lihat Produk</a>
            </div>
        </div>

        <div class="card">
            <div class="card-icon">🏪</div>
            <h3>Kelola Toko</h3>
            <p>Buat, edit, dan kelola informasi toko Anda dengan fitur lengkap.</p>
            <div class="card-stats">
                <span class="stat-number">{{ $storeCount }}</span>
                <span class="stat-label">Toko Aktif</span>
            </div>
            <div class="card-action">
                <a href="/stores" class="btn btn-primary">Kelola Toko</a>
                <a href="/stores/create" class="btn btn-secondary">Buat Baru</a>
            </div>
        </div>

        <div class="card">
            <div class="card-icon">📊</div>
            <h3>Kelola Stok</h3>
            <p>Monitor dan perbarui stok produk untuk memastikan ketersediaan optimal.</p>
            <div class="card-stats">
                <span class="stat-number">{{ $stockCount }}</span>
                <span class="stat-label">Produk Aktif</span>
            </div>
            <div class="card-action">
                <a href="/stocks" class="btn btn-primary">Kelola Stok</a>
            </div>
        </div>
    </div>
</div>

</body>
</html>