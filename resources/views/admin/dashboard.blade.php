@extends('layouts.admin')

@section('title', 'Dashboard Overview')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Stat Cards -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
            <div class="p-3 bg-blue-50 text-blue-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4.354a4 4 0 110 11.292m0-11.292a4 4 0 00-4.75 4.75M12 4.354a4.354 4.354 0 004.75 4.75M12 4.354v11.292m0-11.292a4 4 0 014.75 4.75m-4.75 4.75c3.5 0 6.5 2.5 6.5 6.5H5.5c0-4 3-6.5 6.5-6.5z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Total Users</p>
                <h3 class="text-2xl font-black text-gray-800">{{ $stats['users'] }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
            <div class="p-3 bg-green-50 text-green-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Active Offers</p>
                <h3 class="text-2xl font-black text-gray-800">{{ $stats['offers'] }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
            <div class="p-3 bg-purple-50 text-purple-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10l-2 2V5a2 2 0 012-2h6a2 2 0 012 2v14l-2 2M9 19h6" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">Companies</p>
                <h3 class="text-2xl font-black text-gray-800">{{ $stats['companies'] }}</h3>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center space-x-4">
            <div class="p-3 bg-orange-50 text-orange-600 rounded-xl">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                </svg>
            </div>
            <div>
                <p class="text-xs text-gray-500 font-bold uppercase tracking-wider">System Cards</p>
                <h3 class="text-2xl font-black text-gray-800">{{ $stats['cards'] }}</h3>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Recent Users -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-50 flex justify-between items-center">
                <h3 class="font-bold text-gray-800 uppercase text-xs tracking-widest">Recent Joins</h3>
                <a href="{{ route('admin.users.index') }}"
                    class="text-indigo-600 text-[10px] font-black uppercase hover:underline">View All</a>
            </div>
            <div class="divide-y divide-gray-50">
                @foreach(\App\Models\User::latest()->take(5)->get() as $u)
                    <div class="px-6 py-4 flex justify-between items-center hover:bg-gray-50 transition">
                        <div class="flex items-center space-x-3">
                            <div
                                class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center font-bold text-xs">
                                {{ substr($u->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="text-sm font-bold text-gray-800 leading-tight">{{ $u->name }}</p>
                                <p class="text-[10px] text-gray-500">{{ $u->email }}</p>
                            </div>
                        </div>
                        <span
                            class="text-[10px] bg-gray-100 text-gray-500 px-2 py-0.5 rounded font-bold uppercase">{{ $u->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="space-y-6">
            <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                <h3 class="font-bold text-gray-800 uppercase text-xs tracking-widest mb-4">Quick Actions</h3>
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ route('admin.offers.create') }}"
                        class="p-4 bg-indigo-600 text-white rounded-xl text-center hover:bg-indigo-700 transition shadow-sm">
                        <p class="text-sm font-bold">+ New Offer</p>
                    </a>
                    <a href="{{ route('admin.companies.create') }}"
                        class="p-4 bg-white border border-gray-200 text-gray-700 rounded-xl text-center hover:border-indigo-600 hover:text-indigo-600 transition">
                        <p class="text-sm font-bold">+ Add Merchant</p>
                    </a>
                    <a href="{{ route('admin.home-sections.index') }}"
                        class="p-4 bg-white border border-gray-200 text-gray-700 rounded-xl text-center hover:border-indigo-600 hover:text-indigo-600 transition">
                        <p class="text-sm font-bold">Configure Home</p>
                    </a>
                    <a href="{{ route('admin.config.index') }}"
                        class="p-4 bg-white border border-gray-200 text-gray-700 rounded-xl text-center hover:border-indigo-600 hover:text-indigo-600 transition">
                        <p class="text-sm font-bold">App Settings</p>
                    </a>
                </div>
            </div>

            <div class="bg-indigo-900 text-white p-6 rounded-2xl shadow-lg relative overflow-hidden">
                <div class="relative z-10">
                    <h3 class="text-lg font-bold mb-1">Welcome back, {{ Auth::guard('admin')->user()->name }}!</h3>
                    <p class="text-indigo-200 text-xs mb-4">You have full control over the platform's content and
                        configurations.</p>
                    <div class="flex items-center space-x-2">
                        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-green-400">System Online &
                            Healthy</span>
                    </div>
                </div>
                <div class="absolute -right-4 -bottom-4 opacity-10">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
@endsection