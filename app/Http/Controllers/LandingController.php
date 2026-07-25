<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Carousel;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index()
    {
        $setting = \App\Models\LandingSetting::first();
        $featuredPrograms = \App\Models\FeaturedProgram::all();
        $carousels = Carousel::where('is_active', true)->orderBy('order')->get();
        $latestNews = News::where('status', 'published')
            ->where('category', '!=', 'pengumuman')
            ->latest('published_at')
            ->take(2)
            ->get();

        $latestAnnouncements = News::where('status', 'published')
            ->where('category', 'pengumuman')
            ->latest('published_at')
            ->take(3)
            ->get();

        $portals = \App\Models\Portal::where('is_active', true)->orderBy('sort_order')->get();

        return view('landing.index', compact('latestNews', 'latestAnnouncements', 'setting', 'featuredPrograms', 'carousels', 'portals'));
    }

    /**
     * Display the profile page.
     */
    public function profile()
    {
        $profile = \App\Models\SchoolProfile::first();
        $leaders = \App\Models\SchoolLeader::all();
        return view('landing.profile', compact('profile', 'leaders'));
    }

    /**
     * Display the announcements page.
     */
    public function announcements()
    {
        $announcements = News::where('status', 'published')
            ->where('category', 'pengumuman')
            ->latest('published_at')
            ->paginate(12);

        return view('landing.announcements', compact('announcements'));
    }

    /**
     * Display the news page.
     */
    public function news(Request $request)
    {
        $query = News::where('status', 'published');

        if ($request->has('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $news = $query->latest('published_at')->paginate(9);

        $announcements = News::where('status', 'published')
            ->where('category', 'pengumuman')
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('landing.news', compact('news', 'announcements'));
    }

    /**
     * Display a specific news or announcement.
     */
    public function show($slug)
    {
        $news = News::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        $relatedNews = News::where('id', '!=', $news->id)
            ->where('status', 'published')
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('landing.show-news', compact('news', 'relatedNews'));
    }

    /**
     * Display the gallery page.
     */
    public function gallery(Request $request)
    {
        $query = \App\Models\MediaGallery::latest('event_date');

        if ($request->has('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }

        if ($request->has('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $galleries = $query->paginate(12);

        return view('landing.gallery', compact('galleries'));
    }

    /**
     * Display the contact page.
     */
    public function contact()
    {
        $contact = \App\Models\SchoolContact::first();
        return view('landing.contact', compact('contact'));
    }
}
