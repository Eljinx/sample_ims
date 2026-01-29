@extends('layouts.auth')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">

    <div class="w-full max-w-md bg-white shadow-2xl rounded-2xl p-10 border-t-8" style="border-color:#006000;">
        
        <h2 class="text-3xl font-extrabold text-center mb-2" style="color:#006000;">
            Create Account
        </h2>

        <p class="text-center text-gray-600 mb-8">
            Sign up to get started
        </p>

        <form method="POST" action="{{ route('register') }}">
            @csrf

            {{-- Name --}}
            <div class="relative mb-7">
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    placeholder=" "
                    class="peer w-full px-4 pt-5 pb-2 bg-gray-50 border border-gray-300 rounded-xl shadow-inner
                           focus:outline-none focus:ring-2 focus:border-transparent
                           @error('name') border-red-500 @enderror"
                    style="focus-ring-color:#006000;"
                >

                <label
                    for="name"
                    class="absolute left-4 top-3 text-gray-500 text-sm transition-all
                           peer-placeholder-shown:top-4 peer-placeholder-shown:text-base
                           peer-placeholder-shown:text-gray-400
                           peer-focus:top-2 peer-focus:text-sm peer-focus:font-semibold"
                    style="peer-focus-color:#006000;"
                >
                    Full Name
                </label>

                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="relative mb-7">
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder=" "
                    class="peer w-full px-4 pt-5 pb-2 bg-gray-50 border border-gray-300 rounded-xl shadow-inner
                           focus:outline-none focus:ring-2 focus:border-transparent
                           @error('email') border-red-500 @enderror"
                    style="focus-ring-color:#006000;"
                >

                <label
                    for="email"
                    class="absolute left-4 top-3 text-gray-500 text-sm transition-all
                           peer-placeholder-shown:top-4 peer-placeholder-shown:text-base
                           peer-placeholder-shown:text-gray-400
                           peer-focus:top-2 peer-focus:text-sm peer-focus:font-semibold"
                    style="peer-focus-color:#006000;"
                >
                    Email Address
                </label>

                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="relative mb-7">
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    placeholder=" "
                    class="peer w-full px-4 pt-5 pb-2 bg-gray-50 border border-gray-300 rounded-xl shadow-inner
                           focus:outline-none focus:ring-2 focus:border-transparent
                           @error('password') border-red-500 @enderror"
                    style="focus-ring-color:#006000;"
                >

                <label
                    for="password"
                    class="absolute left-4 top-3 text-gray-500 text-sm transition-all
                           peer-placeholder-shown:top-4 peer-placeholder-shown:text-base
                           peer-placeholder-shown:text-gray-400
                           peer-focus:top-2 peer-focus:text-sm peer-focus:font-semibold"
                    style="peer-focus-color:#006000;"
                >
                    Password
                </label>

                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Confirm Password --}}
            <div class="relative mb-8">
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    placeholder=" "
                    class="peer w-full px-4 pt-5 pb-2 bg-gray-50 border border-gray-300 rounded-xl shadow-inner
                           focus:outline-none focus:ring-2 focus:border-transparent"
                    style="focus-ring-color:#006000;"
                >

                <label
                    for="password_confirmation"
                    class="absolute left-4 top-3 text-gray-500 text-sm transition-all
                           peer-placeholder-shown:top-4 peer-placeholder-shown:text-base
                           peer-placeholder-shown:text-gray-400
                           peer-focus:top-2 peer-focus:text-sm peer-focus:font-semibold"
                    style="peer-focus-color:#006000;"
                >
                    Confirm Password
                </label>
            </div>

            {{-- Register Button --}}
            <button
                type="submit"
                class="w-full py-3 text-white font-semibold rounded-xl shadow-lg transition transform hover:scale-[1.02] hover:shadow-xl"
                style="background-color:#006000;"
            >
                Create Account
            </button>

            {{-- Login Link --}}
            <p class="text-center text-sm text-gray-600 mt-6">
                Already have an account?
                <a href="{{ route('login') }}" class="font-medium hover:underline" style="color:#006000;">
                    Login
                </a>
            </p>

        </form>
    </div>

</div>
@endsection
