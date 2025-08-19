<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageProfile;
use Illuminate\Http\Request;

class VillageProfileController extends Controller
{
    public function index()
    {
        $profile = VillageProfile::first();
        return view('admin.village-profile.index', compact('profile'));
    }

    public function create()
    {
        return view('admin.village-profile.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kelurahan' => 'required|string|max:255',
            'dasar_hukum_pembentukan' => 'nullable|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'provinsi' => 'required|string|max:255',
            'luas_wilayah' => 'required|numeric|min:0',
            'batas_utara' => 'required|string|max:255',
            'batas_selatan' => 'required|string|max:255',
            'batas_timur' => 'required|string|max:255',
            'batas_barat' => 'required|string|max:255',
            'jarak_kecamatan' => 'required|integer|min:0',
            'jarak_kabupaten' => 'required|integer|min:0',
            'jarak_provinsi' => 'required|integer|min:0',
            'jarak_negara' => 'nullable|integer|min:0',
            'ketinggian_tanah' => 'nullable|numeric',
            'curah_hujan' => 'nullable|numeric|min:0',
            'topografi' => 'nullable|string|max:255',
            'suhu_rata_rata' => 'nullable|numeric'
        ]);

        VillageProfile::create($validated);

        return redirect()->route('admin.village-profile.index')
            ->with('success', 'Profil kelurahan berhasil ditambahkan.');
    }

    public function edit(VillageProfile $villageProfile)
    {
        return view('admin.village-profile.edit', compact('villageProfile'));
    }

    public function update(Request $request, VillageProfile $villageProfile)
    {
        $validated = $request->validate([
            'kelurahan' => 'required|string|max:255',
            'dasar_hukum_pembentukan' => 'nullable|string|max:255',
            'kecamatan' => 'required|string|max:255',
            'kabupaten' => 'required|string|max:255',
            'provinsi' => 'required|string|max:255',
            'luas_wilayah' => 'required|numeric|min:0',
            'batas_utara' => 'required|string|max:255',
            'batas_selatan' => 'required|string|max:255',
            'batas_timur' => 'required|string|max:255',
            'batas_barat' => 'required|string|max:255',
            'jarak_kecamatan' => 'required|integer|min:0',
            'jarak_kabupaten' => 'required|integer|min:0',
            'jarak_provinsi' => 'required|integer|min:0',
            'jarak_negara' => 'nullable|integer|min:0',
            'ketinggian_tanah' => 'nullable|numeric',
            'curah_hujan' => 'nullable|numeric|min:0',
            'topografi' => 'nullable|string|max:255',
            'suhu_rata_rata' => 'nullable|numeric'
        ]);

        $villageProfile->update($validated);

        return redirect()->route('admin.village-profile.index')
            ->with('success', 'Profil kelurahan berhasil diperbarui.');
    }
}
