@extends('layouts.app')

@section('title', 'Edit Article')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="pb-5 mb-8 border-b-2 border-[#18362B]">
            <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-[#18362B]">Edit article</h1>
            <p class="text-sm text-[#5F584D] mt-1.5">Update your essay, change section, or switch between draft and published.</p>
        </div>

        <form method="POST" action="{{ route('posts.update', $post) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('posts._form', ['post' => $post, 'submitLabel' => 'Save changes'])
        </form>
    </div>
@endsection
