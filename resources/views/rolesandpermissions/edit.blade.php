@extends('layouts.authenticated')

@section('content')
<div class="p-6 bg-gray-100 min-h-screen">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Edit Role</h1>

        <a href="{{ route('rolesandpermissions') }}"
           class="px-4 py-2 bg-[#006000] text-white font-semibold rounded-lg shadow hover:bg-[#005000] transition">
            Back to Roles List
        </a>
    </div>

    {{-- Form Card --}}
    <div class="bg-white rounded-2xl shadow-md p-8 border-l-8 border-[#006000] max-w-2xl">

        <form action="{{ route('rolesandpermissions.update', $role->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Role Name --}}
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">
                    Role Name
                </label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name', $role->name) }}"
                    required
                    class="w-full px-4 py-3 border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#006000] focus:border-[#006000]"
                >
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Permissions --}}
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-3">
                    Assign Permissions
                </label>

                <div class="space-y-4">
                    <div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                            @foreach($permissions as $permission)
                                <label class="flex items-center space-x-2 p-2 border rounded-lg hover:bg-gray-50">
                                    <input
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->name }}"
                                        class="w-4 h-4 text-[#006000] focus:ring-[#006000]"
                                        {{ $role->permissions->contains('name', $permission->name) ? 'checked' : '' }}
                                    >
                                    <span class="text-gray-700 text-sm">{{ $permission->name }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                @error('permissions')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- Actions --}}
            <div class="flex justify-end space-x-3 pt-4">
                <a href="{{ route('rolesandpermissions.show', $role->id) }}"
                   class="px-5 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition">
                    Cancel
                </a>

                <button type="submit"
                        class="px-5 py-2 bg-[#006000] text-white font-semibold rounded-lg shadow hover:bg-[#005000] transition">
                    Update Role
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
