<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CmsContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CmsContentController extends Controller
{
    public function index(Request $request): View
    {
        $query = CmsContent::query();

        if ($request->filled('section') && $request->input('section') !== 'all') {
            $query->where('section', $request->input('section'));
        }

        $contents = $query->orderBy('section')->latest()->paginate(15);
        $activeSection = $request->input('section', 'all');

        $counts = [
            'all' => CmsContent::count(),
            'hero' => CmsContent::where('section', 'hero')->count(),
            'about' => CmsContent::where('section', 'about')->count(),
            'vision_mission' => CmsContent::where('section', 'vision_mission')->count(),
            'simulator' => CmsContent::where('section', 'simulator')->count(),
            'branches' => CmsContent::where('section', 'branches')->count(),
            'news' => CmsContent::where('section', 'news')->count(),
        ];

        return view('admin.cms.index', compact('contents', 'activeSection', 'counts'));
    }

    public function create(): View
    {
        return view('admin.cms.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'section' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:cms_contents,slug',
            'excerpt' => 'nullable|string',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['slug'] = !empty($validated['slug']) 
            ? Str::slug($validated['slug']) 
            : Str::slug($validated['title']) . '-' . Str::random(5);

        $validated['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('cms', 'public');
            $validated['image_path'] = $path;
        }

        CmsContent::create($validated);

        return redirect()->route('admin.cms.index')
            ->with('success', 'Konteúdu foun konsege kria ho susesu!');
    }

    public function edit(int $id): View
    {
        $content = CmsContent::findOrFail($id);
        return view('admin.cms.edit', compact('content'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $content = CmsContent::findOrFail($id);

        $validated = $request->validate([
            'section' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:cms_contents,slug,' . $content->id,
            'excerpt' => 'nullable|string',
            'body' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['slug']);
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            if ($content->image_path && Storage::disk('public')->exists($content->image_path)) {
                Storage::disk('public')->delete($content->image_path);
            }
            $validated['image_path'] = $request->file('image')->store('cms', 'public');
        }

        $content->update($validated);

        return redirect()->route('admin.cms.index')
            ->with('success', 'Konteúdu konsege atualiza ho susesu!');
    }

    public function destroy(int $id): RedirectResponse
    {
        $content = CmsContent::findOrFail($id);

        if ($content->image_path && Storage::disk('public')->exists($content->image_path)) {
            Storage::disk('public')->delete($content->image_path);
        }

        $content->delete();

        return redirect()->route('admin.cms.index')
            ->with('success', 'Konteúdu konsege hamoos ho susesu!');
    }

    public function togglePublish(int $id): RedirectResponse
    {
        $content = CmsContent::findOrFail($id);
        $content->update(['is_published' => !$content->is_published]);

        $status = $content->is_published ? 'publika' : 'desativa';
        return redirect()->back()->with('success', "Status konteúdu konsege muda ba: {$status}!");
    }
}
