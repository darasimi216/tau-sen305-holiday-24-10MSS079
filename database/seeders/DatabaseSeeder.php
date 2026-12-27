<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $dara = User::query()->firstOrCreate(
            ['email' => 'dara.ojo@tau.edu.ng'],
            [
                'name' => 'Ojo Oluwadarasimi Solomon',
                'password' => 'password123',
            ],
        );

        $tomiwa = User::query()->firstOrCreate(
            ['email' => 'tomiwa.adeyemi@tau.edu.ng'],
            [
                'name' => 'Tomiwa Adeyemi',
                'password' => 'password123',
            ],
        );

        $kemi = User::query()->firstOrCreate(
            ['email' => 'kemi.balogun@tau.edu.ng'],
            [
                'name' => 'Kemi Balogun',
                'password' => 'password123',
            ],
        );

        $categoryDefinitions = [
            ['name' => 'Software Craft', 'description' => 'Readable code, naming habits, and refactoring lessons from student projects.'],
            ['name' => 'Web Engineering', 'description' => 'Laravel routing, relational schemas, validation, and REST APIs.'],
            ['name' => 'UI & Typography', 'description' => 'Page rhythm, type scales, spacing, and quiet reading interfaces.'],
            ['name' => 'Study Notes', 'description' => 'Revision guides and practical notes from 300-level Software Engineering courses.'],
            ['name' => 'Campus Essays', 'description' => 'Reflections on team labs, holiday builds, and learning how to ship.'],
        ];

        $categories = [];
        foreach ($categoryDefinitions as $item) {
            $slug = Str::slug($item['name']);
            $categories[$slug] = Category::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'description' => $item['description'],
                ],
            );
        }

        $posts = [
            [
                'user' => $dara,
                'category' => 'web-engineering',
                'title' => 'Why Eloquent Relationships Beat Raw Joins for Small Teams',
                'body' => "When you move from plain PHP and mysqli into Laravel, the first surprise is how much query glue disappears. Writing four table joins by hand teaches you how SQL works, but repeating those joins across six pages invites quiet bugs.\n\nDefining belongsTo and hasMany on Post, Category, and Comment turns that repetition into readable sentences. In a controller, eager loading with(['user', 'category']) fetches everything in three predictable queries instead of triggering a fresh query for every card on the page.\n\nThe main discipline is remembering to check query counts whenever you add a new relation to a Blade template. Pair eager loading with withCount('comments') and your feed stays fast even as the database grows.",
                'status' => Post::STATUS_PUBLISHED,
                'days_ago' => 1,
            ],
            [
                'user' => $kemi,
                'category' => 'ui-typography',
                'title' => 'Choosing a Serif Headline Without Making a Web App Feel Heavy',
                'body' => "Most student web apps default to a plain sans-serif font on a white box with blue buttons. Switching display headings to a warm optical serif like Fraunces changes the mood immediately, as long as the body copy stays crisp and readable.\n\nA reliable rule is to keep line length between 62 and 72 characters on long articles and leave generous vertical space above headings. Good margins do more for visual calm than decorative gradients or heavy shadows ever will.\n\nSelf-hosting font files inside public/fonts also keeps the layout consistent when campus Wi-Fi drops during a live presentation.",
                'status' => Post::STATUS_PUBLISHED,
                'days_ago' => 2,
            ],
            [
                'user' => $dara,
                'category' => 'software-craft',
                'title' => 'Keeping Authorization Out of Controllers with Laravel Policies',
                'body' => "It is tempting to drop if (\$post->user_id !== auth()->id()) checks directly inside every edit, update, and delete method. That works on day one, then drifts the moment you build both a Blade dashboard and a JSON API.\n\nPutting ownership rules inside PostPolicy and CommentPolicy gives both interfaces one source of truth. A guest can read published articles, an author can preview their own drafts, and nobody can edit or delete someone else's writing.\n\nWhen a test asserts a 403 Forbidden response, you know the exact class responsible for enforcing that rule.",
                'status' => Post::STATUS_PUBLISHED,
                'days_ago' => 4,
            ],
            [
                'user' => $tomiwa,
                'category' => 'study-notes',
                'title' => 'Understanding Stateless JWT Tokens in Five Minutes',
                'body' => "Traditional web forms rely on a session cookie stored on the server. Mobile apps and external API clients usually prefer a Bearer token sent in the Authorization header instead.\n\nA JSON Web Token carries three Base64-encoded parts separated by dots: a header naming the signing algorithm, a payload holding the user ID and expiry timestamp, and a signature computed with your server's JWT_SECRET.\n\nBecause the signature is verified on every request, nobody can tamper with the user ID inside the payload without invalidating the token. Calling /api/v1/auth/logout places the token on the blacklist so it cannot be reused.",
                'status' => Post::STATUS_PUBLISHED,
                'days_ago' => 6,
            ],
            [
                'user' => $dara,
                'category' => 'campus-essays',
                'title' => 'Building Two Holiday Projects Without Burning Out Before Resumption',
                'body' => "Holiday practicals always look small on the assignment sheet until you sit down to wire authentication, migrations, tests, and documentation together. Breaking the build into small commits changed my pace completely.\n\nOne evening went to the four database tables and seeders. The next went to Form Requests and Blade CRUD. Separating the REST API and JWT layer into its own focused session meant every bug stayed small and easy to trace.\n\nBy the time screenshots and README steps were left, the whole codebase already had passing tests backing it up.",
                'status' => Post::STATUS_PUBLISHED,
                'days_ago' => 8,
            ],
            [
                'user' => $kemi,
                'category' => 'web-engineering',
                'title' => 'Why API Resources Should Shape Every JSON Response',
                'body' => "Returning raw Eloquent models from an API controller leaks database column names and makes future refactors risky. Wrapping models in JsonResource classes lets you expose clean keys like author, category, and reading_time_minutes while hiding internal fields.\n\nUsing whenLoaded('comments') also keeps list endpoints lightweight. The feed endpoint returns comment counts without pulling hundreds of comment rows, while the single-post endpoint loads the full thread.",
                'status' => Post::STATUS_PUBLISHED,
                'days_ago' => 10,
            ],
            [
                'user' => $tomiwa,
                'category' => 'software-craft',
                'title' => 'Writing Form Requests That Make Validation Errors Useful',
                'body' => "Validation is not just a security wall; it is part of the user interface. Moving rules into StorePostRequest and UpdatePostRequest keeps controllers short and guarantees both HTML forms and JSON requests enforce the same constraints.\n\nWhen an API client sends an empty title or an unknown category_id, Laravel automatically replies with HTTP 422 and field-level error messages without a single extra if statement in the controller.",
                'status' => Post::STATUS_PUBLISHED,
                'days_ago' => 12,
            ],
            [
                'user' => $dara,
                'category' => 'study-notes',
                'title' => 'Feature Tests as a Safety Net Before Oral Defense',
                'body' => "Clicking through login, post creation, and Postman manually before every submission takes twenty minutes and still misses edge cases. A small suite of PHPUnit feature tests runs in under two seconds on an in-memory SQLite database.\n\nTesting registration, token refresh, 401 unauthorized blocks, and 403 cross-user edit attempts proves every security requirement works right before you present.",
                'status' => Post::STATUS_PUBLISHED,
                'days_ago' => 14,
            ],
            [
                'user' => $dara,
                'category' => 'campus-essays',
                'title' => 'Draft: Notes on Preparing for Our 3-Minute SEN 305 Walkthrough',
                'body' => 'Outline for the defense demo: start with the database tables, show one Blade form saving through StorePostRequest, then hit /api/v1/auth/login and /api/v1/posts in Postman to demonstrate 201 and 403 responses.',
                'status' => Post::STATUS_DRAFT,
                'days_ago' => 0,
            ],
        ];

        $seededPosts = [];
        foreach ($posts as $entry) {
            $slug = Str::slug($entry['title']);
            $seededPosts[] = Post::query()->firstOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $entry['user']->id,
                    'category_id' => $categories[$entry['category']]->id,
                    'title' => $entry['title'],
                    'body' => $entry['body'],
                    'status' => $entry['status'],
                    'published_at' => $entry['status'] === Post::STATUS_PUBLISHED
                        ? now()->subDays($entry['days_ago'])
                        : null,
                ],
            );
        }

        $comments = [
            [$seededPosts[0], $tomiwa, 'Eager loading withCount saved our group project when the feed slowed down after 40 test posts.'],
            [$seededPosts[0], $kemi, 'Very clear explanation. The jump from raw mysqli joins to belongsTo felt much easier once I drew the foreign keys first.'],
            [$seededPosts[1], $dara, 'Self-hosting the fonts in public/fonts has already saved me twice during offline demos.'],
            [$seededPosts[2], $kemi, 'Sharing one PostPolicy between Blade and the JWT API prevented us from forgetting draft visibility checks.'],
            [$seededPosts[3], $dara, 'Good summary of the three JWT segments. Mentioning the logout blacklist is helpful for defense questions.'],
            [$seededPosts[4], $tomiwa, 'Splitting migrations, web CRUD, and JWT into separate commits made our git log so much cleaner to review.'],
            [$seededPosts[5], $dara, 'Using whenLoaded on comments keeps GET /api/v1/posts fast and readable in Postman.'],
            [$seededPosts[7], $kemi, 'Running php artisan test before pushing caught a broken route name right away.'],
        ];

        foreach ($comments as [$post, $author, $body]) {
            Comment::query()->firstOrCreate(
                [
                    'post_id' => $post->id,
                    'user_id' => $author->id,
                    'body' => $body,
                ],
            );
        }
    }
}
