<?php

namespace App\Http\Controllers;

use App\Models\PklPlacement;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function hubin()
    {
        $placements = PklPlacement::with([
            'student',
            'company',
            'teacher',
            'mentor',
        ])->latest()->get();

        return view('dashboard.hubin', compact('placements'));
    }

    public function guru()
    {
        $placements = PklPlacement::with([
            'student',
            'company',
            'mentor',
        ])
        ->where('teacher_id', Auth::id())
        ->latest()
        ->get();

        return view('dashboard.guru', compact('placements'));
    }

    public function mentor()
    {
        $placements = PklPlacement::with([
            'student',
            'company',
            'teacher',
        ])
        ->where('mentor_id', Auth::id())
        ->latest()
        ->get();

        return view('dashboard.mentor', compact('placements'));
    }

    public function siswa()
    {
        $placements = PklPlacement::with([
            'company',
            'teacher',
            'mentor',
        ])
        ->where('student_id', Auth::id())
        ->latest()
        ->get();

        return view('dashboard.siswa', compact('placements'));
    }
}