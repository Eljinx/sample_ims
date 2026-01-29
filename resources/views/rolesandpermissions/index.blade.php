@extends('layouts.authenticated')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Roles</h1>

        <a href="{{ route('rolesandpermissions.create') }}"
           class="px-4 py-2 bg-[#006000] text-white font-semibold rounded-lg shadow hover:bg-[#005000] transition">
            Add New Role
        </a>
    </div>

    {{-- Roles Table --}}
    <div class="bg-white rounded-2xl shadow-md overflow-hidden border-l-8 border-[#006000]">

        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4 text-left">Role Name</th>
                    <th class="px-6 py-4 text-left">Permissions</th>
                    <th class="px-6 py-4 text-left">Assigned Users</th>
                    <th class="px-6 py-4 text-right">Actions</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse ($roles as $role)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-semibold text-gray-800">
                            {{ $role->name }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            {{-- {{ $role->permissions->pluck('name')->join(', ') ?: '—' }} --}}
                            <span class="inline-flex items-center rounded-md bg-[#006000]/10 px-2 py-1 text-xs font-medium text-[#006000] inset-ring inset-ring-[#006000]/20">
                                {{ $role->getAllPermissions()->count() }}
                            </span>
                        </td>

                       <td class="px-6 py-4 text-gray-600">
                            <span
                                class="inline-flex items-center rounded-md bg-[#006000]/10 px-2 py-1 text-xs font-medium text-[#006000] inset-ring inset-ring-[#006000]/20">
                                {{ $role->users->count() }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="{{ route('rolesandpermissions.show', $role->id) }}"
                               class="px-3 py-1 text-sm border rounded-md hover:bg-gray-100">
                                View
                            </a>

                            <a href="{{ route('rolesandpermissions.edit', $role->id) }}"
                               class="px-3 py-1 text-sm bg-[#006000] text-white rounded-md hover:bg-[#005000]">
                                Edit
                            </a>

                            <form action="{{ route('rolesandpermissions.destroy', $role->id) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Delete this role?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-3 py-1 text-sm bg-red-600 text-white rounded-md hover:bg-red-700">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-6 text-center text-gray-500">
                            No roles found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>
@endsection
