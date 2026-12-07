<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Outlet - GIOI Group</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #1c1917;
            margin: 20px;
        }
        .header {
            border-bottom: 2px solid #1C2D27;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #1C2D27;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header p {
            margin: 4px 0 0;
            font-size: 10px;
            color: #57534e;
        }
        .meta {
            margin-bottom: 14px;
            font-size: 10px;
            color: #44403c;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #d6d3d1;
            padding: 7px 8px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #1C2D27;
            color: #fef3c7;
            font-size: 10px;
            text-transform: uppercase;
        }
        tr:nth-child(even) td {
            background-color: #faf7f2;
        }
        .footer {
            margin-top: 18px;
            font-size: 9px;
            color: #78716c;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $profile?->company_name ?? 'GIOI GROUP' }} — Laporan Data Outlet Resmi</h1>
        <p>{{ $profile?->tagline ?? 'Restaurant & Lifestyle Group' }} &bull; {{ $profile?->email ?? 'partnership@gioigroup.com' }}</p>
    </div>

    <div class="meta">
        <strong>Filter Wilayah:</strong> {{ $selectedCity !== '' ? $selectedCity : 'Seluruh Kota' }}
        &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Total Outlet:</strong> {{ $outlets->count() }} Cabang
        &nbsp;&nbsp;|&nbsp;&nbsp;
        <strong>Dicetak pada:</strong> {{ $generatedAt }}
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 4%;">No</th>
                <th style="width: 18%;">Nama Outlet</th>
                <th style="width: 15%;">Brand</th>
                <th style="width: 12%;">Kota</th>
                <th style="width: 27%;">Alamat Lengkap</th>
                <th style="width: 11%;">Kapasitas</th>
                <th style="width: 13%;">Kontak RSVP</th>
            </tr>
        </thead>
        <tbody>
            @forelse($outlets as $index => $outlet)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><strong>{{ $outlet->name }}</strong></td>
                    <td>{{ $outlet->brand }}</td>
                    <td>{{ $outlet->city }}</td>
                    <td>{{ $outlet->address }}</td>
                    <td>{{ $outlet->capacity }}</td>
                    <td>{{ $outlet->rsvp }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data outlet tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dokumen ini digenerate otomatis oleh Sistem Backend {{ $profile?->company_name ?? 'GIOI GROUP' }}.
    </div>
</body>
</html>
