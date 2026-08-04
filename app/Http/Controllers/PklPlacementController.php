<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\PklPlacement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PklPlacementController extends Controller

{
    /**
     * Menampilkan semua data pemetaan PKL.
     */
    public function index()
    {
        $placements = PklPlacement::with([
            'student',
            'company',
            'teacher',
            'mentor',
        ])
        ->latest()
        ->get();

        return view('pkl_placements.index', compact('placements'));
    }

    /**
     * Menampilkan form pemetaan PKL.
     */
    public function create()
    {
        $students = User::where('role', 'siswa')
            ->orderBy('name')
            ->get();

        $teachers = User::where('role', 'guru')
            ->orderBy('name')
            ->get();

        $mentors = User::where('role', 'mentor')
            ->orderBy('name')
            ->get();

        $companies = Company::orderBy('name')->get();

        return view('pkl_placements.create', compact(
            'students',
            'teachers',
            'mentors',
            'companies'
        ));
    }

    /**
     * Menyimpan pemetaan PKL baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'teacher_id' => ['required', 'exists:users,id'],
            'mentor_id' => ['required', 'exists:users,id'],
            'company_id' => ['required', 'exists:companies,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:aktif,selesai,dibatalkan'],
        ]);

        $student = User::findOrFail($validated['student_id']);
        $teacher = User::findOrFail($validated['teacher_id']);
        $mentor = User::findOrFail($validated['mentor_id']);

        // Pastikan user yang dipilih benar-benar memiliki role yang sesuai.
        if ($student->role !== 'siswa') {
            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => 'User yang dipilih bukan siswa.',
                ]);
        }

        if ($teacher->role !== 'guru') {
            return back()
                ->withInput()
                ->withErrors([
                    'teacher_id' => 'User yang dipilih bukan guru.',
                ]);
        }

        if ($mentor->role !== 'mentor') {
            return back()
                ->withInput()
                ->withErrors([
                    'mentor_id' => 'User yang dipilih bukan mentor.',
                ]);
        }

        PklPlacement::create($validated);

        return redirect()
            ->route('pkl-placements.index')
            ->with('success', 'Pemetaan PKL berhasil dibuat.');
    }

    /**
     * Menampilkan detail pemetaan.
     */
   public function show(PklPlacement $pklPlacement)
{
    $user = Auth::user();

    /*
    |--------------------------------------------------------------------------
    | Hak akses berdasarkan role
    |--------------------------------------------------------------------------
    */

    // Hubin boleh melihat semua pemetaan PKL.
    if ($user->isHubin()) {
        // Tidak perlu pengecekan tambahan.
    }

    // Guru hanya boleh melihat siswa yang menjadi bimbingannya.
    elseif ($user->isGuru()) {
        if ($pklPlacement->teacher_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke data siswa ini.');
        }
    }

    // Mentor hanya boleh melihat siswa yang menjadi tanggung jawabnya.
    elseif ($user->isMentor()) {
        if ($pklPlacement->mentor_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke data siswa ini.');
        }
    }

    // Siswa hanya boleh melihat data PKL miliknya sendiri.
    elseif ($user->isSiswa()) {
        if ($pklPlacement->student_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke data PKL ini.');
        }
    }

    // Role lain tidak diperbolehkan.
    else {
        abort(403, 'Anda tidak memiliki akses ke data ini.');
    }

    /*
    |--------------------------------------------------------------------------
    | Load relasi
    |--------------------------------------------------------------------------
    */

    $pklPlacement->load([
        'student',
        'company',
        'teacher',
        'mentor',
    ]);

    return view('pkl_placements.show', compact('pklPlacement'));
}
    /**
     * Menampilkan form edit pemetaan.
     */
    public function edit(PklPlacement $pklPlacement)
    {
        $students = User::where('role', 'siswa')
            ->orderBy('name')
            ->get();

        $teachers = User::where('role', 'guru')
            ->orderBy('name')
            ->get();

        $mentors = User::where('role', 'mentor')
            ->orderBy('name')
            ->get();

        $companies = Company::orderBy('name')->get();

        return view('pkl_placements.edit', compact(
            'pklPlacement',
            'students',
            'teachers',
            'mentors',
            'companies'
        ));
    }

    /**
     * Memperbarui pemetaan PKL.
     */
    public function update(Request $request, PklPlacement $pklPlacement)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'teacher_id' => ['required', 'exists:users,id'],
            'mentor_id' => ['required', 'exists:users,id'],
            'company_id' => ['required', 'exists:companies,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:aktif,selesai,dibatalkan'],
        ]);

        $student = User::findOrFail($validated['student_id']);
        $teacher = User::findOrFail($validated['teacher_id']);
        $mentor = User::findOrFail($validated['mentor_id']);

        if ($student->role !== 'siswa') {
            return back()
                ->withInput()
                ->withErrors([
                    'student_id' => 'User yang dipilih bukan siswa.',
                ]);
        }

        if ($teacher->role !== 'guru') {
            return back()
                ->withInput()
                ->withErrors([
                    'teacher_id' => 'User yang dipilih bukan guru.',
                ]);
        }

        if ($mentor->role !== 'mentor') {
            return back()
                ->withInput()
                ->withErrors([
                    'mentor_id' => 'User yang dipilih bukan mentor.',
                ]);
        }

        $pklPlacement->update($validated);

        return redirect()
            ->route('pkl-placements.index')
            ->with('success', 'Pemetaan PKL berhasil diperbarui.');
    }

    /**
     * Menghapus pemetaan PKL.
     */
    public function destroy(PklPlacement $pklPlacement)
    {
        $pklPlacement->delete();

        return redirect()
            ->route('pkl-placements.index')
            ->with('success', 'Pemetaan PKL berhasil dihapus.');
    }
}