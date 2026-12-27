@extends('layouts.app')

@section('title', $post->title)

@section('progress_bar')
    <div id="reading-progress" class="reading-progress" aria-hidden="true"></div>
@endsection

@section('content')
    <article id="article-body" class="max-w-[70ch] mx-auto">
        {{-- Top back & reader toolbar --}}
        <div class="flex flex-wrap items-center justify-between gap-3 pb-6 mb-8 border-b border-[#DDD4C6]">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-[#5F584D] hover:text-[#18362B]">
                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12.5 5L7.5 10L12.5 15" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span>Back to issues</span>
            </a>

            <div class="flex items-center gap-2">
                <div class="inline-flex items-center rounded-lg border border-[#DDD4C6] bg-white p-0.5 text-xs font-mono" role="group" aria-label="Reading text size">
                    <button type="button" data-prose-size="sm" class="px-2 py-1 rounded-md text-[#5F584D] transition-colors">A-</button>
                    <button type="button" data-prose-size="md" class="px-2 py-1 rounded-md text-[#5F584D] transition-colors">A</button>
                    <button type="button" data-prose-size="lg" class="px-2 py-1 rounded-md text-[#5F584D] transition-colors">A+</button>
                </div>

                <button
                    type="button"
                    data-copy-url="{{ route('posts.show', $post) }}"
                    class="folio-btn px-3 py-1.5 rounded-lg border border-[#DDD4C6] bg-white text-xs font-medium text-[#18362B] hover:bg-[#F1EAE0]"
                >
                    Copy link
                </button>
            </div>
        </div>

        {{-- Draft banner if owner is viewing their draft --}}
        @if (! $post->isPublished())
            <div class="mb-6 px-4 py-3 rounded-lg bg-[#F9EBE4] border border-[#E6B8A3] text-sm text-[#8F3A1A]">
                This article is currently a private draft. Only you can see it until you publish it.
            </div>
        @endif

        <header>
            <div class="flex flex-wrap items-center gap-2.5 text-xs font-mono text-[#5F584D] tabular-nums mb-4">
                <a href="{{ route('home', ['category' => $post->category->slug]) }}" class="text-[#C4572F] font-medium hover:underline">
                    {{ $post->category->name }}
                </a>
                <span>&middot;</span>
                <span>{{ ($post->published_at ?? $post->created_at)?->format('M d, Y') }}</span>
                <span>&middot;</span>
                <span>{{ $post->readingTimeMinutes() }} min read</span>
            </div>

            <h1 class="font-editorial text-3xl sm:text-5xl font-bold text-[#18362B] leading-[1.12]">
                {{ $post->title }}
            </h1>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 py-4 border-y border-[#DDD4C6]">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-full bg-[#18362B] text-[#FAF7F2] font-editorial font-bold inline-flex items-center justify-center">
                        {{ strtoupper(substr($post->user->name, 0, 1)) }}
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-[#201E1B]">{{ $post->user->name }}</p>
                        <p class="text-xs font-mono text-[#5F584D]">{{ $post->user->email }}</p>
                    </div>
                </div>

                @can('update', $post)
                    <div class="flex items-center gap-2">
                        <a href="{{ route('posts.edit', $post) }}" class="folio-btn px-3 py-1.5 rounded-lg border border-[#DDD4C6] bg-white text-xs font-semibold text-[#18362B] hover:bg-[#F1EAE0]">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('posts.destroy', $post) }}" data-confirm-delete>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="folio-btn px-3 py-1.5 rounded-lg border border-[#DDD4C6] bg-white text-xs font-semibold text-[#9F2B1D] hover:bg-[#FDF2F0]">
                                Delete
                            </button>
                        </form>
                    </div>
                @endcan
            </div>
        </header>

        @if ($post->featuredImageUrl())
            <figure class="my-8 overflow-hidden rounded-xl border border-[#DDD4C6] bg-[#F1EAE0]">
                <img src="{{ $post->featuredImageUrl() }}" alt="{{ $post->title }}" class="w-full max-h-[28rem] object-cover">
            </figure>
        @endif

        <div id="article-prose" class="article-prose text-[#25221E] mt-8 space-y-6">
            @foreach (preg_split("/\r\n|\n|\r/", trim($post->body)) as $paragraph)
                @if (trim($paragraph) !== '')
                    <p>{{ $paragraph }}</p>
                @endif
            @endforeach
        </div>

        {{-- Comments section --}}
        <section id="comments" class="mt-14 pt-10 border-t-2 border-[#18362B]">
            <div class="flex items-baseline justify-between mb-6">
                <h2 class="font-editorial text-2xl font-bold text-[#18362B]">Reader discussion</h2>
                <span class="font-mono text-xs text-[#5F584D] tabular-nums">
                    {{ $post->comments_count }} {{ \Illuminate\Support\Str::plural('comment', $post->comments_count) }}
                </span>
            </div>

            @auth
                <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-8 rounded-xl border border-[#DDD4C6] bg-white p-5">
                    @csrf
                    <label for="comment-body" class="block text-sm font-semibold text-[#18362B] mb-2">
                        Add your thoughts as {{ auth()->user()->name }}
                    </label>
                    <textarea
                        id="comment-body"
                        name="body"
                        rows="3"
                        required
                        placeholder="Share a note, question, or follow-up..."
                        class="w-full px-3.5 py-2.5 rounded-lg bg-[#FAF7F2] border border-[#CFC5B4] text-sm text-[#201E1B] placeholder:text-[#7D7569]"
                    >{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-xs text-[#B42318] mt-1.5">{{ $message }}</p>
                    @enderror
                    <div class="mt-3 flex justify-end">
                        <button type="submit" class="folio-btn px-4 py-2 rounded-lg bg-[#18362B] text-[#FAF7F2] text-sm font-semibold hover:bg-[#11271F]">
                            Post comment
                        </button>
                    </div>
                </form>
            @else
                <div class="mb-8 rounded-xl border border-[#DDD4C6] bg-[#F1EAE0] px-5 py-4 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm text-[#201E1B]">Sign in to join the conversation on this article.</p>
                    <a href="{{ route('login') }}" class="folio-btn px-3.5 py-2 rounded-lg bg-[#18362B] text-[#FAF7F2] text-xs font-semibold hover:bg-[#11271F]">
                        Sign in to comment
                    </a>
                </div>
            @endauth

            <div class="space-y-4">
                @forelse ($post->comments as $comment)
                    <div class="rounded-xl border border-[#DDD4C6] bg-white p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold text-[#201E1B]">{{ $comment->user->name }}</p>
                                <p class="text-xs font-mono text-[#5F584D] tabular-nums mt-0.5">
                                    {{ $comment->created_at?->diffForHumans() }}
                                </p>
                            </div>
                            @can('delete', $comment)
                                <form method="POST" action="{{ route('comments.destroy', $comment) }}" data-confirm-delete>
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="folio-btn px-2.5 py-1 text-xs font-medium rounded-md border border-[#DDD4C6] text-[#9F2B1D] hover:bg-[#FDF2F0]">
                                        Delete
                                    </button>
                                </form>
                            @endcan
                        </div>
                        <p class="text-sm text-[#353029] leading-relaxed mt-3 whitespace-pre-line">{{ $comment->body }}</p>
                    </div>
                @empty
                    <p class="text-sm text-[#5F584D] py-4">No comments yet. Start the discussion above.</p>
                @endforelse
            </div>
        </section>

        {{-- Related reading --}}
        @if ($relatedPosts->count() > 0)
            <section class="mt-14 pt-8 border-t border-[#DDD4C6]">
                <h2 class="font-editorial text-xl font-bold text-[#18362B] mb-5">More in {{ $post->category->name }}</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                    @foreach ($relatedPosts as $related)
                        <a href="{{ route('posts.show', $related) }}" class="folio-story block pb-4 border-b border-[#DDD4C6] group">
                            <p class="font-mono text-[11px] text-[#5F584D] tabular-nums">{{ $related->published_at?->format('M d, Y') }}</p>
                            <h3 class="font-editorial text-base font-bold text-[#18362B] group-hover:text-[#C4572F] mt-1.5 leading-snug">
                                {{ $related->title }}
                            </h3>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
