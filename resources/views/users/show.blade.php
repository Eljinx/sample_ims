@extends('layouts.authenticated')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">View User</h1>
        <a href="{{ route('users') }}"
           class="px-4 py-2 bg-[#006000] text-white font-semibold rounded-lg shadow hover:bg-[#005000] transition">
            Back to Users List
        </a>
    </div>

    {{-- User Info Card --}}
    <div class="bg-white rounded-2xl shadow-md p-8 border-l-8 border-[#006000] max-w-lg">

        <div class="mb-4">
            <h2 class="text-gray-500 font-semibold">Full Name</h2>
            <p class="text-gray-800 text-lg">{{ $user->name }}</p>
        </div>

        <div class="mb-4">
            <h2 class="text-gray-500 font-semibold">Email Address</h2>
            <p class="text-gray-800 text-lg">{{ $user->email }}</p>
        </div>

        <div class="mb-4">
            <h2 class="text-gray-500 font-semibold">Roles</h2>
            <p class="text-gray-800 text-lg">{{ $user->roles->pluck('name')->join(', ') }}</p>
        </div>

        @role('Super Admin')
            {{-- Action Buttons --}}
            <div class="mt-6 flex space-x-3">

                {{-- Edit --}}
                <a href="{{ route('users.edit', $user->id) }}"
                class="px-4 py-2 bg-[#006000] text-white font-semibold rounded-lg shadow hover:bg-[#005000] transition">
                    Edit
                </a>

                {{-- Delete --}}
                <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this user?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white font-semibold rounded-lg shadow hover:bg-red-700 transition">
                        Delete
                    </button>
                </form>

            </div>
        @endrole

    </div>

</div>
@endsection
