<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Absensi PKL</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        h2 {
            margin: 0;
            color: #1a202c;
        }

        .btn-add {
            background-color: #2196F3;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            transition: background 0.2s;
        }

        .btn-add:hover {
            background-color: #1976D2;
        }

        .alert-success {
            background-color: #e8f5e9;
            color: #2e7d32;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid #4caf50;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #e0e0e0;
        }

        th {
            background-color: #f8f9fa;
            color: #495057;
            font-weight: 600;
        }

        tr:hover {
            background-color: #f1f5f9;
        }

        .img-preview {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ddd;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
            text-transform: capitalize;
        }

        .badge-hadir { background-color: #e8f5e9; color: #2e7d32; }
        .badge-izin { background-color: #fff8e1; color: #f57f17; }
        .badge-sakit { background-color: #ffebee; color: #c62828; }

        .location-link {
            color: #1e88e5;
            text-decoration: none;
            font-weight: 500;
        }

        .location-link:hover {
            text-decoration: underline;
        }

        .empty-state {
            text-align: center;
            color: #888;
            padding: 20px;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h2>📋 Riwayat Absensi PKL</h2>
            <a href="{{ route('attendances.create') }}" class="btn-add">+ Tambah Absen Baru</a>
        </div>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto Selfie</th>
                    <th>Status</th>
                    <th>Tanggal & Waktu</th>
                    <th>Koordinat GPS</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if($item->photo_in && $item->photo_in != 'default.jpg')
                            <img src="{{ asset('storage/' . $item->photo_in) }}" class="img-preview" alt="Foto Absen">
                        @else
                            <span style="color: #999;">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ strtolower($item->status) }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td>
                        <strong>{{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}</strong>
                        <br>
                        <small style="color: #666;">{{ $item->time_in }} WIB</small>
                    </td>
                    <td>
                        @if($item->latitude_in && $item->longitude_in)
                            <a href="https://maps.google.com/?q={{ $item->latitude_in }},{{ $item->longitude_in }}" target="_blank" class="location-link">
                                📍 {{ number_format($item->latitude_in, 4) }}, {{ number_format($item->longitude_in, 4) }}
                            </a>
                        @else
                            <span style="color: #999;">Tidak ada GPS</span>
                        @endif
                    </td>
                    <td>{{ $item->note ?? $item->notes ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="empty-state">Belum ada data absensi tercatat.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>