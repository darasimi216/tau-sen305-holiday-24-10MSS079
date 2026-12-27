@extends('layouts.app')

@section('title', 'Write Article')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="pb-5 mb-8 border-b-2 border-[#18362B]">
            <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-[#18362B]">Write a new article</h1>
            <p class="text-sm text-[#5F584D] mt-1.5">Publish immediately to Campus Folio or save a private draft.</p>
        </div>

        <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
            @csrf
            @include('posts._form', ['submitLabel' => 'Save article'])
        </form>
    </div>
@endsection
