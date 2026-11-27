<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Tamu · Pameran Harjaba</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-page: #F5F2FA;
            --surface: #FFFFFF;
            --purple: #5B4089;
            --purple-dark: #452F6A;
            --lavender-soft: #EFE8FA;
            --lime: #C5DC33;
            --ink: #1C1726;
            --muted: #6B6478;
            --border: #E4DCF0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-page);
            padding: 24px 16px;
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
        }

        .container {
            max-width: 880px;
            margin: 0 auto;
            background: var(--surface);
            padding: 24px;
            border-radius: 24px;
            border: 1px solid var(--border);
            box-shadow: 0 12px 30px rgba(28, 23, 38, 0.06);
        }

        .header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: var(--purple);
            color: var(--lime);
            font-weight: 700;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        h1 {
            font-size: 20px;
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        .badge-count {
            display: inline-flex;
            align-items: center;
            padding: 4px 10px;
            border-radius: 999px;
            background: var(--lavender-soft);
            color: var(--purple);
            font-size: 12px;
            font-weight: 600;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            padding: 10px 18px;
            border-radius: 999px;
            background: var(--purple);
            color: #FFFFFF;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
        }

        .btn-back:hover {
            background: var(--purple-dark);
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
            font-size: 13.5px;
        }

        th {
            background: var(--bg-page);
            color: var(--purple);
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .empty {
            text-align: center;
            color: var(--muted);
            padding: 28px 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="title-wrap">
                <div class="logo-icon">h</div>
                <h1>Daftar Tamu Harjaba</h1>
                <span class="badge-count">{{ $guests->count() }} tamu</span>
            </div>
            <a class="btn-back" href="{{ route('guests.create') }}">+ Form Buku Tamu</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>No. HP</th>
                        <th>Alamat</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($guests as $guest)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $guest->nama }}</td>
                            <td>{{ $guest->telp }}</td>
                            <td>{{ $guest->alamat }}</td>
                            <td>{{ $guest->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty" colspan="5">Belum ada tamu yang mengisi buku tamu.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
