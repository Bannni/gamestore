<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - banistore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body style="background: linear-gradient(180deg,#07101a 0%, #0b1220 80%); color:#cfe8ff;" class="antialiased">
    <div class="min-h-screen flex items-center justify-center">
        <div class="w-96 p-8 rounded-xl" style="background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01)); border:1px solid rgba(255,255,255,0.04); box-shadow:0 10px 30px rgba(2,6,23,0.7);">
            <h1 class="text-2xl font-bold text-center mb-6" style="color:#e6f5ff;">Login to banistore</h1>
            
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="email" class="block text-slate-300 text-sm font-semibold mb-2">Email</label>
                    <input type="email" name="email" id="email" 
                           class="w-full px-3 py-2 rounded-md bg-transparent border border-slate-700 text-slate-100 focus:outline-none focus:ring-2 focus:ring-[#66c0f4]"
                           value="{{ old('email') }}" required autofocus>
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-slate-300 text-sm font-semibold mb-2">Password</label>
                    <input type="password" name="password" id="password" 
                           class="w-full px-3 py-2 rounded-md bg-transparent border border-slate-700 text-slate-100 focus:outline-none focus:ring-2 focus:ring-[#66c0f4]"
                           required>
                </div>

                <button type="submit" 
                        class="w-full py-2 px-4 rounded-md transition duration-200" style="background:linear-gradient(90deg,#66c0f4,#1b6fa8); color:#051423; font-weight:700;">
                    Login
                </button>

                <div class="text-center mt-4">
                    <a href="{{ route('register') }}" class="text-[#66c0f4] hover:text-[#1b6fa8] text-sm">
                        Don't have an account? Register here
                    </a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>