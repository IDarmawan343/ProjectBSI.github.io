<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::orderBy('sort_order')
            ->orderByDesc('published_at')
            ->latest('id')
            ->paginate(10);

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;

        while (
            News::where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'nullable|string|max:100',
            'excerpt'      => 'nullable|string',
            'content'      => 'nullable|string',
            'published_at' => 'nullable|date',
            'is_active'    => 'nullable|boolean',
            'sort_order'   => 'nullable|integer|min:0',
            'image_file'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int)($data['sort_order'] ?? 0);

        if ($request->hasFile('image_file')) {
            $data['image'] = $request->file('image_file')->store('news', 'public');
        }

        News::create($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil dibuat.');
    }

    public function edit(News $news)
    {
        return view('admin.news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'category'     => 'nullable|string|max:100',
            'excerpt'      => 'nullable|string',
            'content'      => 'nullable|string',
            'published_at' => 'nullable|date',
            'is_active'    => 'nullable|boolean',
            'sort_order'   => 'nullable|integer|min:0',
            'image_file'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'remove_image' => 'nullable|boolean',
        ]);

        $data['slug'] = $this->uniqueSlug($data['title'], $news->id);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int)($data['sort_order'] ?? 0);

        if ($request->boolean('remove_image') && $news->image) {
            Storage::disk('public')->delete($news->image);
            $data['image'] = null;
        }

        if ($request->hasFile('image_file')) {
            if ($news->image) Storage::disk('public')->delete($news->image);
            $data['image'] = $request->file('image_file')->store('news', 'public');
        }

        $news->update($data);

        return redirect()->route('admin.news.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        if ($news->image) Storage::disk('public')->delete($news->image);
        $news->delete();

        return back()->with('success', 'Berita berhasil dihapus.');
    }
}
