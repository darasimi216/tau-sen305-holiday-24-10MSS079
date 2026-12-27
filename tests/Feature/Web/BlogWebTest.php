<?php

namespace Tests\Feature\Web;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BlogWebTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_home_page_displays_brand_and_published_posts_only(): void
    {
        $category = Category::factory()->create(['name' => 'Web Engineering', 'slug' => 'web-engineering']);
        $published = Post::factory()->published()->create([
            'category_id' => $category->id,
            'title' => 'Published Campus Essay',
        ]);
        $draft = Post::factory()->draft()->create([
            'category_id' => $category->id,
            'title' => 'Private Draft Entry',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Campus Folio')
            ->assertSee($published->title)
            ->assertDontSee($draft->title);

        $this->get('/?category=web-engineering&search=Campus')
            ->assertOk()
            ->assertSee($published->title);
    }

    public function test_authenticated_user_can_crud_own_post_and_comment(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $category = Category::factory()->create();

        $this->actingAs($user)
            ->post('/posts', [
                'title' => 'First Journal Entry',
                'category_id' => $category->id,
                'body' => 'Writing a clean post with an uploaded cover image on Campus Folio.',
                'status' => 'published',
                'featured_image' => UploadedFile::fake()->image('hero.png', 640, 480),
            ])
            ->assertRedirect();

        $post = Post::query()->where('title', 'First Journal Entry')->firstOrFail();
        $this->assertNotNull($post->featured_image);
        Storage::disk('public')->assertExists($post->featured_image);

        $this->actingAs($user)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee($post->title);

        $this->actingAs($user)
            ->post("/posts/{$post->slug}/comments", ['body' => 'Adding a note to my own article.'])
            ->assertRedirect();

        $comment = Comment::query()->where('post_id', $post->id)->firstOrFail();

        $this->actingAs($user)->delete("/comments/{$comment->id}")->assertRedirect();
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);

        $this->actingAs($user)->delete("/posts/{$post->slug}")->assertRedirect('/dashboard');
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_user_cannot_edit_or_delete_another_users_post_or_comment(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $post = Post::factory()->published()->create(['user_id' => $owner->id]);
        $comment = Comment::factory()->create(['post_id' => $post->id, 'user_id' => $owner->id]);

        $this->actingAs($other)->get("/posts/{$post->slug}/edit")->assertForbidden();
        $this->actingAs($other)->delete("/posts/{$post->slug}")->assertForbidden();
        $this->actingAs($other)->delete("/comments/{$comment->id}")->assertForbidden();
    }
}
