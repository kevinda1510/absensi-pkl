<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pemetaan PKL</title>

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
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,.06);
        }

        h1 {
            margin: 0 0 8px;
        }

        .subtitle {
            color: #666;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
            font-size: 14px;
        }

        select,
        input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        select:focus,
        input:focus {
            outline: none;
            border-color: #7f1d1d;
        }

        .error {
            margin-top: 5px;
            color: #dc2626;
            font-size: 13px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            padding: 11px 18px;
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

        .btn-secondary {
            background: #e5e7eb;
            color: #222;
        }

        .required {
            color: #dc2626;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h1>Edit Pemetaan PKL</h1>

        <div class="subtitle">
            Perbarui data pemetaan siswa.
        </div>

        <form
            action="{{ route('pkl-placements.update', $pklPlacement) }}"
            method="POST"
        >

            @csrf
            @method('PUT')

            {{-- SISWA --}}
            <div class="form-group">
                <label for="student_id">
                    Siswa <span class="required">*</span>
                </label>

                <select name="student_id" id="student_id" required>
                    <option value="">-- Pilih Siswa --</option>

                    @foreach ($students as $student)
                        <option
                            value="{{ $student->id }}"
                            {{ old('student_id', $pklPlacement->student_id) == $student->id ? 'selected' : '' }}
                        >
                            {{ $student->name }}
                            @if ($student->nisn)
                                - {{ $student->nisn }}
                            @endif
                        </option>
                    @endforeach
                </select>

                @error('student_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>


            {{-- PERUSAHAAN --}}
            <div class="form-group">
                <label for="company_id">
                    Perusahaan / Tempat PKL <span class="required">*</span>
                </label>

                <select name="company_id" id="company_id" required>
                    <option value="">-- Pilih Perusahaan --</option>

                    @foreach ($companies as $company)
                        <option
                            value="{{ $company->id }}"
                            {{ old('company_id', $pklPlacement->company_id) == $company->id ? 'selected' : '' }}
                        >
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>

                @error('company_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>


            {{-- GURU --}}
            <div class="form-group">
                <label for="teacher_id">
                    Guru Pembimbing <span class="required">*</span>
                </label>

                <select name="teacher_id" id="teacher_id" required>
                    <option value="">-- Pilih Guru Pembimbing --</option>

                    @foreach ($teachers as $teacher)
                        <option
                            value="{{ $teacher->id }}"
                            {{ old('teacher_id', $pklPlacement->teacher_id) == $teacher->id ? 'selected' : '' }}
                        >
                            {{ $teacher->name }}
                        </option>
                    @endforeach
                </select>

                @error('teacher_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>


            {{-- MENTOR --}}
            <div class="form-group">
                <label for="mentor_id">
                    Mentor Perusahaan <span class="required">*</span>
                </label>

                <select name="mentor_id" id="mentor_id" required>
                    <option value="">-- Pilih Mentor --</option>

                    @foreach ($mentors as $mentor)
                        <option
                            value="{{ $mentor->id }}"
                            {{ old('mentor_id', $pklPlacement->mentor_id) == $mentor->id ? 'selected' : '' }}
                        >
                            {{ $mentor->name }}
                        </option>
                    @endforeach
                </select>

                @error('mentor_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>


            {{-- TANGGAL MULAI --}}
            <div class="form-group">
                <label for="start_date">
                    Tanggal Mulai PKL <span class="required">*</span>
                </label>

                <input
                    type="date"
                    name="start_date"
                    id="start_date"
                    value="{{ old('start_date', optional($pklPlacement->start_date)->format('Y-m-d')) }}"
                    required
                >

                @error('start_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>


            {{-- TANGGAL SELESAI --}}
            <div class="form-group">
                <label for="end_date">
                    Tanggal Selesai PKL <span class="required">*</span>
                </label>

                <input
                    type="date"
                    name="end_date"
                    id="end_date"
                    value="{{ old('end_date', optional($pklPlacement->end_date)->format('Y-m-d')) }}"
                    required
                >

                @error('end_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>


            {{-- STATUS --}}
            <div class="form-group">
                <label for="status">
                    Status <span class="required">*</span>
                </label>

                <select name="status" id="status" required>

                    <option
                        value="aktif"
                        {{ old('status', $pklPlacement->status) === 'aktif' ? 'selected' : '' }}
                    >
                        Aktif
                    </option>

                    <option
                        value="selesai"
                        {{ old('status', $pklPlacement->status) === 'selesai' ? 'selected' : '' }}
                    >
                        Selesai
                    </option>

                    <option
                        value="dibatalkan"
                        {{ old('status', $pklPlacement->status) === 'dibatalkan' ? 'selected' : '' }}
                    >
                        Dibatalkan
                    </option>

                </select>

                @error('status')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>


            {{-- BUTTON --}}
            <div class="actions">

                <a
                    href="{{ route('pkl-placements.index') }}"
                    class="btn btn-secondary"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>