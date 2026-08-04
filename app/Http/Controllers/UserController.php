<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Menampilkan semua user.
     */
    public function index()
    {
        $users = User::with('company')
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $users,
        ]);
    }

    /**
     * Menampilkan form tambah user.
     */
    public function create()
    {
        $companies = Company::all();

        return response()->json([
            'success' => true,
            'companies' => $companies,
        ]);
    }

    /**
     * Menyimpan user baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
            ],

            'role' => [
                'required',
                'in:siswa,guru,admin',
            ],

            'nisn' => [
                'nullable',
                'string',
                'max:50',
                'unique:users,nisn',
            ],

            'company_id' => [
                'nullable',
                'exists:companies,id',
            ],
        ]);

        $validated['password'] = Hash::make(
            $validated['password']
        );

        $user = User::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dibuat.',
            'data' => $user->load('company'),
        ], 201);
    }

    /**
     * Menampilkan detail user.
     */
    public function show(User $user)
    {
        $user->load('company');

        return response()->json([
            'success' => true,
            'data' => $user,
        ]);
    }

    /**
     * Menampilkan form edit user.
     */
    public function edit(User $user)
    {
        $companies = Company::all();

        return response()->json([
            'success' => true,
            'data' => $user->load('company'),
            'companies' => $companies,
        ]);
    }

    /**
     * Mengubah data user.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],

            'password' => [
                'nullable',
                'string',
                'min:8',
            ],

            'role' => [
                'required',
                'in:siswa,guru,admin',
            ],

            'nisn' => [
                'nullable',
                'string',
                'max:50',
                'unique:users,nisn,' . $user->id,
            ],

            'company_id' => [
                'nullable',
                'exists:companies,id',
            ],
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make(
                $validated['password']
            );
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil diperbarui.',
            'data' => $user->fresh()->load('company'),
        ]);
    }

    /**
     * Menghapus user.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus.',
        ]);
    }
}