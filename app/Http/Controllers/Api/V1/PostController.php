<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $perPage = min(max((int) $request->integer('per_page', 10), 1), 50);

        $posts = Post::query()
            ->published()
            ->filter($request->string('category')->toString(), $request->string('search')->toString())
            ->with(['user', 'category'])
            ->withCount('comments')
            ->latest('published_at')
            ->paginate($perPage)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    public function show(Post $post): PostResource|JsonResponse
    {
        /** @var ?User $user */
        $user = auth('api')->user();

        if (! Gate::forUser($user)->allows('view', $post)) {
            return response()->json(['message' => 'Post not found.'], 404);
        }

        $post->load([
            'user',
            'category',
            'comments' => fn ($query) => $query->with('user')->latest(),
        ])->loadCount('comments');

        return new PostResource($post);
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();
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
        $post->load(['user', 'category'])->loadCount('comments');

        return (new PostResource($post))->response()->setStatusCode(201);
    }

    public function update(UpdatePostRequest $request, Post $post): PostResource|JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();

        if (! Gate::forUser($user)->allows('update', $post)) {
            return response()->json(['message' => 'You can only edit your own posts.'], 403);
        }

        $data = $request->validated();

        if (isset($data['title']) && $data['title'] !== $post->title) {
            $post->slug = Post::generateUniqueSlug($data['title'], $post->id);
            $post->title = $data['title'];
        }

        if (isset($data['category_id'])) {
            $post->category_id = $data['category_id'];
        }

        if (isset($data['body'])) {
            $post->body = $data['body'];
        }

        if (isset($data['status'])) {
            $post->applyStatus($data['status']);
        }

        if ($request->boolean('remove_image')) {
            $post->deleteFeaturedImage();
        }

        if ($request->hasFile('featured_image')) {
            $post->replaceFeaturedImage($request->file('featured_image'));
        }

        $post->save();
        $post->load(['user', 'category'])->loadCount('comments');

        return new PostResource($post);
    }

    public function destroy(Post $post): JsonResponse
    {
        /** @var User $user */
        $user = auth('api')->user();

        if (! Gate::forUser($user)->allows('delete', $post)) {
            return response()->json(['message' => 'You can only delete your own posts.'], 403);
        }

        $post->deleteFeaturedImage();
        $post->delete();

        return response()->json(['message' => 'Post deleted successfully.']);
    }
}
