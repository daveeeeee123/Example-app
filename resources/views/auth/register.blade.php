<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Laravel</title>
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
                <h1 class="text-3xl font-bold tracking-tight text-white mb-2">Create Account</h1>
                <p class="text-sm text-gray-400">Join our community today</p>
            </div>

            <div class="glass rounded-xl p-8 shadow-2xl">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-500/20 border border-green-500/50 text-green-300 rounded-lg text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="/register" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Email Field -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-300 mb-1.5">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required
                            class="w-full px-4 py-2.5 bg-black/40 border border-gray-700 rounded-lg focus:ring-2 focus:ring-[#f53003] focus:border-transparent transition-all outline-none text-white placeholder-gray-500"
                            placeholder="name@example.com">
                        @error('email')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Field -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-300 mb-1.5">Password</label>
                        <input type="password" name="password" id="password" required
                            class="w-full px-4 py-2.5 bg-black/40 border border-gray-700 rounded-lg focus:ring-2 focus:ring-[#f53003] focus:border-transparent transition-all outline-none text-white placeholder-••••••••"
                            placeholder="••••••••">
                        @error('password')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Re-type Password Field -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-300 mb-1.5">Re-type Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                            class="w-full px-4 py-2.5 bg-black/40 border border-gray-700 rounded-lg focus:ring-2 focus:ring-[#f53003] focus:border-transparent transition-all outline-none text-white placeholder-••••••••"
                            placeholder="••••••••">
                    </div>

                    <button type="submit"
                        class="w-full py-3 px-4 bg-[#f53003] hover:bg-[#ff4433] text-white font-semibold rounded-lg shadow-lg hover:shadow-[#f53003]/20 transition-all transform active:scale-[0.98]">
                        Create Account
                    </button>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-500">
                        Already have an account? 
                        <a href="/" class="text-[#f53003] hover:underline font-medium">Log in</a>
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
