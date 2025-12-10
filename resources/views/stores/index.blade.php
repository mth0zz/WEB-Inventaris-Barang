<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kelola Toko</title>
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
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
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

        .btn-danger {
            background: #dc3545;
            color: white;
            padding: 8px 12px;
            font-size: 12px;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .btn-secondary {
            background: rgba(76, 130, 80, 0.08);
            color: #4c8250;
            border: 1px solid rgba(76, 130, 80, 0.15);
        }

        .btn-secondary:hover {
            background: rgba(76, 130, 80, 0.12);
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
        }

        .actions a {
            color: #4c8250;
            text-decoration: none;
            font-weight: 600;
            padding: 6px 10px;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 12px;
        }

        .actions a:hover {
            background: rgba(76, 130, 80, 0.1);
        }

        .empty-state {
            text-align: center;
            padding: 48px 24px;
            color: #888884;
        }

        .empty-state p {
            font-size: 16px;
            margin-bottom: 20px;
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

            .header {
                justify-content: center;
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
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🏪 Kelola Toko</h1>
            <a class="btn btn-primary" href="{{ route('stores.create') }}">+ Buat Toko Baru</a>
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="table-wrapper">
            @if($stores->isEmpty())
                <div class="empty-state">
                    <p>📦 Belum ada toko yang dibuat</p>
                    <p style="font-size: 14px; color: #b8b8b4;">Klik tombol "Buat Toko Baru" di atas untuk memulai</p>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="35%">Nama Toko</th>
                            <th width="40%">Alamat</th>
                            <th width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stores as $s)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $s->name }}</strong>
                            </td>
                            <td>{{ $s->address ?? '-' }}</td>
                            <td class="actions">
                                <a href="{{ route('stores.edit', $s->id) }}">Edit</a>
                                <form action="{{ route('stores.destroy', $s->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus toko ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>

        <a class="back-link" href="/dashboard">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
