<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostDashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';

        $posts = $request
            ->user()
            ->posts()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query
                        ->where('title', 'like', "%{$search}%")
                        ->orWhereHas('category', function (Builder $categoryQuery) use ($search): void {
                            $categoryQuery->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('dashboard.index', ['posts' => $posts]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('dashboard.create', [
            'categories' => $categories,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePost($request);

        Post::create([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'body' => $validated['body'],
            'category_id' => $validated['category_id'],
            'author_id' => $request->user()->id,
        ]);

        return redirect()->route('dashboard')->with(['success' => 'Your post has been saved!.']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post): View
    {
        return view('dashboard.show', ['post' => $post]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Post $post): View
    {
        if ($post->author_id !== $request->user()->id) {
            abort(403);
        }

        $categories = Category::orderBy('name')->get();

        return view('dashboard.edit', [
            'post' => $post,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post): RedirectResponse
    {
        if ($post->author_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $this->validatePost($request);

        $post->update([
            'title' => $validated['title'],
            'slug' => Str::slug($validated['title']),
            'body' => $validated['body'],
            'category_id' => $validated['category_id'],
        ]);

        return redirect()->route('dashboard')->with(['success' => 'Your post has been updated!.']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Post $post): RedirectResponse
    {
        if ($post->author_id !== $request->user()->id) {
            abort(403);
        }

        $post->delete();

        return redirect()->route('dashboard')->with(['success' => 'Your post has been deleted!.']);
    }

    /**
     * Validate post create and update requests.
     *
     * @return array<string, mixed>
     */
    private function validatePost(Request $request): array
    {
        return Validator::make($request->all(), [
            'title' => 'required|string|max:255|min:5',
            'category_id' => 'required|exists:categories,id',
            'body' => 'required|string|min:10',
        ], [
            'title.required' => 'Field :attribute harus diisi.',
            'category_id' => 'Pilih salah satu :attribute',
            'body.required' => 'Field :attribute harus diisi.',
        ], [
            'title' => 'Judul',
            'category_id' => 'Kategori',
            'body' => 'Isi Konten',
        ])->validate();
    }
}
