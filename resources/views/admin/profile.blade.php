@extends('layouts.admin')

@section('title', 'My Profile')

@section('content')
    <div class="max-w-4xl">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="h-32 bg-indigo-600"></div>
            <div class="px-8 pb-8">
                <div class="relative flex justify-between items-end -mt-12 mb-8">
                    <div class="relative">
                        <div class="w-32 h-32 rounded-2xl border-4 border-white bg-gray-100 overflow-hidden shadow-lg">
                            @if($admin->profile_picture)
                                <img src="{{ $admin->profile_picture }}" class="w-full h-full object-cover">
                            @else
                                <div
                                    class="w-full h-full flex items-center justify-center text-gray-400 text-3xl font-black uppercase">
                                    {{ substr($admin->name, 0, 1) }}
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="pb-2">
                        <h2 class="text-2xl font-black text-gray-800">{{ $admin->name }}</h2>
                        <p class="text-xs font-bold text-indigo-600 uppercase tracking-widest">{{ $admin->role->name }}</p>
                    </div>
                </div>

                @if(session('success'))
                    <div class="mb-6 bg-green-50 text-green-700 p-4 rounded-xl border border-green-100 font-bold text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('admin.profile.update') }}" method="POST" enctype="multipart/form-data"
                    class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    @csrf @method('PUT')

                    <div class="space-y-6">
                        <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest border-b pb-2">Basic
                            Information</p>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">Display Name</label>
                            <input type="text" name="name" value="{{ old('name', $admin->name) }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition outline-none shadow-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">Email Address</label>
                            <input type="email" name="email" value="{{ old('email', $admin->email) }}"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition outline-none shadow-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">Profile Picture</label>
                            <input type="file" name="profile_picture_file" accept="image/*"
                                class="w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                        </div>
                    </div>

                    <div class="space-y-6">
                        <p class="text-[10px] font-black uppercase text-gray-400 tracking-widest border-b pb-2">Change
                            Password</p>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">New Password</label>
                            <input type="password" name="password"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition outline-none shadow-sm"
                                placeholder="Leave blank to keep current">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 mb-2">Confirm New Password</label>
                            <input type="password" name="password_confirmation"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-indigo-500 transition outline-none shadow-sm">
                        </div>
                        <div class="pt-4">
                            <button type="submit"
                                class="w-full bg-indigo-600 text-white py-4 rounded-xl font-black uppercase tracking-widest text-xs hover:bg-indigo-700 transition shadow-lg">Save
                                Profile Changes</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection