<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Demographic;
use App\Models\VillageProfile;
use App\Models\Facility;
use App\Models\Achievement;
use App\Models\VillageFinance;

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil data statistik untuk dashboard
        $villageProfile = VillageProfile::first();
        $demographic = Demographic::first();

        // Hitung total fasilitas berdasarkan kategori
        $totalHealthFacilities = Facility::where('kategori', 'kesehatan')->sum('jumlah');
        $totalEducationFacilities = Facility::where('kategori', 'pendidikan')->sum('jumlah');
        $totalReligiousFacilities = Facility::where('kategori', 'peribadatan')->sum('jumlah');
        $totalSportsFacilities = Facility::where('kategori', 'olahraga')->sum('jumlah');

        // Ambil prestasi terbaru
        $recentAchievements = Achievement::orderBy('tahun', 'desc')->limit(5)->get();

        // Ambil data keuangan terbaru
        $latestFinance = VillageFinance::orderBy('tahun', 'desc')->first();

        return view('admin.dashboard', compact(
            'villageProfile',
            'demographic',
            'totalHealthFacilities',
            'totalEducationFacilities',
            'totalReligiousFacilities',
            'totalSportsFacilities',
            'recentAchievements',
            'latestFinance'
        ));
    }
}
