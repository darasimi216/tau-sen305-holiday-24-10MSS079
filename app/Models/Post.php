<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;

    public const string STATUS_DRAFT = 'draft';

    public const string STATUS_PUBLISHED = 'published';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'slug',
        'body',
        'featured_image',
        'status',
        'published_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at');
    }

    public function scopeFilter(Builder $query, ?string $categorySlug = null, ?string $search = null): Builder
    {
        if (is_string($categorySlug) && trim($categorySlug) !== '') {
            $slug = trim($categorySlug);
            $query->whereHas('category', fn (Builder $q) => $q->where('slug', $slug));
        }

        if (is_string($search) && trim($search) !== '') {
            $term = '%'.trim($search).'%';
            $query->where(function (Builder $q) use ($term): void {
                $q->where('title', 'like', $term)
                    ->orWhere('body', 'like', $term);
            });
        }

        return $query;
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public function applyStatus(string $status): void
    {
        $this->status = $status;

        if ($status === self::STATUS_PUBLISHED && $this->published_at === null) {
            $this->published_at = now();
        } elseif ($status === self::STATUS_DRAFT) {
            $this->published_at = null;
        }
    }

    public function replaceFeaturedImage(UploadedFile $file): void
    {
        $this->deleteFeaturedImage();
        $this->featured_image = $file->store('posts', 'public');
    }

    public function deleteFeaturedImage(): void
    {
        if ($this->featured_image !== null) {
            Storage::disk('public')->delete($this->featured_image);
            $this->featured_image = null;
        }
    }

    public function excerpt(int $limit = 160): string
    {
        $plain = trim(preg_replace('/\s+/', ' ', strip_tags($this->body)) ?? '');
        $wordLimit = max(12, (int) round($limit / 6));

        return rtrim(Str::words($plain, $wordLimit, '...'));
    }

    public function readingTimeMinutes(): int
    {
        $words = str_word_count(strip_tags($this->body));

        return max(1, (int) ceil($words / 200));
    }

    public function featuredImageUrl(): ?string
    {
        if (! is_string($this->featured_image) || $this->featured_image === '') {
            return null;
        }

        if (str_starts_with($this->featured_image, 'http://') || str_starts_with($this->featured_image, 'https://')) {
            return $this->featured_image;
        }

        return Storage::disk('public')->url($this->featured_image);
    }

    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'post';
        $slug = $base;
        $counter = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn (Builder $q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
