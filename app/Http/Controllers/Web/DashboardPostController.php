<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardPostController extends Controller
{
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $statusFilter = $request->string('status')->toString();

        $posts = $user->posts()
            ->with('category')
            ->withCount('comments')
            ->when(
                in_array($statusFilter, [Post::STATUS_DRAFT, Post::STATUS_PUBLISHED], true),
                fn ($query) => $query->where('status', $statusFilter),
            )
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'all' => $user->posts()->count(),
            'published' => $user->posts()->where('status', Post::STATUS_PUBLISHED)->count(),
            'draft' => $user->posts()->where('status', Post::STATUS_DRAFT)->count(),
        ];

        return view('dashboard.index', [
            'posts' => $posts,
            'statusFilter' => $statusFilter,
            'counts' => $counts,
        ]);
    }

    public function create(): View
    {
        return view('posts.create', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $data = $request->validated();

        $post = new Post([
            'user_id' => $user->id,
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => Post::generateUniqueSlug($data['title']),
            'body' => $data['body'],
        ]);

        $post->applyStatus($data['status'] ?? Post::STATUS_PUBLISHED);

        if ($request->hasFile('featured_image')) {
            $post->replaceFeaturedImage($request->file('featured_image'));
        }

        $post->save();

        $message = $post->isPublished()
            ? 'Article published to Campus Folio.'
            : 'Draft saved to your writing desk.';

        return redirect()->route('posts.show', $post)->with('status', $message);
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('posts.edit', [
            'post' => $post,
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);

        $data = $request->validated();

        if ($data['title'] !== $post->title) {
            $post->slug = Post::generateUniqueSlug($data['title'], $post->id);
        }

        $post->title = $data['title'];
        $post->category_id = $data['category_id'];
        $post->body = $data['body'];
        $post->applyStatus($data['status'] ?? $post->status);

        if ($request->boolean('remove_image')) {
            $post->deleteFeaturedImage();
        }

        if ($request->hasFile('featured_image')) {
            $post->replaceFeaturedImage($request->file('featured_image'));
        }

        $post->save();

        return redirect()->route('posts.show', $post)->with('status', 'Article updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $post->deleteFeaturedImage();
        $post->delete();

        return redirect()->route('dashboard')->with('status', 'Article deleted.');
    }
}
