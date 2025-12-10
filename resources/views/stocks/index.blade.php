<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kelola Stok</title>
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
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        .header {
            margin-bottom: 32px;
        }

        h1 {
            font-size: 36px;
            font-weight: 800;
            color: #2d2d2a;
            letter-spacing: -0.5px;
            margin-bottom: 8px;
        }

        .subtitle {
            font-size: 14px;
            color: #888884;
        }

        .alert {
            padding: 14px 16px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            border: 1px solid;
            background: rgba(76, 130, 80, 0.08);
            color: #4c8250;
            border-color: rgba(76, 130, 80, 0.15);
        }

        .table-wrapper {
            background: #fafaf8;
            border-radius: 20px;
            padding: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08),
                        0 0 1px rgba(76, 130, 80, 0.1);
            border: 1px solid rgba(76, 130, 80, 0.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: rgba(76, 130, 80, 0.05);
            color: #2d2d2a;
            font-weight: 700;
            padding: 14px 16px;
            text-align: left;
            border-bottom: 2px solid rgba(76, 130, 80, 0.1);
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
        }

        td {
            padding: 14px 16px;
            border-bottom: 1px solid #e8e8e0;
            color: #2d2d2a;
        }

        tr:hover {
            background: rgba(76, 130, 80, 0.03);
        }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 8px 12px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 12px;
            font-family: 'Outfit', sans-serif;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4c8250 0%, #5a9562 100%);
            color: #fafaf8;
            box-shadow: 0 4px 12px rgba(76, 130, 80, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(76, 130, 80, 0.25);
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: #888884;
        }

        .empty-state p {
            font-size: 16px;
            margin-bottom: 8px;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 24px;
            color: #4c8250;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            gap: 12px;
            color: #5a9562;
        }

        @media (max-width: 768px) {
            h1 {
                font-size: 28px;
            }

            body::before {
                display: none;
            }

            .table-wrapper {
                padding: 16px;
            }

            table {
                font-size: 14px;
            }

            td, th {
                padding: 10px 8px;
            }

            .actions {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Kelola Stok Produk</h1>
            <p class="subtitle">Monitor dan perbarui stok produk Anda</p>
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="table-wrapper">
            @forelse($products as $p)
                @if($loop->first)
                    <table>
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="30%">Produk</th>
                                <th width="25%">Toko</th>
                                <th width="15%">Stok</th>
                                <th width="25%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                @endif

                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <strong>{{ $p->name }}</strong>
                    </td>
                    <td>{{ $p->store->name ?? '-' }}</td>
                    <td>
                        <strong style="color: #4c8250; font-size: 16px;">{{ $p->stock }}</strong>
                    </td>
                    <td class="actions">
                        <a class="btn btn-primary" href="{{ route('stocks.edit', $p->id) }}">Edit</a>
                        <form action="{{ route('stocks.destroy', $p->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin me-reset stok produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Reset</button>
                        </form>
                    </td>
                </tr>

                @if($loop->last)
                        </tbody>
                    </table>
                @endif
            @empty
                <div class="empty-state">
                    <p>📦 Belum ada produk dalam sistem</p>
                </div>
            @endforelse
        </div>

        <a class="back-link" href="/dashboard">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
