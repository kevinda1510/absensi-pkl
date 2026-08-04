<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Jurnal Harian PKL</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        .form-group { margin-bottom: 15px; }
        .row-time { display: flex; gap: 10px; }
        .row-time .form-group { flex: 1; }
        label { font-weight: 600; display: block; margin-bottom: 5px; }
        input[type="text"], input[type="date"], input[type="time"], textarea, input[type="file"] { width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 6px; box-sizing: border-box; }
        button { background-color: #4CAF50; color: white; border: none; padding: 12px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; width: 100%; }
        button:hover { background-color: #45a049; }
        .btn-back { display: inline-block; margin-bottom: 15px; color: #666; text-decoration: none; }
    </style>
</head>
<body>

    <div class="container">
        <a href="{{ route('journals.index') }}" class="btn-back">← Kembali ke Riwayat</a>
        <h2>✍️ Isi Jurnal Kegiatan Harian</h2>

        <form action="{{ route('journals.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Tanggal Kegiatan:</label>
                <input type="date" name="date" value="{{ date('Y-m-d') }}" required>
            </div>

            <!-- INPUT JAM MULAI & SELESAI -->
            <div class="row-time">
                <div class="form-group">
                    <label>Jam Mulai:</label>
                    <input type="time" name="time_start" value="08:00" required>
                </div>
                <div class="form-group">
                    <label>Jam Selesai:</label>
                    <input type="time" name="time_end" value="16:00" required>
                </div>
            </div>

            <div class="form-group">
                <label>Judul / Nama Kegiatan:</label>
                <input type="text" name="title" placeholder="Contoh: Slicing UI Figma ke Blade Template" required>
            </div>

            <div class="form-group">
                <label>Deskripsi Pekerjaan Detail:</label>
                <textarea name="description" rows="5" placeholder="Jelaskan detail tugas yang kamu kerjakan hari ini..." required></textarea>
            </div>

            <div class="form-group">
                <label>Bukti Foto Kegiatan (Opsional):</label>
                <input type="file" name="photo" accept="image/*">
            </div>

            <button type="submit">Simpan Jurnal Harian</button>
        </form>
    </div>

</body>
</html>