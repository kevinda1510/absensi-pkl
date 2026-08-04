<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttendanceController extends Controller
{
    /**
     * Menampilkan tabel riwayat absensi milik siswa.
     */
    public function index()
    {
        // Ambil data absensi terbaru
        $attendances = Attendance::latest()->get();

        return view('attendances.index', compact('attendances'));
    }

    /**
     * Menampilkan halaman form input absensi.
     */
    public function create()
    {
        return view('attendances.create');
    }

    /**
     * Memproses dan menyimpan data absensi ke database.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'status' => 'required',
        ]);

        $photoPath = 'default.jpg';

        // Olah foto real-time dari kamera (format Base64)
        if ($request->filled('photo_base64')) {
            $image = $request->photo_base64;
            $image = str_replace('data:image/jpeg;base64,', '', $image);
            $image = str_replace('data:image/png;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            
            // Buat nama file unik
            $imageName = 'attendances/' . Str::random(20) . '.jpg';

            // Simpan file gambar ke folder storage/app/public/attendances
            Storage::disk('public')->put($imageName, base64_decode($image));
            $photoPath = $imageName;
        }

        // Simpan data ke tabel attendances
        Attendance::create([
            'user_id'      => auth()->id() ?? 1, // Memakai ID user login / dummy ID 1
            'date'         => now()->toDateString(),
            'time_in'      => now()->toTimeString(),
            'latitude_in'  => $request->latitude_in ?? '-6.200000',
            'longitude_in' => $request->longitude_in ?? '106.816666',
            'photo_in'     => $photoPath,
            'status'       => strtolower($request->status),
            'note'         => $request->note,
        ]);

        return redirect()->route('attendances.index')->with('success', 'Absensi berhasil disimpan!');
    }
}