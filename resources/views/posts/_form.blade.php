@php
    $isEdit = isset($post);
    $currentStatus = old('status', $isEdit ? $post->status : 'published');
@endphp

<div class="space-y-6">
    <div>
        <label for="title" class="block text-sm font-semibold text-[#18362B] mb-2">Headline</label>
        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $isEdit ? $post->title : '') }}"
            required
            placeholder="Write a clear, specific headline"
            class="w-full px-4 py-3 rounded-lg bg-white border border-[#CFC5B4] font-editorial text-xl text-[#18362B] placeholder:text-[#8A8174]"
        >
        @error('title')
            <p class="text-xs text-[#B42318] mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
            <label for="category_id" class="block text-sm font-semibold text-[#18362B] mb-2">Section</label>
            <select
                id="category_id"
                name="category_id"
                required
                class="w-full px-3.5 py-2.5 rounded-lg bg-white border border-[#CFC5B4] text-sm text-[#201E1B]"
            >
                <option value="">Choose a section</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((int) old('category_id', $isEdit ? $post->category_id : 0) === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id')
                <p class="text-xs text-[#B42318] mt-1.5">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <span class="block text-sm font-semibold text-[#18362B] mb-2">Publishing status</span>
            <div class="grid grid-cols-2 gap-2">
                <label class="cursor-pointer">
                    <input type="radio" name="status" value="published" class="peer sr-only" @checked($currentStatus === 'published')>
                    <span class="block text-center px-3 py-2.5 rounded-lg border border-[#CFC5B4] bg-white text-sm font-medium text-[#5F584D] peer-checked:bg-[#18362B] peer-checked:text-[#FAF7F2] peer-checked:border-[#18362B] transition-colors">
                        Published
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="status" value="draft" class="peer sr-only" @checked($currentStatus === 'draft')>
                    <span class="block text-center px-3 py-2.5 rounded-lg border border-[#CFC5B4] bg-white text-sm font-medium text-[#5F584D] peer-checked:bg-[#C4572F] peer-checked:text-white peer-checked:border-[#C4572F] transition-colors">
                        Draft
                    </span>
                </label>
            </div>
            @error('status')
                <p class="text-xs text-[#B42318] mt-1.5">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <div class="flex items-center justify-between mb-2">
            <label for="post-body-input" class="block text-sm font-semibold text-[#18362B]">Article body</label>
            <span id="editor-word-count" class="font-mono text-xs text-[#5F584D] tabular-nums">0 words · 1 min read</span>
        </div>
        <textarea
            id="post-body-input"
            name="body"
            rows="11"
            required
            placeholder="Separate paragraphs with a blank line..."
            class="w-full px-4 py-3 rounded-lg bg-white border border-[#CFC5B4] text-sm leading-relaxed text-[#201E1B] placeholder:text-[#8A8174]"
        >{{ old('body', $isEdit ? $post->body : '') }}</textarea>
        @error('body')
            <p class="text-xs text-[#B42318] mt-1.5">{{ $message }}</p>
        @enderror
    </div>

    <div class="rounded-xl border border-[#DDD4C6] bg-[#F4EFE6] p-5">
        <label for="featured-image-input" class="block text-sm font-semibold text-[#18362B] mb-1">
            Featured cover image (optional)
        </label>
        <p class="text-xs text-[#5F584D] mb-3">JPG, PNG, or WEBP up to 2 MB. Stored cleanly via Laravel Storage.</p>

        <input
            id="featured-image-input"
            type="file"
            name="featured_image"
            accept="image/jpeg,image/png,image/webp"
            class="block w-full text-sm text-[#5F584D] file:mr-4 file:py-2 file:px-3.5 file:rounded-lg file:border file:border-[#DDD4C6] file:text-xs file:font-semibold file:bg-white file:text-[#18362B] hover:file:bg-[#FAF7F2]"
        >
        @error('featured_image')
            <p class="text-xs text-[#B42318] mt-1.5">{{ $message }}</p>
        @enderror

        @php
            $existingImage = $isEdit ? $post->featuredImageUrl() : null;
        @endphp
        <div id="image-preview-wrap" class="mt-4 {{ $existingImage ? '' : 'hidden' }}">
            <img id="image-preview-img" src="{{ $existingImage ?? '' }}" alt="Cover preview" class="max-h-56 rounded-lg border border-[#DDD4C6] object-cover">
            @if ($existingImage)
                <label class="inline-flex items-center gap-2 mt-3 text-xs text-[#9F2B1D] cursor-pointer">
                    <input type="checkbox" name="remove_image" value="1" class="rounded border-[#CFC5B4]">
                    <span>Remove current cover image</span>
                </label>
            @endif
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-end gap-3 pt-4 border-t border-[#DDD4C6]">
        <a href="{{ route('dashboard') }}" class="folio-btn px-4 py-2.5 rounded-lg border border-[#DDD4C6] bg-white text-sm font-medium text-[#5F584D] hover:text-[#201E1B]">
            Cancel
        </a>
        <button type="submit" class="folio-btn px-5 py-2.5 rounded-lg bg-[#18362B] text-[#FAF7F2] text-sm font-semibold hover:bg-[#11271F]">
            {{ $submitLabel }}
        </button>
    </div>
</div>
