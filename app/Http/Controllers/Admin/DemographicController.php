<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Demographic;
use Illuminate\Http\Request;

class DemographicController extends Controller
{
    public function index()
    {
        $demographics = Demographic::latest()->paginate(10);
        return view('admin.demographics.index', compact('demographics'));
    }

    public function create()
    {
        return view('admin.demographics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'year' => 'required|integer',
            'male_population' => 'required|integer',
            'female_population' => 'required|integer',
            'total_population' => 'required|integer',
            'total_families' => 'required|integer',
            'poor_population' => 'nullable|integer',
        ]);

        Demographic::create($validated);

        return redirect()->route('admin.demographics.index')
            ->with('success', 'Data demografi berhasil ditambahkan.');
    }

    public function edit(Demographic $demographic)
    {
        return view('admin.demographics.edit', compact('demographic'));
    }

    public function update(Request $request, Demographic $demographic)
    {
        $validated = $request->validate([
            'year' => 'required|integer',
            'male_population' => 'required|integer',
            'female_population' => 'required|integer',
            'total_population' => 'required|integer',
            'total_families' => 'required|integer',
            'poor_population' => 'nullable|integer',
        ]);

        $demographic->update($validated);

        return redirect()->route('admin.demographics.index')
            ->with('success', 'Data demografi berhasil diperbarui.');
    }

    public function destroy(Demographic $demographic)
    {
        $demographic->delete();

        return redirect()->route('admin.demographics.index')
            ->with('success', 'Data demografi berhasil dihapus.');
    }
}
