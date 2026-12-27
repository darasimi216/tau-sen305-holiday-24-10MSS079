@extends('layouts.app')

@section('title', 'Sign In')

@section('content')
    <div class="max-w-md mx-auto my-6">
        <div class="rounded-xl border border-[#DDD4C6] bg-white p-6 sm:p-8">
            <h1 class="font-editorial text-3xl font-bold text-[#18362B]">Sign in</h1>
            <p class="text-sm text-[#5F584D] mt-1.5">Access your writing desk and join article discussions.</p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-semibold text-[#18362B] mb-1.5">Email address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="dara.ojo@tau.edu.ng"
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

                <label class="inline-flex items-center gap-2 text-sm text-[#5F584D] cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-[#CFC5B4]">
                    <span>Keep me signed in</span>
                </label>

                <button type="submit" class="folio-btn w-full py-2.5 rounded-lg bg-[#18362B] text-[#FAF7F2] text-sm font-semibold hover:bg-[#11271F]">
                    Sign in
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-[#DDD4C6] text-xs text-[#5F584D] space-y-1">
                <p class="font-mono">Demo account: dara.ojo@tau.edu.ng / password123</p>
                <p>
                    New here?
                    <a href="{{ route('register') }}" class="text-[#C4572F] font-semibold hover:underline">Create an account</a>
                </p>
            </div>
        </div>
    </div>
@endsection
