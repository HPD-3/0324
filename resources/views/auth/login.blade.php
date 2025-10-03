<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bold Red</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-red-900 via-red-700 to-red-500 flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-white/20 backdrop-blur-md rounded-3xl shadow-2xl p-8 border border-red-400">
        <h1 class="text-3xl font-extrabold text-red-700 text-center mb-6 animate-pulse drop-shadow-lg">
            Login
        </h1>

        @if(session('status'))
            <div class="mb-4 p-3 bg-green-500/70 text-white rounded-lg text-center">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="block mb-1 font-semibold text-red-700">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-4 py-2 rounded-xl bg-white/60 border border-red-300 text-gray-900 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none" />
                @error('email')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block mb-1 font-semibold text-red-700">Password</label>
                <input type="password" name="password" id="password" required
                       class="w-full px-4 py-2 rounded-xl bg-white/60 border border-red-300 text-gray-900 focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none" />
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-red-300 text-red-600 shadow-sm focus:ring-red-500">
                <label for="remember_me" class="ml-2 text-sm text-red-700">Remember me</label>
            </div>

            <!-- Forgot Password -->
            @if (Route::has('password.request'))
                <div class="text-right">
                    <a href="{{ route('password.request') }}" class="text-sm text-red-700 hover:text-red-900 underline">
                        Forgot your password?
                    </a>
                </div>
            @endif

            <!-- Submit Button -->
            <div class="flex justify-center mt-4">
                <button type="submit" 
                        class="px-6 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold shadow-lg transition">
                    Log In
                </button>
            </div>
        </form>
    </div>

</body>
</html>
