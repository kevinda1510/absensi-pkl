<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pemetaan PKL</title>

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

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h1 {
            margin: 0;
            font-size: 28px;
        }

        .subtitle {
            margin-top: 7px;
            color: #666;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-primary {
            background: #7f1d1d;
            color: white;
        }

        .btn-primary:hover {
            background: #681717;
        }

        .btn-secondary {
            background: #e5e7eb;
            color: #222;
        }

        .btn-info {
            background: #374151;
            color: white;
        }

        .btn-danger {
            background: #dc2626;
            color: white;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
            overflow: hidden;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f9fafb;
            text-align: left;
            padding: 14px;
            font-size: 13px;
            color: #555;
            border-bottom: 1px solid #e5e7eb;
            white-space: nowrap;
        }

        td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .actions .btn {
            padding: 7px 11px;
            font-size: 12px;
        }

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-aktif {
            background: #dcfce7;
            color: #166534;
        }

        .status-selesai {
            background: #e5e7eb;
            color: #374151;
        }

        .status-dibatalkan {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 50px 20px;
            color: #777;
        }

        form {
            display: inline;
        }

        @media (max-width: 700px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    {{-- HEADER --}}
    <div class="header">

        <div>
            <h1>Pemetaan PKL</h1>

            <div class="subtitle">
                Kelola penempatan siswa, guru pembimbing, mentor, dan perusahaan.
            </div>
        </div>

        <a
            href="{{ route('pkl-placements.create') }}"
            class="btn btn-primary"
        >
            + Tambah Pemetaan
        </a>

    </div>


    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif


    {{-- TABLE --}}
    <div class="card">

        @if ($placements->count())

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Siswa</th>
                            <th>Perusahaan</th>
                            <th>Guru Pembimbing</th>
                            <th>Mentor</th>
                            <th>Periode</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($placements as $placement)

                            <tr>

                                {{-- NO --}}
                                <td>
                                    {{ $loop->iteration }}
                                </td>


                                {{-- SISWA --}}
                                <td>
                                    <strong>
                                        {{ $placement->student->name ?? '-' }}
                                    </strong>

                                    @if ($placement->student?->nisn)
                                        <br>
                                        <small style="color:#777;">
                                            NISN: {{ $placement->student->nisn }}
                                        </small>
                                    @endif
                                </td>


                                {{-- PERUSAHAAN --}}
                                <td>
                                    {{ $placement->company->name ?? '-' }}
                                </td>


                                {{-- GURU --}}
                                <td>
                                    {{ $placement->teacher->name ?? '-' }}
                                </td>


                                {{-- MENTOR --}}
                                <td>
                                    {{ $placement->mentor->name ?? '-' }}
                                </td>


                                {{-- PERIODE --}}
                                <td>
                                    {{ $placement->start_date?->format('d/m/Y') ?? '-' }}
                                    <br>
                                    <span style="color:#777;">
                                        s/d
                                    </span>
                                    <br>
                                    {{ $placement->end_date?->format('d/m/Y') ?? '-' }}
                                </td>


                                {{-- STATUS --}}
                                <td>

                                    @php
                                        $statusClass = match ($placement->status) {
                                            'aktif' => 'status-aktif',
                                            'selesai' => 'status-selesai',
                                            'dibatalkan' => 'status-dibatalkan',
                                            default => 'status-selesai',
                                        };
                                    @endphp

                                    <span class="status {{ $statusClass }}">
                                        {{ ucfirst($placement->status ?? '-') }}
                                    </span>

                                </td>


                                {{-- ACTION --}}
                                <td>

                                    <div class="actions">

                                        <a
                                            href="{{ route('pkl-placements.show', $placement) }}"
                                            class="btn btn-info"
                                        >
                                            Detail
                                        </a>

                                        <a
                                            href="{{ route('pkl-placements.edit', $placement) }}"
                                            class="btn btn-primary"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            action="{{ route('pkl-placements.destroy', $placement) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus pemetaan ini?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger"
                                            >
                                                Hapus
                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty">

                <h3>Belum ada pemetaan PKL</h3>

                <p>
                    Silakan tambahkan data pemetaan PKL terlebih dahulu.
                </p>

                <a
                    href="{{ route('pkl-placements.create') }}"
                    class="btn btn-primary"
                >
                    Tambah Pemetaan
                </a>

            </div>

        @endif

    </div>

</div>

</body>
</html>