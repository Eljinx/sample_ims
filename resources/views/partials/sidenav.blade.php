<aside class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200">

    {{-- App Name --}}
    <div class="h-16 flex items-center px-6 border-b border-gray-200">
        <span class="text-lg font-semibold text-gray-800">
            {{ config('app.name') }} {{ auth()->user()->getRoleNames()->first() }}
        </span>
    </div>

    {{-- Navigation --}}
    <nav class="px-4 py-6 space-y-1">

        {{-- Home --}}
        <a href="{{ route('home') }}"
           class="block px-4 py-2 rounded-lg text-sm transition
           {{ request()->routeIs('home') 
                ? 'font-semibold bg-green-50 text-[#006000]' 
                : 'text-gray-700 hover:bg-gray-100' }}">
            Home
        </a>

        {{-- User --}}
        <a href="{{ route('users') }}"
           class="block px-4 py-2 rounded-lg text-sm transition
           {{ request()->routeIs('users') 
                ? 'font-semibold bg-green-50 text-[#006000]' 
                : 'text-gray-700 hover:bg-gray-100' }}">
            User
        </a>
        @role('Super Admin')
            {{-- Roles & Permissions --}}
            <a href="{{ route('rolesandpermissions') }}"
            class="block px-4 py-2 rounded-lg text-sm transition
            {{ request()->routeIs('rolesandpermissions') 
                    ? 'font-semibold bg-green-50 text-[#006000]' 
                    : 'text-gray-700 hover:bg-gray-100' }}">
                Roles & Permissions
            </a>
        @endrole
    </nav>

    {{-- Logout --}}
    <div class="absolute bottom-0 w-full px-4 py-4 border-t border-gray-200">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button
                type="submit"
                class="w-full px-4 py-2 text-sm font-medium text-white rounded-lg transition"
                style="background-color:#006000;"
            >
                Logout
            </button>
        </form>
    </div>

</aside>
