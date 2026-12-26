<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\ContentCategory;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->query('type', 'all');
        $search = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category', '');

        $query = Announcement::with(['category', 'author']);

        if ($type === 'infographic' || $type === 'memo') {
            $query->where('content_type', $type);
        }

        if ($categoryId !== '') {
            $query->where('category_id', $categoryId);
        }

        if ($search !== '') {
            $query->where(function ($sub) use ($search) {
                $sub->where('title', 'like', '%' . $search . '%')
                    ->orWhere('excerpt', 'like', '%' . $search . '%')
                    ->orWhere('content', 'like', '%' . $search . '%');
            });
        }

        $articles = $query->orderByDesc('is_urgent')
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->paginate(6)
            ->withQueryString();

        $categories = ContentCategory::orderBy('name')->get();

        return view('announcements.index', compact('articles', 'categories', 'type', 'search', 'categoryId'));
    }

    public function show(Announcement $announcement)
    {
        $announcement->load(['category', 'author']);
        $related = Announcement::with('category')
            ->where('id', '!=', $announcement->id)
            ->orderByDesc('published_date')
            ->take(3)
            ->get();

        return view('announcements.show', compact('announcement', 'related'));
    }
}
