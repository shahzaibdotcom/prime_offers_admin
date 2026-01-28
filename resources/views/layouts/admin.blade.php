<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Discount Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white shadow-md">
            <div class="p-6 border-b text-center">
                <h1 class="text-2xl font-bold text-indigo-600">AdminPanel</h1>
                <p class="text-xs text-gray-500 mt-1">Discount Platform</p>
            </div>
            <nav class="mt-6 px-4 space-y-1">
                @php $user = Auth::guard('admin')->user(); @endphp

                <p class="px-2 mb-2 text-[10px] font-black uppercase text-gray-400 tracking-widest">Main Menu</p>
                <a href="{{ route('admin.dashboard') }}"
                    class="block px-4 py-2 text-sm {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                    Dashboard
                </a>

                @if($user->hasPermission('manage-offers'))
                    <a href="{{ route('admin.offers.index') }}"
                        class="block px-4 py-2 text-sm {{ request()->routeIs('admin.offers.*') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                        Offers
                    </a>
                @endif

                @if($user->hasPermission('manage-companies'))
                    <a href="{{ route('admin.companies.index') }}"
                        class="block px-4 py-2 text-sm {{ request()->routeIs('admin.companies.*') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                        Merchants
                    </a>
                    <a href="{{ route('admin.branches.index') }}"
                        class="block px-4 py-2 text-sm {{ request()->routeIs('admin.branches.*') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                        Branches
                    </a>
                @endif

                @if($user->hasPermission('manage-categories'))
                    <a href="{{ route('admin.categories.index') }}"
                        class="block px-4 py-2 text-sm {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                        Categories
                    </a>
                @endif

                <p class="px-2 mt-8 mb-2 text-[10px] font-black uppercase text-gray-400 tracking-widest">System Config
                </p>

                @if($user->hasPermission('manage-banks'))
                    <a href="{{ route('admin.banks.index') }}"
                        class="block px-4 py-2 text-sm {{ request()->routeIs('admin.banks.*') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                        Banks
                    </a>
                @endif

                @if($user->hasPermission('manage-cards'))
                    <a href="{{ route('admin.cards.index') }}"
                        class="block px-4 py-2 text-sm {{ request()->routeIs('admin.cards.*') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                        Cards
                    </a>
                @endif

                @if($user->hasPermission('manage-home-sections'))
                    <a href="{{ route('admin.home-sections.index') }}"
                        class="block px-4 py-2 text-sm {{ request()->routeIs('admin.home-sections.*') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                        Home Designer
                    </a>
                @endif

                @if($user->hasPermission('manage-config'))
                    <a href="{{ route('admin.config.index') }}"
                        class="block px-4 py-2 text-sm {{ request()->routeIs('admin.config.*') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                        App Settings
                    </a>
                @endif

                <p class="px-2 mt-8 mb-2 text-[10px] font-black uppercase text-gray-400 tracking-widest">Management</p>

                @if($user->hasPermission('manage-users'))
                    <a href="{{ route('admin.users.index') }}"
                        class="block px-4 py-2 text-sm {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                        App Users
                    </a>
                @endif

                @if($user->hasPermission('manage-admins'))
                    <a href="{{ route('admin.admins.index') }}"
                        class="block px-4 py-2 text-sm {{ request()->routeIs('admin.admins.*') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                        Admin Team
                    </a>
                @endif

                @if($user->hasPermission('manage-roles'))
                    <a href="{{ route('admin.roles.index') }}"
                        class="block px-4 py-2 text-sm {{ request()->routeIs('admin.roles.*') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                        Roles
                    </a>
                @endif

                @if($user->hasPermission('manage-permissions'))
                    <a href="{{ route('admin.permissions.index') }}"
                        class="block px-4 py-2 text-sm {{ request()->routeIs('admin.permissions.*') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                        Permissions
                    </a>
                @endif

                @if($user->hasPermission('manage-locations'))
                    <a href="{{ route('admin.locations.index') }}"
                        class="block px-4 py-2 text-sm {{ request()->routeIs('admin.locations.*') ? 'bg-indigo-600 text-white rounded-lg shadow-sm font-bold' : 'text-gray-600 hover:bg-gray-100 rounded-lg hover:text-indigo-600' }}">
                        Locations
                    </a>
                @endif

                <form method="POST" action="{{ route('admin.logout') }}" class="mt-12 px-6">
                    @csrf
                    <button type="submit"
                        class="w-full bg-red-50 text-red-600 py-2 rounded hover:bg-red-100 font-medium transition duration-200">Logout</button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <header class="bg-white shadow-sm sticky top-0 z-10">
                <div class="px-8 py-4 flex justify-between items-center">
                    <h2 class="text-xl font-semibold text-gray-800">@yield('title')</h2>
                    <a href="{{ route('admin.profile.edit') }}"
                        class="flex items-center space-x-4 hover:opacity-80 transition group">
                        <div class="text-right">
                            <p
                                class="text-sm font-bold text-gray-800 leading-none group-hover:text-indigo-600 transition">
                                {{ $user->name }}
                            </p>
                            <p class="text-xs text-gray-500 mt-1 capitalize">
                                {{ str_replace('-', ' ', $user->role->slug ?? 'No Role') }}
                            </p>
                        </div>
                        <div
                            class="h-10 w-10 rounded-xl bg-indigo-100 border-2 border-indigo-200 flex items-center justify-center text-indigo-600 font-bold overflow-hidden shadow-sm">
                            @if($user->profile_picture)
                                <img src="{{ $user->profile_picture }}" class="w-full h-full object-cover">
                            @else
                                {{ substr($user->name ?? 'A', 0, 1) }}
                            @endif
                        </div>
                    </a>
                </div>
            </header>

            <div class="p-8">
                @if(session('success'))
                    <div class="mb-6 bg-green-100 border-l-4 border-green-500 text-green-700 p-4 shadow-sm rounded-r"
                        role="alert">
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 shadow-sm rounded-r"
                        role="alert">
                        <p>{{ session('error') }}</p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 shadow-sm rounded-r">
                        <ul class="list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>

</html>