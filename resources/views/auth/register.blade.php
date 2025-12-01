<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - banistore</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body style="background: linear-gradient(180deg,#07101a 0%, #0b1220 80%); color:#cfe8ff;" class="antialiased">
    <div class="min-h-screen flex items-center justify-center">
        <div class="w-96 p-8 rounded-xl" style="background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01)); border:1px solid rgba(255,255,255,0.04); box-shadow:0 10px 30px rgba(2,6,23,0.7);">
            <h1 class="text-2xl font-bold text-center mb-6" style="color:#e6f5ff;">Register to banistore</h1>
            
            @if($errors->any())
                <div class="bg-red-700/30 border border-red-600/40 text-red-200 px-4 py-3 rounded mb-4">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

             <form action="{{ route('register') }}" method="POST">
                 @csrf
                 <div class="mb-4">
                    <label for="name" class="block text-slate-300 text-sm font-semibold mb-2">Name</label>
                    <input type="text" name="name" id="name" 
                           class="w-full px-3 py-2 rounded-md bg-transparent border border-slate-700 text-slate-100 focus:outline-none focus:ring-2 focus:ring-[#66c0f4]"
                           value="{{ old('name') }}" required autofocus>
                 </div>
 
                 <div class="mb-4">
                    <label for="email" class="block text-slate-300 text-sm font-semibold mb-2">Email</label>
                    <input type="email" name="email" id="email" 
                           class="w-full px-3 py-2 rounded-md bg-transparent border border-slate-700 text-slate-100 focus:outline-none focus:ring-2 focus:ring-[#66c0f4]"
                           value="{{ old('email') }}" required>
                 </div>
 
                 <div class="mb-4">
                    <label for="password" class="block text-slate-300 text-sm font-semibold mb-2">Password</label>
                    <input type="password" name="password" id="password" 
                           class="w-full px-3 py-2 rounded-md bg-transparent border border-slate-700 text-slate-100 focus:outline-none focus:ring-2 focus:ring-[#66c0f4]"
                           required>
                 </div>
 
                 <div class="mb-6">
                    <label for="password_confirmation" class="block text-slate-300 text-sm font-semibold mb-2">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" 
                           class="w-full px-3 py-2 rounded-md bg-transparent border border-slate-700 text-slate-100 focus:outline-none focus:ring-2 focus:ring-[#66c0f4]"
                           required>
                 </div>
 
                <button type="submit" class="w-full py-2 px-4 rounded-md transition duration-200" style="background:linear-gradient(90deg,#66c0f4,#1b6fa8); color:#051423; font-weight:700;">
                    Register
                </button>
 
                 <div class="text-center mt-4">
                    <a href="{{ route('login') }}" class="text-[#66c0f4] hover:text-[#1b6fa8]">
                        Already have an account? Login here
                     </a>
                 </div>
             </form>
         </div>
     </div>
 </body>
 </html>