@extends('layouts.app')

@section('content')
<div class="py-10">
    <div class="max-w-3xl mx-auto space-y-8">

        <!-- Update Profile Information -->
        <div class="p-8 bg-gradient-to-br from-red-700 via-red-600 to-red-500 text-white shadow-2xl rounded-2xl border-2 border-red-800/80 backdrop-blur-lg">
            <h2 class="text-2xl font-extrabold mb-5 tracking-wide text-yellow-200 flex items-center gap-2">
                <svg class="w-6 h-6 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A13.937 13.937 0 0112 15c2.485 0 4.797.755 6.879 2.047M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                Update Profile
            </h2>
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- Update Password -->
        <div class="p-8 bg-gradient-to-br from-red-800 via-red-600 to-red-400 text-white shadow-2xl rounded-2xl border-2 border-yellow-400/60 backdrop-blur-lg">
            <h2 class="text-2xl font-extrabold mb-5 tracking-wide text-yellow-200 flex items-center gap-2">
                <svg class="w-6 h-6 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c1.104 0 2-.896 2-2V7a2 2 0 10-4 0v2c0 1.104.896 2 2 2zm6 2v5a2 2 0 01-2 2H8a2 2 0 01-2-2v-5m12 0V9a6 6 0 10-12 0v4" />
                </svg>
                Update Password
            </h2>
            @include('profile.partials.update-password-form')
        </div>

        <!-- Delete Account -->
        <div class="p-8 bg-gradient-to-br from-red-900 via-red-700 to-red-600 text-white shadow-2xl rounded-2xl border-2 border-red-900/90 backdrop-blur-lg">
            <h2 class="text-2xl font-extrabold mb-5 tracking-wide text-yellow-200 flex items-center gap-2">
                <svg class="w-6 h-6 text-yellow-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Delete Account
            </h2>
            @include('profile.partials.delete-user-form')
        </div>

    </div>
</div>
@endsection
