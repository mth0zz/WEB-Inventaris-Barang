<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk</title>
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
            flex-direction: column;
            position: relative;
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
            letter-spacing: -0.5px;
        }

        .nav-links {
            display: flex;
            gap: 10px;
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
        }

        .logout-btn:hover {
            background: #c82333 !important;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 20px;
            position: relative;
            z-index: 10;
            flex: 1;
        }

        .form-card {
            background: #fafaf8;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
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

        h2 {
            font-size: 28px;
            font-weight: 800;
            color: #2d2d2a;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .subtitle {
            font-size: 14px;
            color: #888884;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 700;
            color: #2d2d2a;
            margin-bottom: 8px;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input, textarea {
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            border: 1.5px solid #e0e0da;
            background: #fefefe;
            color: #2d2d2a;
            font-size: 14px;
            transition: all 0.3s ease;
            outline: none;
            font-family: 'Outfit', sans-serif;
            resize: vertical;
            min-height: 100px;
        }

        textarea {
            min-height: 120px;
        }

        input::placeholder, textarea::placeholder {
            color: #b8b8b4;
        }

        input:focus, textarea:focus {
            border-color: #4c8250;
            background: #ffffff;
            box-shadow: 0 0 0 4px rgba(76, 130, 80, 0.08);
        }

        .btn {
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
            margin-top: 16px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(76, 130, 80, 0.25);
            letter-spacing: 0.3px;
            text-transform: uppercase;
            font-family: 'Outfit', sans-serif;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.6s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 28px rgba(76, 130, 80, 0.35);
        }

        .btn:hover::before {
            left: 100%;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
            color: #4c8250;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            gap: 12px;
            color: #5a9562;
        }

        .error-message {
            background: rgba(220, 53, 69, 0.08);
            color: #8b3a3f;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid rgba(220, 53, 69, 0.15);
            margin-bottom: 20px;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            nav {
                padding: 16px 20px;
                flex-direction: column;
                gap: 12px;
            }

            .nav-links {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap;
            }

            .container {
                padding: 16px;
            }

            .form-card {
                padding: 28px;
            }

            h2 {
                font-size: 24px;
            }

            body::before {
                display: none;
            }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">✏️ Edit Produk</div>
    <div class="nav-links">
        <a href="/products">Kembali</a>
        <a href="/logout" class="logout-btn">Keluar</a>
    </div>
</nav>

<div class="container">
    <div class="form-card">
        <h2>Edit Produk</h2>
        <p class="subtitle">Perbarui informasi produk Anda</p>

        @if($errors->any())
            <div class="error-message">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="name" value="{{ $product->name }}" placeholder="Masukkan nama produk" required>
            </div>

            <div class="form-group">
                <label>Harga Produk</label>
                <input type="number" name="price" value="{{ $product->price }}" placeholder="Masukkan harga" min="0" required>
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="description" placeholder="Masukkan deskripsi produk" required>{{ $product->description }}</textarea>
            </div>

            <button class="btn" type="submit">Update Produk</button>
        </form>

        <a class="back-link" href="{{ route('products.index') }}">← Kembali ke Daftar Produk</a>
    </div>
</div>

</body>
</html>