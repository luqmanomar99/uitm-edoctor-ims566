<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\View\View;

/**
 * Handles Homepage (with 7-slide announcement carousel) and Services overview.
 */
class HomeController extends Controller
{
    public function index(): View
    {
        $sliderAnnouncements = Announcement::where('show_in_slider', true)
            ->orderByDesc('published_date')
            ->orderBy('id')
            ->limit(7)
            ->get();

        $latestArticles = Announcement::orderByDesc('published_date')
            ->orderBy('id')
            ->limit(6)
            ->get();

        return view('home', compact('sliderAnnouncements', 'latestArticles'));
    }

    public function services(): View
    {
        return view('services');
    }
}
