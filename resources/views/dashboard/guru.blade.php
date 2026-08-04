<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Guru</title>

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
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .header {
            margin-bottom: 25px;
        }

        h1 {
            margin: 0 0 5px;
        }

        .subtitle {
            color: #666;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
        }

        .student {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            color: #555;
            font-size: 14px;
        }

        .info div {
            line-height: 1.6;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #dcfce7;
            color: #166534;
            font-size: 12px;
        }

        .actions {
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #eee;
        }

        .detail-button {
            display: inline-block;
            background: #800020;
            color: white;
            text-decoration: none;
            padding: 9px 16px;
            border-radius: 6px;
            font-size: 14px;
        }

        .detail-button:hover {
            background: #660019;
        }

        .empty {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            color: #777;
        }

        @media (max-width: 700px) {
            .navbar {
                padding: 15px 20px;
            }

            .container {
                margin: 25px auto;
            }

            .info {
                grid-template-columns: 1fr;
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

        <div class="header">

            <h1>Dashboard Guru</h1>

            <div class="subtitle">
                Daftar siswa PKL yang menjadi tanggung jawab Anda.
            </div>

        </div>


        {{-- DATA PEMETAAN --}}
        @forelse ($placements as $placement)

            <div class="card">

                <div class="student">
                    {{ $placement->student->name }}
                </div>

                <div class="info">

                    <div>
                        <strong>Perusahaan:</strong><br>
                        {{ $placement->company->name }}
                    </div>

                    <div>
                        <strong>Mentor:</strong><br>
                        {{ $placement->mentor->name }}
                    </div>

                    <div>
                        <strong>Tanggal Mulai:</strong><br>
                        {{ $placement->start_date?->format('d-m-Y') }}
                    </div>

                    <div>
                        <strong>Tanggal Selesai:</strong><br>
                        {{ $placement->end_date?->format('d-m-Y') }}
                    </div>

                    <div>
                        <strong>Status:</strong><br>

                        <span class="badge">
                            {{ ucfirst($placement->status) }}
                        </span>
                    </div>

                </div>


                {{-- TOMBOL DETAIL --}}
                <div class="actions">

                    <a
                        href="{{ route('pkl-placements.show', $placement) }}"
                        class="detail-button"
                    >
                        Lihat Detail
                    </a>

                </div>

            </div>

        @empty

            <div class="empty">
                Belum ada siswa PKL yang dipetakan kepada Anda.
            </div>

        @endforelse

    </div>

</body>
</html>