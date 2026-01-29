@extends('layouts.authenticated')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Create New User</h1>
        <a href="{{ route('users') }}"
           class="px-4 py-2 bg-[#006000] text-white font-semibold rounded-lg shadow hover:bg-[#005000] transition">
            Back to Users List
        </a>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl shadow-md p-8 border-l-8 border-[#006000] max-w-lg">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf

            {{-- Name --}}
            <div class="relative mb-6">
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder=" "
                    class="peer w-full px-4 pt-5 pb-2 bg-gray-50 border border-gray-300 rounded-xl shadow-inner
                           focus:outline-none focus:ring-2 focus:border-transparent @error('name') border-red-500 @enderror"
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
            <div class="relative mb-6">
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    placeholder=" "
                    class="peer w-full px-4 pt-5 pb-2 bg-gray-50 border border-gray-300 rounded-xl shadow-inner
                           focus:outline-none focus:ring-2 focus:border-transparent @error('email') border-red-500 @enderror"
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
                    class="peer w-full px-4 pt-5 pb-2 bg-gray-50 border border-gray-300 rounded-xl shadow-inner
                           focus:outline-none focus:ring-2 focus:border-transparent @error('password') border-red-500 @enderror"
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
            <div class="relative mb-6">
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

            {{-- Role Selection --}}
            <div class="relative mb-6">
                <label for="role" class="block text-gray-700 font-semibold mb-2">
                    Assign Role
                </label>
                <select
                    id="role"
                    name="role"
                    
                    class="w-full px-4 py-2 bg-gray-50 border border-gray-300 rounded-xl shadow-inner focus:outline-none focus:ring-2 focus:ring-[#006000] focus:border-transparent"
                >
                    <option value="">-- Select Role --</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role') == $role->id ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                    @endforeach
                </select>
                @error('role')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <button type="submit"
                    class="w-full py-3 bg-[#006000] text-white font-semibold rounded-xl shadow hover:bg-[#005000] transition">
                Create User
            </button>

        </form>
    </div>

</div>
@endsection
