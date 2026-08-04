<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Harian PKL</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; padding: 20px; }
        .container { max-width: 950px; margin: 0 auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn-add { background-color: #2196F3; color: white; padding: 10px 18px; text-decoration: none; border-radius: 6px; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #e0e0e0; }
        th { background-color: #f8f9fa; color: #495057; }
        .badge { padding: 4px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; }
        .badge-pending { background-color: #fff8e1; color: #f57f17; }
        .badge-approved { background-color: #e8f5e9; color: #2e7d32; }
        .badge-rejected { background-color: #ffebee; color: #c62828; }
        .img-preview { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; }
        .alert-success { background-color: #e8f5e9; color: #2e7d32; padding: 12px; border-radius: 6px; margin-bottom: 20px; }
        .duration-tag { background: #e3f2fd; color: #1565c0; padding: 2px 6px; border-radius: 4px; font-size: 11px; font-weight: bold; display: inline-block; margin-top: 4px; }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h2>📖 Jurnal / Logbook Harian</h2>
            <a href="{{ route('journals.create') }}" class="btn-add">+ Isi Jurnal Hari Ini</a>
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
                    <th>Tanggal & Waktu</th>
                    <th>Kegiatan</th>
                    <th>Deskripsi</th>
                    <th>Foto</th>
                    <th>Status ACC</th>
                </tr>
            </thead>
            <tbody>
                @forelse($journals as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <strong>{{ \Carbon\Carbon::parse($item->date)->format('d M Y') }}</strong><br>
                        @if($item->time_start && $item->time_end)
                            <small style="color: #555;">
                                ⏰ {{ \Carbon\Carbon::parse($item->time_start)->format('H:i') }} - {{ \Carbon\Carbon::parse($item->time_end)->format('H:i') }} WIB
                            </small>
                        @else
                            <small style="color: #999;">-</small>
                        @endif
                    </td>
                    <td><strong>{{ $item->title }}</strong></td>
                    <td>{{ Str::limit($item->description, 50) }}</td>
                    <td>
                        @if($item->photo)
                            <img src="{{ asset('storage/' . $item->photo) }}" class="img-preview" alt="Foto">
                        @else
                            <span style="color: #999;">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge badge-{{ $item->status }}">
                            {{ $item->status == 'pending' ? 'Menunggu ACC' : ($item->status == 'approved' ? 'Disetujui' : 'Ditolak') }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #888; padding: 20px;">Belum ada jurnal yang diisi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</body>
</html>