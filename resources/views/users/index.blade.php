@extends('layouts.authenticated')

@section('content')

<div class="p-6 bg-gray-100 min-h-screen">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Users</h1>
        <a href="{{ route('users.create') }}"
           class="px-4 py-2 bg-[#006000] text-white font-semibold rounded-lg shadow hover:bg-[#005000] transition">
            Add New User
        </a>
    </div>

    {{-- Users Table --}}
    <div class="overflow-x-auto bg-white rounded-2xl shadow-md border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Name
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Email
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Role
                    </th>
                    <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($users as $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                        {{ $user->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                        {{ $user->email }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-gray-800">
                        {{ $user->roles->pluck('name')->join(', ') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center space-x-2">

                        {{-- View --}}
                        <a href="{{ route('users.show', $user->id) }}"
                           class="px-3 py-1 text-sm font-medium text-[#006000] border border-[#006000] rounded hover:bg-[#006000] hover:text-white transition">
                            View
                        </a>

                        @role('Super Admin')
                            {{-- Edit --}}
                            <a href="{{ route('users.edit', $user->id) }}"
                            class="px-3 py-1 text-sm font-medium text-white bg-[#006000] rounded hover:bg-[#005000] transition">
                                Edit
                            </a>

                            {{-- Delete --}}
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this user?')"
                                        class="px-3 py-1 text-sm font-medium text-white bg-red-600 rounded hover:bg-red-700 transition">
                                    Delete
                                </button>
                            </form>
                        @endrole

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                        No users found.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $users->links() }}
    </div>

</div>

@endsection