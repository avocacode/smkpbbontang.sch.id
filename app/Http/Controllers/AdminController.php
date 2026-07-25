<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function dashboard()
    {
        $totalNews = \App\Models\News::count();
        $totalAnnouncements = \App\Models\News::where('category', 'pengumuman')->where('status', 'published')->count();
        $totalGallery = \App\Models\MediaGallery::count();
        // Placeholder for stats logic, can be replaced with real analytics if available
        $visits = 0; 

        $recentContent = \App\Models\News::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalNews', 'totalAnnouncements', 'totalGallery', 'visits', 'recentContent'));
    }
}
