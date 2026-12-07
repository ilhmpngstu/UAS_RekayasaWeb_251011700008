<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Outlet;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with summary counts and system links.
     */
    public function index(): View
    {
        $stats = [
            'outlets' => Outlet::count(),
            'services' => Service::count(),
            'articles' => Article::count(),
            'galleries' => Gallery::count(),
            'profiles' => CompanyProfile::count(),
        ];

        $activeProfile = CompanyProfile::where('is_active', true)->first()
            ?? CompanyProfile::latest()->first();

        $recentArticles = Article::latest('published_at')->latest()->take(5)->get();
        $recentOutlets = Outlet::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'activeProfile', 'recentArticles', 'recentOutlets'));
    }
}
