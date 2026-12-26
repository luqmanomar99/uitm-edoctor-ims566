<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\ContentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CmsController extends Controller
{
    private function canManage(Announcement $item): bool
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            return true;
        }
        return $item->author_id === $user->id;
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $type = $request->query('type', 'all');

        $query = Announcement::with(['category', 'author']);

        // Ownership rule: staff see their own posts, admin sees all posts
        if (!$user->isAdmin()) {
            $query->where('author_id', $user->id);
        }

        if ($type === 'infographic' || $type === 'memo') {
            $query->where('content_type', $type);
        }

        $items = $query->orderByDesc('is_urgent')
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('cms.index', compact('items', 'type'));
    }

    public function create()
    {
        $categories = ContentCategory::orderBy('name')->get();
        $announcement = null;
        return view('cms.form', compact('announcement', 'categories'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'title' => 'required|string|max:180',
            'category_id' => 'required|exists:content_categories,id',
            'content_type' => 'required|in:infographic,memo',
            'excerpt' => 'required|string|max:280',
            'infographic_stat' => 'nullable|string|max:100',
            'read_time' => 'nullable|string|max:25',
            'related_service' => 'required|in:none,doctor,stress,quit_smoking',
            'content' => 'required|string',
            'tips' => 'nullable|string',
            'published_date' => 'required|date',
            'effective_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:effective_date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Only admin can publish clinic memos or mark posts as urgent
        $contentType = $user->isAdmin() ? $data['content_type'] : 'infographic';
        $isUrgent = $user->isAdmin() ? $request->boolean('is_urgent') : false;

        $imagePath = null;
        if ($request->hasFile('image')) {
            $folder = public_path('images/uploads');
            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $filename);
            $imagePath = 'images/uploads/' . $filename;
        }

        Announcement::create([
            'title' => trim($data['title']),
            'category_id' => $data['category_id'],
            'content_type' => $contentType,
            'excerpt' => trim($data['excerpt']),
            'infographic_stat' => trim((string) ($data['infographic_stat'] ?? '')),
            'read_time' => trim((string) ($data['read_time'] ?: '2 min read')),
            'related_service' => $data['related_service'],
            'content' => trim($data['content']),
            'tips' => trim((string) ($data['tips'] ?? '')),
            'image_path' => $imagePath,
            'show_in_slider' => $request->boolean('show_in_slider'),
            'is_urgent' => $isUrgent,
            'published_date' => $data['published_date'],
            'effective_date' => $data['effective_date'] ?? null,
            'expiry_date' => $data['expiry_date'] ?? null,
            'author_id' => $user->id,
        ]);

        return redirect()->route('cms.index')->with('success', 'Post published successfully.');
    }

    public function edit(Announcement $announcement)
    {
        if (!$this->canManage($announcement)) {
            abort(403, 'You can only edit your own articles.');
        }

        $categories = ContentCategory::orderBy('name')->get();
        return view('cms.form', compact('announcement', 'categories'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        if (!$this->canManage($announcement)) {
            abort(403);
        }

        $user = Auth::user();

        $data = $request->validate([
            'title' => 'required|string|max:180',
            'category_id' => 'required|exists:content_categories,id',
            'content_type' => 'required|in:infographic,memo',
            'excerpt' => 'required|string|max:280',
            'infographic_stat' => 'nullable|string|max:100',
            'read_time' => 'nullable|string|max:25',
            'related_service' => 'required|in:none,doctor,stress,quit_smoking',
            'content' => 'required|string',
            'tips' => 'nullable|string',
            'published_date' => 'required|date',
            'effective_date' => 'nullable|date',
            'expiry_date' => 'nullable|date|after_or_equal:effective_date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $announcement->image_path;
        if ($request->hasFile('image')) {
            $folder = public_path('images/uploads');
            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $file->move($folder, $filename);
            $imagePath = 'images/uploads/' . $filename;
        }

        $announcement->update([
            'title' => trim($data['title']),
            'category_id' => $data['category_id'],
            'content_type' => $user->isAdmin() ? $data['content_type'] : $announcement->content_type,
            'excerpt' => trim($data['excerpt']),
            'infographic_stat' => trim((string) ($data['infographic_stat'] ?? '')),
            'read_time' => trim((string) ($data['read_time'] ?: '2 min read')),
            'related_service' => $data['related_service'],
            'content' => trim($data['content']),
            'tips' => trim((string) ($data['tips'] ?? '')),
            'image_path' => $imagePath,
            'show_in_slider' => $request->boolean('show_in_slider'),
            'is_urgent' => $user->isAdmin() ? $request->boolean('is_urgent') : $announcement->is_urgent,
            'published_date' => $data['published_date'],
            'effective_date' => $data['effective_date'] ?? null,
            'expiry_date' => $data['expiry_date'] ?? null,
        ]);

        return redirect()->route('cms.index')->with('success', 'Post updated successfully.');
    }

    public function toggleUrgent(Announcement $announcement)
    {
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Only admin can change urgent notices.');
        }

        $announcement->is_urgent = !$announcement->is_urgent;
        $announcement->save();

        return back()->with('success', 'Urgent notice flag updated.');
    }

    public function destroy(Announcement $announcement)
    {
        if (!$this->canManage($announcement)) {
            abort(403);
        }

        $announcement->delete();
        return redirect()->route('cms.index')->with('success', 'Post deleted.');
    }

    // ---- CATEGORIES CRUD (Admin only) ----
    public function categoriesIndex()
    {
        $categories = ContentCategory::withCount('announcements')->orderBy('name')->get();
        return view('cms.categories', compact('categories'));
    }

    public function categoriesStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:80|unique:content_categories,name',
            'description' => 'nullable|string|max:255',
        ]);

        ContentCategory::create([
            'name' => trim($data['name']),
            'slug' => Str::slug($data['name']),
            'description' => trim((string) ($data['description'] ?? '')),
        ]);

        return back()->with('success', 'Category added.');
    }

    public function categoriesUpdate(Request $request, ContentCategory $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:80|unique:content_categories,name,' . $category->id,
            'description' => 'nullable|string|max:255',
        ]);

        $category->update([
            'name' => trim($data['name']),
            'slug' => Str::slug($data['name']),
            'description' => trim((string) ($data['description'] ?? '')),
        ]);

        return back()->with('success', 'Category updated.');
    }

    public function categoriesDestroy(ContentCategory $category)
    {
        $category->delete();
        return back()->with('success', 'Category deleted.');
    }
}
