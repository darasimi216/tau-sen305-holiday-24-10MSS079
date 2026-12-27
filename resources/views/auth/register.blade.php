@extends('layouts.app')

@section('title', 'Create Account')

@section('content')
    <div class="max-w-md mx-auto my-6">
        <div class="rounded-xl border border-[#DDD4C6] bg-white p-6 sm:p-8">
            <h1 class="font-editorial text-3xl font-bold text-[#18362B]">Create an account</h1>
            <p class="text-sm text-[#5F584D] mt-1.5">Publish articles, save drafts, and comment on Campus Folio.</p>

            <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-[#18362B] mb-1.5">Full name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        class="w-full px-3.5 py-2.5 rounded-lg bg-[#FAF7F2] border border-[#CFC5B4] text-sm text-[#201E1B]"
                    >
                    @error('name')
                        <p class="text-xs text-[#B42318] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-[#18362B] mb-1.5">Email address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full px-3.5 py-2.5 rounded-lg bg-[#FAF7F2] border border-[#CFC5B4] text-sm text-[#201E1B]"
                    >
                    @error('email')
                        <p class="text-xs text-[#B42318] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-[#18362B] mb-1.5">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        class="w-full px-3.5 py-2.5 rounded-lg bg-[#FAF7F2] border border-[#CFC5B4] text-sm text-[#201E1B]"
                    >
                    @error('password')
                        <p class="text-xs text-[#B42318] mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-[#18362B] mb-1.5">Confirm password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full px-3.5 py-2.5 rounded-lg bg-[#FAF7F2] border border-[#CFC5B4] text-sm text-[#201E1B]"
                    >
                </div>

                <button type="submit" class="folio-btn w-full py-2.5 rounded-lg bg-[#18362B] text-[#FAF7F2] text-sm font-semibold hover:bg-[#11271F]">
                    Join Campus Folio
                </button>
            </form>

            <p class="mt-6 pt-5 border-t border-[#DDD4C6] text-xs text-[#5F584D]">
                Already have an account?
                <a href="{{ route('login') }}" class="text-[#C4572F] font-semibold hover:underline">Sign in</a>
            </p>
        </div>
    </div>
@endsection
