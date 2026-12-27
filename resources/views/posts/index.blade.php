@extends('layouts.app')

@section('title', $activeCategory ? $activeCategory->name : 'Home')

@section('content')
    {{-- Active filter header when filtering or searching --}}
    @if ($activeCategory || $search !== '')
        <section class="pb-6 mb-8 border-b border-[#DDD4C6] flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-[#18362B]">
                    @if ($activeCategory && $search !== '')
                        {{ $activeCategory->name }} matching "{{ $search }}"
                    @elseif ($activeCategory)
                        {{ $activeCategory->name }}
                    @else
                        Search results for "{{ $search }}"
                    @endif
                </h1>
                @if ($activeCategory?->description)
                    <p class="text-[#5F584D] mt-2 max-w-2xl">{{ $activeCategory->description }}</p>
                @endif
            </div>
            <a href="{{ route('home') }}" class="folio-btn self-start sm:self-auto px-3.5 py-2 text-sm font-medium rounded-lg border border-[#DDD4C6] bg-white text-[#18362B] hover:bg-[#F1EAE0]">
                Clear filters
            </a>
        </section>
    @endif

    {{-- Featured cover story (Page 1, unfiltered magazine front) --}}
    @if ($featuredPost)
        <article class="pb-10 mb-10 border-b-2 border-[#18362B]">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-7">
                    <div class="flex flex-wrap items-center gap-3 text-xs font-mono text-[#5F584D] tabular-nums mb-4">
                        <a href="{{ route('home', ['category' => $featuredPost->category->slug]) }}" class="text-[#C4572F] font-medium hover:underline">
                            {{ $featuredPost->category->name }}
                        </a>
                        <span>&middot;</span>
                        <span>{{ $featuredPost->published_at?->format('M d, Y') }}</span>
                        <span>&middot;</span>
                        <span>{{ $featuredPost->readingTimeMinutes() }} min read</span>
                    </div>

                    <h1 class="font-editorial text-3xl sm:text-5xl font-bold text-[#18362B] leading-[1.12]">
                        <a href="{{ route('posts.show', $featuredPost) }}" class="hover:text-[#C4572F] transition-colors">
                            {{ $featuredPost->title }}
                        </a>
                    </h1>

                    <p class="text-base sm:text-lg text-[#433E36] leading-relaxed mt-5 max-w-[62ch]">
                        {{ $featuredPost->excerpt(230) }}
                    </p>

                    <div class="mt-6 flex flex-wrap items-center justify-between gap-4 pt-5 border-t border-[#DDD4C6]">
                        <div class="flex items-center gap-3">
                            <span class="w-9 h-9 rounded-full bg-[#18362B] text-[#FAF7F2] font-editorial font-bold text-sm inline-flex items-center justify-center">
                                {{ strtoupper(substr($featuredPost->user->name, 0, 1)) }}
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-[#201E1B]">{{ $featuredPost->user->name }}</p>
                                <p class="text-xs font-mono text-[#5F584D] tabular-nums">{{ $featuredPost->comments_count }} {{ \Illuminate\Support\Str::plural('comment', $featuredPost->comments_count) }}</p>
                            </div>
                        </div>

                        <a href="{{ route('posts.show', $featuredPost) }}" class="folio-btn inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#18362B] text-[#FAF7F2] text-sm font-semibold hover:bg-[#11271F]">
                            <span>Read cover essay</span>
                            <svg class="w-4 h-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M4.5 10H15.5M11 5.5L15.5 10L11 14.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    @if ($featuredPost->featuredImageUrl())
                        <a href="{{ route('posts.show', $featuredPost) }}" class="block overflow-hidden rounded-xl border border-[#DDD4C6] bg-[#F1EAE0]">
                            <img
                                src="{{ $featuredPost->featuredImageUrl() }}"
                                alt="{{ $featuredPost->title }}"
                                class="w-full h-72 sm:h-80 object-cover transition-transform duration-300 hover:scale-[1.02]"
                            >
                        </a>
                    @else
                        <div class="rounded-xl border border-[#DDD4C6] bg-[#F1EAE0] p-6 sm:p-7 flex flex-col justify-between">
                            <div class="flex items-center justify-between pb-3 border-b border-[#DDD4C6]">
                                <h2 class="font-editorial text-lg font-bold text-[#18362B]">In this issue</h2>
                                <span class="font-mono text-xs text-[#5F584D] tabular-nums">{{ $totalPublished }} published</span>
                            </div>
                            <ul class="divide-y divide-[#DDD4C6] my-2">
                                @foreach ($categories as $cat)
                                    <li>
                                        <a href="{{ route('home', ['category' => $cat->slug]) }}" class="flex items-center justify-between py-2.5 group">
                                            <span class="text-sm font-medium text-[#201E1B] group-hover:text-[#C4572F] transition-colors">{{ $cat->name }}</span>
                                            <span class="font-mono text-xs text-[#5F584D] tabular-nums">{{ $cat->posts_count }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                            <div class="pt-3 border-t border-[#DDD4C6] flex items-center justify-between text-xs font-mono text-[#5F584D]">
                                <span>Press / to search</span>
                                <button type="button" data-open-search class="text-[#C4572F] font-medium hover:underline">
                                    Open index
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </article>
    @endif

    {{-- Asymmetric editorial magazine stream --}}
    @if ($posts->count() > 0)
        <div class="flex items-center justify-between mb-6">
            <h2 class="font-editorial text-2xl font-bold text-[#18362B]">
                {{ $featuredPost ? 'Latest from the journal' : 'Matching articles' }}
            </h2>
            <span class="font-mono text-xs text-[#5F584D] tabular-nums">
                Page {{ $posts->currentPage() }} of {{ $posts->lastPage() }}
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-x-8 gap-y-10">
            @foreach ($posts as $index => $post)
                @php
                    $isWide = ($index % 4 === 0 || $index % 4 === 3);
                    $colClass = $isWide ? 'md:col-span-7' : 'md:col-span-5';
                @endphp
                <article class="folio-story {{ $colClass }} flex flex-col justify-between pb-8 border-b border-[#DDD4C6]">
                    <div>
                        @if ($post->featuredImageUrl())
                            <a href="{{ route('posts.show', $post) }}" class="block mb-4 overflow-hidden rounded-xl border border-[#DDD4C6] bg-[#F1EAE0]">
                                <img
                                    src="{{ $post->featuredImageUrl() }}"
                                    alt="{{ $post->title }}"
                                    class="w-full h-48 object-cover"
                                >
                            </a>
                        @endif

                        <div class="flex flex-wrap items-center gap-2.5 text-xs font-mono text-[#5F584D] tabular-nums mb-2.5">
                            <a href="{{ route('home', ['category' => $post->category->slug]) }}" class="text-[#C4572F] font-medium hover:underline">
                                {{ $post->category->name }}
                            </a>
                            <span>&middot;</span>
                            <span>{{ $post->published_at?->format('M d, Y') }}</span>
                            <span>&middot;</span>
                            <span>{{ $post->readingTimeMinutes() }} min</span>
                        </div>

                        <h3 class="font-editorial {{ $isWide ? 'text-2xl' : 'text-xl' }} font-bold text-[#18362B] leading-snug">
                            <a href="{{ route('posts.show', $post) }}" class="hover:text-[#C4572F] transition-colors">
                                {{ $post->title }}
                            </a>
                        </h3>

                        <p class="text-sm text-[#4D473F] leading-relaxed mt-3">
                            {{ $post->excerpt($isWide ? 185 : 135) }}
                        </p>
                    </div>

                    <div class="mt-5 flex items-center justify-between text-xs text-[#5F584D]">
                        <span class="font-medium text-[#201E1B]">{{ $post->user->name }}</span>
                        <span class="font-mono tabular-nums">{{ $post->comments_count }} {{ \Illuminate\Support\Str::plural('comment', $post->comments_count) }}</span>
                    </div>
                </article>
            @endforeach
        </div>

        @if ($posts->hasPages())
            <div class="mt-10">
                {{ $posts->links() }}
            </div>
        @endif
    @elseif (!$featuredPost)
        <div class="rounded-xl border border-[#DDD4C6] bg-white p-10 text-center max-w-xl mx-auto my-12">
            <h2 class="font-editorial text-2xl font-bold text-[#18362B]">No articles matched your query</h2>
            <p class="text-sm text-[#5F584D] mt-2">
                Try another keyword or clear your active section filter to browse every published issue.
            </p>
            <a href="{{ route('home') }}" class="folio-btn inline-flex mt-6 px-4 py-2.5 rounded-lg bg-[#18362B] text-[#FAF7F2] text-sm font-semibold hover:bg-[#11271F]">
                Return to all issues
            </a>
        </div>
    @endif
@endsection
