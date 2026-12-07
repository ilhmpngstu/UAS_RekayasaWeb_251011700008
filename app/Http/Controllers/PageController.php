<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use App\Models\Outlet;
use App\Models\Service;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Menu 1: Beranda GIOI Group.
     */
    public function home(): View
    {
        $profile = $this->activeProfile();
        $featuredOutlets = Outlet::take(3)->get();
        $featuredServices = Service::where('is_featured', true)->take(4)->get();
        $latestArticles = Article::where('is_published', true)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.home', compact('profile', 'featuredOutlets', 'featuredServices', 'latestArticles'));
    }

    /**
     * Menu 2: Tentang Kami.
     */
    public function about(): View
    {
        $profile = $this->activeProfile();

        return view('pages.about', compact('profile'));
    }

    /**
     * Menu: Produk & Layanan.
     */
    public function services(): View
    {
        $services = Service::latest('is_featured')->latest()->get();

        return view('pages.services', compact('services'));
    }

    /**
     * Menu: Artikel & Berita.
     */
    public function articles(): View
    {
        $articles = Article::where('is_published', true)
            ->latest('published_at')
            ->latest()
            ->paginate(9);

        return view('pages.articles.index', compact('articles'));
    }

    /**
     * Detail Artikel & Berita.
     */
    public function articleShow(string $slug): View
    {
        $article = Article::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        $relatedArticles = Article::where('is_published', true)
            ->where('id', '!=', $article->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.articles.show', compact('article', 'relatedArticles'));
    }

    /**
     * Menu: Galeri Foto.
     */
    public function gallery(): View
    {
        $galleries = Gallery::latest()->get();

        return view('pages.gallery', compact('galleries'));
    }

    /**
     * Menu 4: Kontak & Reservasi.
     */
    public function contact(): View
    {
        $profile = $this->activeProfile();
        $allOutlets = Outlet::select('name', 'rsvp', 'address', 'city')->get();

        return view('pages.contact', compact('profile', 'allOutlets'));
    }

    /**
     * Retrieve the active company profile record.
     */
    private function activeProfile(): ?CompanyProfile
    {
        return CompanyProfile::where('is_active', true)->first()
            ?? CompanyProfile::latest()->first();
    }
}
