@extends('layouts.authenticated')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">View Role</h1>

        <a href="{{ route('rolesandpermissions') }}"
           class="px-4 py-2 bg-[#006000] text-white font-semibold rounded-lg shadow hover:bg-[#005000] transition">
            Back to Roles List
        </a>
    </div>

    {{-- Role Card --}}
    <div class="bg-white rounded-2xl shadow-md p-8 border-l-8 border-[#006000] max-w-2xl">

        {{-- Role Name --}}
        <div class="mb-4">
            <h2 class="text-gray-500 font-semibold">Role Name</h2>
            <p class="text-gray-800 text-lg">{{ $role->name }}</p>
        </div>

        {{-- Permissions --}}
        <div class="mb-4">
            <h2 class="text-gray-500 font-semibold mb-2">Permissions</h2>

            @if($role->permissions->count())
                <div class="flex flex-wrap gap-2">
                    @foreach($role->permissions as $permission)
                        <span class="inline-flex items-center rounded-md bg-[#006000]/10 px-2 py-1 text-xs font-medium text-[#006000]">
                            {{ $permission->name }}
                        </span>
                    @endforeach
                </div>
            @else
                <p class="text-gray-600">No permissions assigned.</p>
            @endif
        </div>

        {{-- Assigned Users --}}
        <div class="mb-4">
            <h2 class="text-gray-500 font-semibold mb-2">Assigned Users</h2>

            @if($role->users->count())
                <ul class="list-disc list-inside text-gray-800">
                    @foreach($role->users as $user)
                        <li>{{ $user->name }} ({{ $user->email }})</li>
                    @endforeach
                </ul>
            @else
                <p class="text-gray-600">No users assigned to this role.</p>
            @endif
        </div>

        {{-- Actions --}}
        <div class="flex justify-end space-x-3 pt-4">
            <a href="{{ route('rolesandpermissions.edit', $role->id) }}"
               class="px-5 py-2 bg-[#006000] text-white font-semibold rounded-lg shadow hover:bg-[#005000] transition">
                Edit Role
            </a>
        </div>

    </div>

</div>
@endsection
