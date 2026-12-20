<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Displays searchable/filterable health announcements and full article detail pages.
 */
class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));

        $query = Announcement::query();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $like = "%{$search}%";
                $q->where('title', 'like', $like)
                    ->orWhere('excerpt', 'like', $like)
                    ->orWhere('content', 'like', $like);
            });
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        $articles = $query->orderByDesc('published_date')->orderBy('id')->get();
        $categories = Announcement::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('announcements.index', compact('articles', 'categories', 'search', 'category'));
    }

    public function show(Announcement $announcement): View
    {
        $announcement->load('author');

        $paragraphs = array_filter(
            array_map('trim', preg_split('/\R{2,}/', $announcement->content) ?: [])
        );
        $tips = array_filter(
            array_map('trim', explode('|', $announcement->tips ?? ''))
        );

        $related = Announcement::where('id', '!=', $announcement->id)
            ->orderByDesc('published_date')
            ->limit(3)
            ->get();

        $ctaMap = [
            'doctor' => [
                'route' => 'consult.doctor',
                'label' => 'Book Doctor Consultation',
                'btn' => 'btn-uitm',
                'desc' => 'Experiencing mild physical symptoms related to this topic?',
            ],
            'stress' => [
                'route' => 'consult.stress',
                'label' => 'Talk to Stress Consultant',
                'btn' => 'btn-teal',
                'desc' => 'Need someone confidential to talk through study or sleep stress?',
            ],
            'quit_smoking' => [
                'route' => 'consult.quit',
                'label' => 'Start Quit Smoking & Vape Plan',
                'btn' => 'btn-quit',
                'desc' => 'Ready to cut down on vape pods or cigarettes at your own pace?',
            ],
        ];
        $cta = $ctaMap[$announcement->related_service] ?? null;

        return view('announcements.show', compact('announcement', 'paragraphs', 'tips', 'related', 'cta'));
    }
}
