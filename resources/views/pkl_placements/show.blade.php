<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Detail Pemetaan PKL</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f5f6f8;
            color: #222;
        }

        .navbar {
            background: #800020;
            color: white;
            padding: 16px 30px;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            margin: 0;
            font-size: 20px;
        }

        .logout-form {
            margin: 0;
        }

        .logout-button {
            border: 1px solid rgba(255, 255, 255, 0.5);
            background: transparent;
            color: white;

            padding: 8px 15px;
            border-radius: 6px;

            cursor: pointer;
            font-size: 14px;
        }

        .logout-button:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;

            color: #800020;
            text-decoration: none;

            font-size: 14px;
            font-weight: bold;
        }

        .back:hover {
            text-decoration: underline;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0 0 5px;
        }

        .subtitle {
            color: #666;
        }

        .card {
            background: white;
            border-radius: 10px;

            padding: 25px;
            margin-bottom: 20px;

            box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
        }

        .card-title {
            margin: 0 0 20px;

            font-size: 18px;
            font-weight: bold;

            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
        }

        .info-grid {
            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 20px;
        }

        .info-item {
            line-height: 1.6;
        }

        .label {
            display: block;

            color: #777;

            font-size: 13px;
            margin-bottom: 3px;
        }

        .value {
            font-size: 15px;
            font-weight: 500;
        }

        .badge {
            display: inline-block;

            padding: 6px 12px;

            border-radius: 20px;

            background: #dcfce7;
            color: #166534;

            font-size: 12px;
            font-weight: bold;
        }

        .actions {
            margin-top: 25px;

            display: flex;
            gap: 10px;
        }

        .button {
            display: inline-block;

            padding: 10px 16px;

            border-radius: 6px;

            text-decoration: none;

            font-size: 14px;
        }

        .button-back {
            background: #e5e7eb;
            color: #333;
        }

        .button-back:hover {
            background: #d1d5db;
        }

        @media (max-width: 700px) {

            .navbar {
                padding: 15px 20px;
            }

            .container {
                margin: 25px auto;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav class="navbar">

        <h2>Dashboard Guru</h2>

        <form
            method="POST"
            action="{{ route('logout') }}"
            class="logout-form"
        >
            @csrf

            <button
                type="submit"
                class="logout-button"
            >
                Logout
            </button>
        </form>

    </nav>


    {{-- CONTENT --}}
    <div class="container">

        {{-- KEMBALI --}}
        <a
            href="{{ route('dashboard.guru') }}"
            class="back"
        >
            ← Kembali ke Dashboard
        </a>


        {{-- HEADER --}}
        <div class="header">

            <h1>Detail Pemetaan PKL</h1>

            <div class="subtitle">
                Informasi lengkap siswa yang menjadi tanggung jawab Anda.
            </div>

        </div>


        {{-- DATA SISWA --}}
        <div class="card">

            <h2 class="card-title">
                Data Siswa
            </h2>

            <div class="info-grid">

                <div class="info-item">

                    <span class="label">
                        Nama Siswa
                    </span>

                    <span class="value">
                        {{ $pklPlacement->student->name }}
                    </span>

                </div>


                <div class="info-item">

                    <span class="label">
                        NISN
                    </span>

                    <span class="value">
                        {{ $pklPlacement->student->nisn ?? '-' }}
                    </span>

                </div>

            </div>

        </div>


        {{-- DATA PERUSAHAAN --}}
        <div class="card">

            <h2 class="card-title">
                Tempat PKL
            </h2>

            <div class="info-grid">

                <div class="info-item">

                    <span class="label">
                        Nama Perusahaan
                    </span>

                    <span class="value">
                        {{ $pklPlacement->company->name }}
                    </span>

                </div>


                <div class="info-item">

                    <span class="label">
                        Alamat
                    </span>

                    <span class="value">
                        {{ $pklPlacement->company->address ?? '-' }}
                    </span>

                </div>

            </div>

        </div>


        {{-- PEMBIMBING --}}
        <div class="card">

            <h2 class="card-title">
                Pembimbing PKL
            </h2>

            <div class="info-grid">

                <div class="info-item">

                    <span class="label">
                        Guru Pembimbing
                    </span>

                    <span class="value">
                        {{ $pklPlacement->teacher->name }}
                    </span>

                </div>


                <div class="info-item">

                    <span class="label">
                        Mentor Perusahaan
                    </span>

                    <span class="value">
                        {{ $pklPlacement->mentor->name }}
                    </span>

                </div>

            </div>

        </div>


        {{-- PERIODE PKL --}}
        <div class="card">

            <h2 class="card-title">
                Periode PKL
            </h2>

            <div class="info-grid">

                <div class="info-item">

                    <span class="label">
                        Tanggal Mulai
                    </span>

                    <span class="value">
                        {{ $pklPlacement->start_date?->format('d-m-Y') ?? '-' }}
                    </span>

                </div>


                <div class="info-item">

                    <span class="label">
                        Tanggal Selesai
                    </span>

                    <span class="value">
                        {{ $pklPlacement->end_date?->format('d-m-Y') ?? '-' }}
                    </span>

                </div>


                <div class="info-item">

                    <span class="label">
                        Status
                    </span>

                    <span class="badge">
                        {{ ucfirst($pklPlacement->status ?? '-') }}
                    </span>

                </div>

            </div>

        </div>


        {{-- ACTION --}}
        <div class="actions">

            <a
                href="{{ route('dashboard.guru') }}"
                class="button button-back"
            >
                Kembali
            </a>

        </div>

    </div>

</body>

</html>