@extends('layouts.auth')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-100 px-4">

    <div class="w-full max-w-md bg-white shadow-2xl rounded-2xl p-10 border-t-8" style="border-color: #006000;">
        
        <h2 class="text-3xl font-extrabold text-center mb-6" style="color: #006000;">
            {{ __('Welcome Back') }}
        </h2>

        <p class="text-center text-gray-600 mb-8">
            Sign in to continue
        </p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="relative mb-7">
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder=" "
                    class="peer w-full px-4 pt-5 pb-2 text-gray-900 bg-gray-50 border border-gray-300 rounded-xl shadow-inner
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
            <div class="relative mb-6">
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    placeholder=" "
                    class="peer w-full px-4 pt-5 pb-2 text-gray-900 bg-gray-50 border border-gray-300 rounded-xl shadow-inner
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


            {{-- Remember --}}
            <div class="flex items-center mb-6">
                <input 
                    id="remember" 
                    type="checkbox" 
                    name="remember"
                    class="h-4 w-4 rounded border-gray-300 text-green-600 focus:ring-green-700"
                    {{ old('remember') ? 'checked' : '' }}
                >

                <label for="remember" class="ml-2 text-gray-700 text-sm">
                    {{ __('Remember Me') }}
                </label>
            </div>

            {{-- Login Button --}}
            <button 
                type="submit" 
                class="w-full py-3 px-4 text-white font-semibold rounded-lg shadow-md transform transition hover:scale-105 hover:shadow-xl"
                style="background-color: #006000;"
            >
                {{ __('Login') }}
            </button>

            {{-- Forgot Password --}}
            {{-- @if (Route::has('password.request'))
                <div class="text-center mt-5">
                    <a 
                        class="text-sm font-medium hover:underline"
                        style="color: #006000;"
                        href="{{ route('password.request') }}"
                    >
                        {{ __('Forgot Your Password?') }}
                    </a>
                </div>
            @endif --}}

           <div class="text-center mt-5">
                <a 
                    class="text-sm font-medium hover:underline"
                    style="color: #006000;"
                    href="{{ route('register') }}"
                >
                    {{ __('Don`t have an account? Click here') }}
                </a>
            </div>
        </form>
    </div>

</div>
@endsection
