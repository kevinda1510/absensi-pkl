<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    /**
     * Menampilkan semua company.
     */
    public function index()
    {
        $companies = Company::latest()->get();

        return response()->json([
            'success' => true,
            'data' => $companies,
        ]);
    }

    /**
     * Menampilkan form membuat company.
     */
    public function create()
    {
        return response()->json([
            'message' => 'Form create company',
        ]);
    }

    /**
     * Menyimpan company baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'radius_meters' => ['required', 'integer', 'min:1'],
        ]);

        $company = Company::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Company berhasil dibuat.',
            'data' => $company,
        ], 201);
    }

    /**
     * Menampilkan satu company.
     */
    public function show(Company $company)
    {
        return response()->json([
            'success' => true,
            'data' => $company,
        ]);
    }

    /**
     * Menampilkan form edit company.
     */
    public function edit(Company $company)
    {
        return response()->json([
            'message' => 'Form edit company',
            'data' => $company,
        ]);
    }

    /**
     * Mengubah company.
     */
    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'radius_meters' => ['required', 'integer', 'min:1'],
        ]);

        $company->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Company berhasil diperbarui.',
            'data' => $company,
        ]);
    }

    /**
     * Menghapus company.
     */
    public function destroy(Company $company)
    {
        $company->delete();

        return response()->json([
            'success' => true,
            'message' => 'Company berhasil dihapus.',
        ]);
    }
}