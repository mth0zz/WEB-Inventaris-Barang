<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Toko</title>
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
            padding: 20px;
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

        .container {
            width: 100%;
            max-width: 500px;
            position: relative;
            z-index: 10;
        }

        .card {
            background: #fafaf8;
            border-radius: 24px;
            padding: 40px;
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

        h1 {
            font-size: 28px;
            font-weight: 800;
            color: #2d2d2a;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .subtitle {
            font-size: 14px;
            color: #888884;
            margin-bottom: 24px;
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

        input {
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
        }

        input::placeholder {
            color: #b8b8b4;
        }

        input:focus {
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

        .error-message {
            background: rgba(220, 53, 69, 0.08);
            color: #8b3a3f;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid rgba(220, 53, 69, 0.15);
            margin-bottom: 20px;
            font-size: 14px;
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

        @media (max-width: 480px) {
            .card {
                padding: 28px;
            }

            h1 {
                font-size: 24px;
            }

            body::before {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Edit Toko</h1>
            <p class="subtitle">Perbarui informasi toko Anda</p>

            @if($errors->any())
                <div class="error-message">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('stores.update', $store->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Toko</label>
                    <input type="text" name="name" value="{{ $store->name }}" placeholder="Masukkan nama toko" required>
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <input type="text" name="address" value="{{ $store->address }}" placeholder="Masukkan alamat toko">
                </div>

                <button class="btn" type="submit">Simpan Perubahan</button>
            </form>

            <a class="back-link" href="{{ route('stores.index') }}">← Kembali ke Daftar Toko</a>
        </div>
    </div>
</body>
</html>
