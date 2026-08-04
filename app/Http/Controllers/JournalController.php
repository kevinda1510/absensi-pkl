<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    // 1. Fungsi Tampilkan Daftar Riwayat Jurnal (Yang bikin error tadi)
    public function index()
    {
        $journals = Journal::latest()->get();
        return view('journals.index', compact('journals'));
    }

    // 2. Fungsi Tampilkan Form Input Jurnal
    public function create()
    {
        return view('journals.create');
    }

    // 3. Fungsi Simpan Data Jurnal ke Database
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'time_start' => 'required',
            'time_end' => 'required',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('journals', 'public');
        }

        Journal::create([
            'date' => $request->date,
            'time_start' => $request->time_start,
            'time_end' => $request->time_end,
            'title' => $request->title,
            'description' => $request->description,
            'photo' => $photoPath,
            'status' => 'pending',
        ]);

        return redirect()->route('journals.index')->with('success', 'Jurnal harian berhasil disimpan!');
    }
}