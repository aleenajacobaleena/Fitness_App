@extends('layouts.app')

@section('content')    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Profile
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-900 text-white overflow-hidden shadow-sm sm:rounded-3xl p-6 border border-slate-700">
                @if(session('status') === 'profile-updated')
                    <div class="mb-4 rounded-md bg-emerald-500/10 border border-emerald-400/30 p-4 text-sm text-emerald-200">
                        Profile updated successfully.
                    </div>
                @endif

                @if(session('status') === 'password-updated')
                    <div class="mb-4 rounded-md bg-emerald-500/10 border border-emerald-400/30 p-4 text-sm text-emerald-200">
                        Password updated successfully.
                    </div>
                @endif

                <div class="grid gap-8 lg:grid-cols-2">
                    <div>
                        <h3 class="text-lg font-semibold text-white">Admin Account</h3>
                        <p class="mt-2 text-sm text-slate-400">Update your admin account details.</p>

                        <form method="POST" action="{{ route('admin.profile.update') }}" class="mt-6">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-slate-300">Username</label>
                                <input name="name" type="text" value="{{ old('name', $user->name) }}" required class="mt-1 block w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white shadow-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/20" />
                                @error('name')
                                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-slate-300">Email</label>
                                <input name="email" type="email" value="{{ old('email', $user->email) }}" required class="mt-1 block w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white shadow-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/20" />
                                @error('email')
                                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>


                            <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-red-600 text-white rounded-xl shadow-lg shadow-red-500/20 transition hover:bg-red-700">
                                Save
                            </button>
                        </form>
                    </div>

                    <div>
                        <h3 class="text-lg font-semibold text-white">Update Password</h3>
                        <p class="mt-2 text-sm text-slate-400">Ensure your account is using a long, random password to stay secure.</p>

                        <form method="POST" action="{{ route('admin.profile.updatePassword') }}" class="mt-6">
                            @csrf
                            @method('PUT')

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-slate-300">Current Password</label>
                                <input name="current_password" type="password" required class="mt-1 block w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white shadow-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/20" />
                                @error('current_password')
                                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-slate-300">New Password</label>
                                <input name="password" type="password" required class="mt-1 block w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white shadow-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/20" />
                                @error('password')
                                    <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-medium text-slate-300">Confirm Password</label>
                                <input name="password_confirmation" type="password" required class="mt-1 block w-full rounded-xl border border-slate-700 bg-slate-800 px-4 py-3 text-white shadow-sm outline-none focus:border-red-500 focus:ring-2 focus:ring-red-500/20" />
                            </div>

                            <button type="submit" class="inline-flex items-center px-5 py-2.5 bg-red-600 text-white rounded-xl shadow-lg shadow-red-500/20 transition hover:bg-red-700">
                                Save
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
