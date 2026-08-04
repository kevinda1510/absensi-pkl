<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JournalController extends Controller
{
    // Menampilkan Daftar Riwayat Jurnal
    public function index()
    {
        $journals = Journal::latest()->get();
        return view('journals.index', compact('journals'));
    }

    // Menampilkan Form Input Jurnal
    public function create()
    {
        return view('journals.create');
    }

    // Menyimpan Jurnal ke Database
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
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
            'title' => $request->title,
            'description' => $request->description,
            'photo' => $photoPath,
            'status' => 'pending', // Default menunggu ACC dari Mentor
        ]);

        return redirect()->route('journals.index')->with('success', 'Jurnal harian berhasil disimpan!');
    }
}
