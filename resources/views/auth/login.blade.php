<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Tugas Kuliah</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        .login-mesh {
            background-color: #f8fafc;
            background-image: radial-gradient(at 0% 0%, rgba(99, 102, 241, 0.15) 0, transparent 50%), 
                              radial-gradient(at 100% 100%, rgba(139, 92, 246, 0.15) 0, transparent 50%);
        }
        .float-card {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>
<body class="antialiased font-sans transition-all duration-300">
    <div class="min-h-screen login-mesh flex items-center justify-center p-6 sm:p-12">
        <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-2 bg-white rounded-[3rem] shadow-2xl overflow-hidden border border-white">
            
            <!-- Left Side: Visual/Branding -->
            <div class="hidden lg:flex flex-col justify-between p-16 bg-gradient-to-br from-indigo-700 via-indigo-600 to-indigo-800 text-white relative">
                <div class="relative z-10">
                    <div class="flex items-center gap-3 mb-12">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center">
                            <i class="fas fa-boxes-stacked text-white text-xl"></i>
                        </div>
                        <span class="text-2xl font-bold tracking-tight">Pinjam<span class="opacity-70">Barang</span></span>
                    </div>
                    
                    <h1 class="text-5xl font-bold leading-tight mb-8 tracking-tight">
                        Modern Inventaris <br>
                        <span class="text-indigo-200">Kapan Saja.</span>
                    </h1>
                    
                    <p class="text-indigo-100 text-lg font-medium leading-relaxed max-w-md">
                        Sistem manajemen peminjaman barang tercanggih untuk produktivitas tim Anda yang lebih maksimal.
                    </p>
                </div>

                <!-- Abstract Shapes -->
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -mr-32 -mt-32 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 w-80 h-80 bg-indigo-400/20 rounded-full -ml-40 -mb-40 blur-3xl"></div>
            </div>

            <!-- Right Side: Login Form -->
            <div class="p-12 sm:p-20 flex flex-col justify-center">
                <div class="lg:hidden flex justify-center mb-10">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-boxes-stacked text-indigo-600 text-3xl"></i>
                        <span class="text-2xl font-bold text-slate-800 tracking-tight">Pinjam<span class="text-indigo-600">Barang</span></span>
                    </div>
                </div>

                <div class="mb-12">
                    <h2 class="text-3xl font-bold text-slate-800 mb-3 tracking-tight">Selamat Datang</h2>
                    <p class="text-slate-400 font-medium">Silakan masuk ke akun Anda untuk melanjutkan.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-8 p-4 bg-rose-50 border border-rose-100 text-rose-600 rounded-2xl text-sm font-bold animate-pulse flex items-center gap-3">
                        <i class="fas fa-exclamation-triangle"></i>
                        <span>Email atau password salah!</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf
                    
                    <div class="relative group">
                        <label for="email" class="text-xs font-bold text-slate-400 uppercase tracking-widest pl-1 mb-2 block group-focus-within:text-indigo-500 transition-colors">Email Address</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-5 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@company.com"
                                class="w-full pl-12 pr-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl outline-none focus:bg-white focus:border-indigo-500/30 ring-indigo-500/10 focus:ring-4 transition-all font-semibold text-slate-700 placeholder:text-slate-300">
                        </div>
                        @error('email')
                            <p class="mt-2 text-rose-500 text-xs font-bold pl-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="relative group">
                        <div class="flex items-center justify-between mb-2 px-1">
                            <label for="password" class="text-xs font-bold text-slate-400 uppercase tracking-widest group-focus-within:text-indigo-500 transition-colors">Security Password</label>
                        </div>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-5 text-slate-400 group-focus-within:text-indigo-500 transition-colors">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input id="password" type="password" name="password" required placeholder="••••••••"
                                class="w-full pl-12 pr-5 py-4 bg-slate-50 border-2 border-slate-50 rounded-2xl outline-none focus:bg-white focus:border-indigo-500/30 ring-indigo-500/10 focus:ring-4 transition-all font-semibold text-slate-700 placeholder:text-slate-300">
                        </div>
                        @error('password')
                            <p class="mt-2 text-rose-500 text-xs font-bold pl-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <label class="flex items-center cursor-pointer select-none">
                            <input type="checkbox" name="remember" class="w-5 h-5 rounded-lg border-2 border-slate-200 text-indigo-600 focus:ring-indigo-500 mr-3">
                            <span class="text-sm font-bold text-slate-500 tracking-tight">Ingat Saya</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-5 px-8 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-bold text-lg shadow-xl shadow-indigo-100 hover:shadow-indigo-200 active:scale-[0.98] transition-all transform tracking-wide">
                        Masuk Sekarang <i class="fas fa-arrow-right ml-2 text-sm opacity-50"></i>
                    </button>
                </form>

                <div class="mt-12 pt-8 border-t border-slate-100 text-center">
                    <p class="text-slate-400 font-medium text-sm italic">
                        &copy; {{ date('Y') }} <span class="text-slate-600 font-bold tracking-tight">Tugas Kuliah</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
