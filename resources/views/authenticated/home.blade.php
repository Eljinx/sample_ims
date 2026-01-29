@extends('layouts.authenticated')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">

    {{-- Welcome Banner --}}
    <div class="bg-white rounded-2xl shadow-md p-6 mb-6 border-l-8 border-[#006000]">
        <h1 class="text-2xl font-bold text-gray-800">
            Welcome, {{ Auth::user()->name }}!
        </h1>
        <p class="text-gray-600 mt-1">
            You are logged in. Use the sidebar to navigate through the system.
        </p>
    </div>

    {{-- Dashboard Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        {{-- Users Card --}}
        <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-[#006000] hover:shadow-xl transition">
            <h2 class="text-lg font-semibold text-gray-800 mb-2">Users</h2>
            <p class="text-gray-600 text-sm">Manage system users and accounts.</p>
            <a href="{{ route('users') }}" class="text-sm mt-3 inline-block text-[#006000] hover:underline">
                View Users →
            </a>
        </div>

        {{-- Roles & Permissions Card --}}
        <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-[#006000] hover:shadow-xl transition">
            <h2 class="text-lg font-semibold text-gray-800 mb-2">Roles & Permissions</h2>
            <p class="text-gray-600 text-sm">Define roles and assign permissions to users.</p>
            <a href="{{ route('rolesandpermissions') }}" class="text-sm mt-3 inline-block text-[#006000] hover:underline">
                Manage Roles →
            </a>
        </div>

        {{-- Home / Dashboard Card --}}
        <div class="bg-white rounded-2xl shadow-md p-6 border-l-4 border-[#006000] hover:shadow-xl transition">
            <h2 class="text-lg font-semibold text-gray-800 mb-2">Dashboard</h2>
            <p class="text-gray-600 text-sm">Overview of system activity and statistics.</p>
            <a href="{{ route('home') }}" class="text-sm mt-3 inline-block text-[#006000] hover:underline">
                Go to Dashboard →
            </a>
        </div>

    </div>

</div>
@endsection