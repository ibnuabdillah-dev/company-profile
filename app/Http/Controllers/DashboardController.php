<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung jumlah layanan
        $totalServices = DB::table('services')->count();

        // Menghitung jumlah artikel
        $totalArticles = Schema::hasTable('articles')
            ? DB::table('articles')->count()
            : 0;

        // Menghitung jumlah galeri
        $totalGalleries = Schema::hasTable('galleries')
            ? DB::table('galleries')->count()
            : 0;

        // Menghitung jumlah profil perusahaan
        $totalProfiles = Schema::hasTable('company_profiles')
            ? DB::table('company_profiles')->count()
            : 0;

        // Mengambil 10 aktivitas terbaru
        $activities = Activity::latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalServices',
            'totalArticles',
            'totalGalleries',
            'totalProfiles',
            'activities'
        ));
    }
}