<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            flex-wrap: wrap;
            gap: 16px;
        }

        h1 {
            font-size: 36px;
            font-weight: 800;
            color: #2d2d2a;
            letter-spacing: -0.5px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            font-family: 'Outfit', sans-serif;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4c8250 0%, #5a9562 100%);
            color: #fafaf8;
            box-shadow: 0 8px 20px rgba(76, 130, 80, 0.25);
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
            box-shadow: 0 12px 28px rgba(76, 130, 80, 0.35);
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .product-card {
            background: #fafaf8;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(76, 130, 80, 0.08);
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            animation: fadeIn 0.6s ease;
            display: flex;
            flex-direction: column;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 30px 70px rgba(0, 0, 0, 0.12);
        }

        .product-icon {
            font-size: 40px;
            margin-bottom: 12px;
        }

        .product-name {
            font-size: 18px;
            font-weight: 700;
            color: #2d2d2a;
            margin-bottom: 8px;
        }

        .product-price {
            font-size: 24px;
            font-weight: 800;
            color: #4c8250;
            margin-bottom: 12px;
        }

        .product-desc {
            font-size: 14px;
            color: #888884;
            margin-bottom: 16px;
            flex-grow: 1;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .product-actions {
            display: flex;
            gap: 8px;
        }

        .btn-sm {
            flex: 1;
            padding: 10px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            font-family: 'Outfit', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
        }

        .btn-edit-sm {
            background: rgba(76, 130, 80, 0.1);
            color: #4c8250;
            border: 1px solid rgba(76, 130, 80, 0.2);
        }

        .btn-edit-sm:hover {
            background: rgba(76, 130, 80, 0.15);
            transform: translateY(-2px);
        }

        .btn-delete-sm {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .btn-delete-sm:hover {
            background: rgba(220, 53, 69, 0.15);
            transform: translateY(-2px);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: #fafaf8;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(76, 130, 80, 0.08);
        }

        .empty-state p {
            font-size: 18px;
            color: #888884;
            margin-bottom: 20px;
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

            .header {
                justify-content: center;
            }

            h1 {
                font-size: 28px;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            body::before {
                display: none;
            }
        }
    </style>
</head>
<body>

<nav>
    <div class="nav-brand">📦 Produk</div>
    <ul class="nav-links">
        <li><a href="/dashboard">Dashboard</a></li>
        <li><a href="/stores">Toko</a></li>
        <li><a href="/stocks">Stok</a></li>
        <li><a href="/logout" class="logout-btn">Keluar</a></li>
    </ul>
</nav>

<div class="container">
    <div class="header">
        <h1>Daftar Produk</h1>
        <a href="{{ route('products.create') }}" class="btn btn-primary">+ Tambah Produk</a>
    </div>

    @if(count($products) > 0)
        <div class="products-grid">
            @foreach ($products as $p)
            <div class="product-card">
                <div class="product-icon">📦</div>
                <div class="product-name">{{ $p->name }}</div>
                <div class="product-price">Rp {{ number_format($p->price, 0, ',', '.') }}</div>
                <div class="product-desc">{{ $p->description ?? 'Tidak ada deskripsi' }}</div>
                <div class="product-actions">
                    <a href="{{ route('products.edit', $p->id) }}" class="btn-sm btn-edit-sm">✏️ Edit</a>
                    <form action="{{ route('products.destroy', $p->id) }}" method="POST" style="flex: 1;" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-sm btn-delete-sm" style="width: 100%;">🗑️ Hapus</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <p>📭 Belum ada produk</p>
            <a href="{{ route('products.create') }}" class="btn btn-primary">Tambah Produk Pertama Anda</a>
        </div>
    @endif
</div>

</body>
</html>