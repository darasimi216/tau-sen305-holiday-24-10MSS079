@extends('layouts.app')

@section('title', 'Writing Desk')

@section('content')
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-8 border-b-2 border-[#18362B]">
        <div>
            <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-[#18362B]">Writing Desk</h1>
            <p class="text-sm text-[#5F584D] mt-1.5">
                Signed in as <span class="font-medium text-[#201E1B]">{{ auth()->user()->name }}</span>. Manage your published pieces and private drafts.
            </p>
        </div>

        <a href="{{ route('posts.create') }}" class="folio-btn self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#18362B] text-[#FAF7F2] text-sm font-semibold hover:bg-[#11271F]">
            <span>New article</span>
        </a>
    </section>

    {{-- Filter tabs --}}
    <div class="flex items-center gap-2 mb-6">
        <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-lg text-sm font-medium tabular-nums {{ $statusFilter === '' ? 'bg-[#18362B] text-[#FAF7F2]' : 'bg-[#F1EAE0] text-[#5F584D] hover:text-[#201E1B]' }}">
            All ({{ $counts['all'] }})
        </a>
        <a href="{{ route('dashboard', ['status' => 'published']) }}" class="px-3.5 py-2 rounded-lg text-sm font-medium tabular-nums {{ $statusFilter === 'published' ? 'bg-[#18362B] text-[#FAF7F2]' : 'bg-[#F1EAE0] text-[#5F584D] hover:text-[#201E1B]' }}">
            Published ({{ $counts['published'] }})
        </a>
        <a href="{{ route('dashboard', ['status' => 'draft']) }}" class="px-3.5 py-2 rounded-lg text-sm font-medium tabular-nums {{ $statusFilter === 'draft' ? 'bg-[#18362B] text-[#FAF7F2]' : 'bg-[#F1EAE0] text-[#5F584D] hover:text-[#201E1B]' }}">
            Drafts ({{ $counts['draft'] }})
        </a>
    </div>

    <div class="rounded-xl border border-[#DDD4C6] bg-white divide-y divide-[#DDD4C6]">
        @forelse ($posts as $post)
            <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2.5 text-xs font-mono tabular-nums mb-1.5">
                        <span class="px-2 py-0.5 rounded {{ $post->isPublished() ? 'bg-[#E3F1EA] text-[#18362B]' : 'bg-[#F9EBE4] text-[#9A3D1C]' }}">
                            {{ ucfirst($post->status) }}
                        </span>
                        <span class="text-[#5F584D]">{{ $post->category->name }}</span>
                        <span class="text-[#5F584D]">&middot;</span>
                        <span class="text-[#5F584D]">{{ $post->comments_count }} {{ \Illuminate\Support\Str::plural('comment', $post->comments_count) }}</span>
                        <span class="text-[#5F584D]">&middot;</span>
                        <span class="text-[#5F584D]">Updated {{ $post->updated_at?->diffForHumans() }}</span>
                    </div>

                    <a href="{{ route('posts.show', $post) }}" class="font-editorial text-xl font-bold text-[#18362B] hover:text-[#C4572F] transition-colors block truncate">
                        {{ $post->title }}
                    </a>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="{{ route('posts.show', $post) }}" class="folio-btn px-3 py-1.5 rounded-lg border border-[#DDD4C6] text-xs font-medium text-[#201E1B] hover:bg-[#F1EAE0]">
                        View
                    </a>
                    <a href="{{ route('posts.edit', $post) }}" class="folio-btn px-3 py-1.5 rounded-lg border border-[#DDD4C6] text-xs font-semibold text-[#18362B] hover:bg-[#F1EAE0]">
                        Edit
                    </a>
                    <form method="POST" action="{{ route('posts.destroy', $post) }}" data-confirm-delete>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="folio-btn px-3 py-1.5 rounded-lg border border-[#DDD4C6] text-xs font-semibold text-[#9F2B1D] hover:bg-[#FDF2F0]">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="p-10 text-center">
                <p class="font-editorial text-xl font-bold text-[#18362B]">No articles in this view yet</p>
                <p class="text-sm text-[#5F584D] mt-1.5">Start a new draft or publish an essay to Campus Folio.</p>
                <a href="{{ route('posts.create') }}" class="folio-btn inline-flex mt-5 px-4 py-2.5 rounded-lg bg-[#18362B] text-[#FAF7F2] text-sm font-semibold hover:bg-[#11271F]">
                    Write your first article
                </a>
            </div>
        @endforelse
    </div>

    @if ($posts->hasPages())
        <div class="mt-8">{{ $posts->links() }}</div>
    @endif
@endsection
