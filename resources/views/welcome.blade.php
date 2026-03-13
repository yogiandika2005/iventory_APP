<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>PinjamBarang | Premium Goods Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Outfit', sans-serif; }
        .hero-mesh {
            background-color: #ffffff;
            background-image: radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                              radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                              radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body class="antialiased bg-slate-950 text-white selection:bg-indigo-500/30">
    <div class="relative min-h-screen overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-full hero-mesh opacity-20 pointer-events-none"></div>
        
        <!-- Navigation -->
        <nav class="relative z-50 flex items-center justify-between px-8 py-8 max-w-7xl mx-auto">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/20">
                    <i class="fas fa-box-open text-white"></i>
                </div>
                <span class="text-xl font-bold tracking-tight">PinjamBarang<span class="text-indigo-400">.</span></span>
            </div>
            <div class="flex items-center gap-6">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="px-6 py-2.5 bg-white/10 hover:bg-white/20 rounded-full font-semibold transition-all">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-slate-400 hover:text-white transition-colors">Log in</a>
                        <a href="{{ route('login') }}" class="px-8 py-3 bg-indigo-600 hover:bg-indigo-700 rounded-full font-bold shadow-xl shadow-indigo-600/20 transition-all active:scale-95">Mulai Sekarang</a>
                    @endauth
                @endif
            </div>
        </nav>

        <!-- Hero Content -->
        <main class="relative z-10 max-w-7xl mx-auto px-8 pt-20 pb-32 text-center lg:text-left grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-500/10 border border-indigo-500/20 rounded-full text-indigo-400 text-sm font-bold mb-8 animate-pulse">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                    </span>
                    Sistem Peminjaman Barang Modern
                </div>
                <h1 class="text-6xl lg:text-8xl font-black mb-8 leading-[1.1] tracking-tighter">
                    Kelola Aset Anda Dengan <span class="bg-gradient-to-r from-indigo-400 via-purple-400 to-pink-400 bg-clip-text text-transparent italic">Presisi.</span>
                </h1>
                <p class="text-xl text-slate-400 mb-12 max-w-xl leading-relaxed">
                    Solusi premium untuk manajemen peminjaman barang kantor, sekolah, atau organisasi. Cepat, transparan, dan sepenuhnya digital.
                </p>
                <div class="flex flex-col sm:flex-row items-center gap-6 justify-center lg:justify-start">
                    <a href="{{ route('login') }}" class="w-full sm:w-auto px-10 py-5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-[2rem] font-bold text-lg shadow-2xl shadow-indigo-600/30 transition-all transform hover:-translate-y-1">
                        Coba Demo Gratis <i class="fas fa-arrow-right ml-2 text-sm"></i>
                    </a>
                    <div class="flex -space-x-3">
                        <img src="https://i.pravatar.cc/100?u=1" class="w-12 h-12 rounded-full border-2 border-slate-950">
                        <img src="https://i.pravatar.cc/100?u=2" class="w-12 h-12 rounded-full border-2 border-slate-950">
                        <img src="https://i.pravatar.cc/100?u=3" class="w-12 h-12 rounded-full border-2 border-slate-950">
                        <div class="w-12 h-12 rounded-full border-2 border-slate-950 bg-slate-800 flex items-center justify-center text-xs font-bold text-slate-400">+500 Users</div>
                    </div>
                </div>
            </div>

            <!-- Visual Component -->
            <div class="relative">
                <div class="absolute -inset-10 bg-indigo-500/20 blur-[100px] rounded-full"></div>
                <div class="glass-card p-1 rounded-[3rem] shadow-2xl overflow-hidden relative border border-white/10 group">
                    <div class="bg-slate-900/50 p-8">
                        <div class="flex items-center justify-between mb-8">
                            <div class="flex gap-2">
                                <div class="w-3 h-3 rounded-full bg-rose-500"></div>
                                <div class="w-3 h-3 rounded-full bg-amber-500"></div>
                                <div class="w-3 h-3 rounded-full bg-emerald-500"></div>
                            </div>
                            <div class="text-xs font-bold text-slate-500 uppercase tracking-widest">System Preview</div>
                        </div>
                        <div class="space-y-4">
                            <div class="h-8 bg-white/5 rounded-lg w-3/4"></div>
                            <div class="grid grid-cols-3 gap-4">
                                <div class="h-24 bg-indigo-500/10 rounded-2xl border border-indigo-500/20 flex flex-col items-center justify-center">
                                    <div class="text-indigo-400 font-bold">1.2k</div>
                                    <div class="text-[10px] text-slate-500">Items</div>
                                </div>
                                <div class="h-24 bg-emerald-500/10 rounded-2xl border border-emerald-500/20 flex flex-col items-center justify-center">
                                    <div class="text-emerald-400 font-bold">48</div>
                                    <div class="text-[10px] text-slate-500">Active</div>
                                </div>
                                <div class="h-24 bg-amber-500/10 rounded-2xl border border-amber-500/20 flex flex-col items-center justify-center">
                                    <div class="text-amber-400 font-bold">94%</div>
                                    <div class="text-[10px] text-slate-500">Stock</div>
                                </div>
                            </div>
                            <div class="h-32 bg-white/5 rounded-2xl border border-white/5 p-4 flex flex-col justify-end gap-2">
                                <div class="h-2 bg-white/10 rounded-full w-1/2"></div>
                                <div class="h-2 bg-white/5 rounded-full w-1/3"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="relative z-10 py-12 px-8 border-t border-white/5">
            <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-8">
                <p class="text-slate-500 text-sm">© 2024 PinjamBarang Premium. Built for efficient asset control.</p>
                <div class="flex gap-8 text-slate-500">
                    <a href="#" class="hover:text-indigo-400 transition-colors">Privacy</a>
                    <a href="#" class="hover:text-indigo-400 transition-colors">Terms</a>
                    <a href="#" class="hover:text-indigo-400 transition-colors">Support</a>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>
