<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass {
            background: rgba(30, 30, 30, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="bg-[#1b1b18] text-[#eeeeec] min-h-screen flex flex-col p-4">
    <div class="flex-1 flex items-center justify-center">
        <div class="w-full max-w-md">
            <!-- Logo/Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-[#f53003] rounded-2xl mb-4 shadow-lg shadow-[#f53003]/20">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                    </svg>
                </div>
                <h1 class="text-3xl font-bold tracking-tight text-white mb-2">Welcome Back</h1>
                <p class="text-sm text-gray-400">Please enter your details to sign in</p>
            </div>

            <div class="glass rounded-xl p-8 shadow-2xl">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-500/20 border border-green-500/50 text-green-300 rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="/login" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-1.5">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                            class="w-full px-4 py-2.5 bg-black/40 border border-gray-700 rounded-lg focus:ring-2 focus:ring-[#f53003] focus:border-transparent transition-all outline-none text-white placeholder-gray-500"
                            placeholder="name@example.com">
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div class="mb-1.5">
                            <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
                        </div>
                        <input type="password" name="password" id="password" required
                            class="w-full px-4 py-2.5 bg-black/40 border border-gray-700 rounded-lg focus:ring-2 focus:ring-[#f53003] focus:border-transparent transition-all outline-none text-white placeholder-••••••••"
                            placeholder="••••••••">
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-400 text-center">{{ $message }}</p>
                        @enderror
                        <div class="flex justify-end mt-1.5">
                            <a href="#" class="text-xs text-[#f53003] hover:underline">Forgot password?</a>
                        </div>
                    </div>

                    <!-- Remember Me -->
                    <div class="flex items-center">
                        <input type="checkbox" id="remember" class="w-4 h-4 bg-black/40 border-gray-700 rounded focus:ring-[#f53003] text-[#f53003]">
                        <label for="remember" class="ml-2 text-sm text-gray-400">Remember me for 30 days</label>
                    </div>

                    <button type="submit"
                        class="w-full py-3 px-4 bg-[#f53003] hover:bg-[#ff4433] text-white font-semibold rounded-lg shadow-lg hover:shadow-[#f53003]/20 transition-all transform active:scale-[0.98]">
                        Sign In
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-500">
                        Don't have an account? 
                        <a href="/register" class="text-[#f53003] hover:underline font-medium">Create an account</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <p class="text-center pb-8 text-xs text-gray-600 mt-20">
        &copy; {{ date('Y') }} Laravel App. Built with precision.
    </p>
    </div>
</body>
</html>
