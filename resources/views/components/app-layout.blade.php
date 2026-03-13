<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Goods Borrowing System') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Scripts & Styles -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            200: '#ddd6fe',
                            300: '#c4b5fd',
                            400: '#a78bfa',
                            500: '#8b5cf6',
                            600: '#7c3aed',
                            700: '#6d28d9',
                            800: '#5b21b6',
                            900: '#4c1d95',
                        },
                    }
                }
            }
        }
    </script>

    <style>
        body {
            background-color: #f8fafc;
            color: #1e293b;
        }
        .glass {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        .sidebar-item-active {
            background: linear-gradient(to right, #6366f1, #8b5cf6);
            color: white;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }
        .sidebar-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .sidebar-item:hover:not(.sidebar-item-active) {
            background-color: #f1f5f9;
            transform: translateX(4px);
        }
        .card-premium {
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            transition: all 0.3s ease;
        }
        .card-premium:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transform: translateY(-2px);
        }
    </style>
</head>
<body class="antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Sidebar -->
        <aside class="w-full md:w-72 bg-white border-r border-slate-200 z-50 transition-all duration-300">
            <div class="p-8 h-full flex flex-col">
                <div class="flex items-center gap-3 mb-10 px-2">
                    <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-200">
                        <i class="fas fa-boxes-stacked text-white text-lg"></i>
                    </div>
                    <span class="text-xl font-bold tracking-tight text-slate-800">Pinjam<span class="text-indigo-600">Barang</span></span>
                </div>

                <nav class="flex-1 space-y-2">
                    <a href="{{ route('dashboard') }}" class="sidebar-item group flex items-center px-4 py-3.5 rounded-2xl text-slate-600 {{ request()->routeIs('dashboard') ? 'sidebar-item-active text-white' : '' }}">
                        <i class="fas fa-th-large w-6 mr-3 text-lg {{ request()->routeIs('dashboard') ? 'text-white' : 'group-hover:text-indigo-600' }}"></i>
                        <span class="font-medium">Dashboard</span>
                    </a>
                    
                    <a href="{{ route('items.index') }}" class="sidebar-item group flex items-center px-4 py-3.5 rounded-2xl text-slate-600 {{ request()->routeIs('items.*') ? 'sidebar-item-active text-white' : '' }}">
                        <i class="fas fa-box w-6 mr-3 text-lg {{ request()->routeIs('items.*') ? 'text-white' : 'group-hover:text-indigo-600' }}"></i>
                        <span class="font-medium">Manajemen Barang</span>
                    </a>

                    <a href="{{ route('transactions.index') }}" class="sidebar-item group flex items-center px-4 py-3.5 rounded-2xl text-slate-600 {{ request()->routeIs('transactions.*') ? 'sidebar-item-active text-white' : '' }}">
                        <i class="fas fa-exchange-alt w-6 mr-3 text-lg {{ request()->routeIs('transactions.*') ? 'text-white' : 'group-hover:text-indigo-600' }}"></i>
                        <span class="font-medium">Transaksi</span>
                    </a>
                </nav>

                <div class="pt-6 border-t border-slate-100 mt-6">
                    <div class="px-4 mb-4">
                        <p class="text-xs font-semibold text-slate-400 uppercase tracking-widest">Admin Control</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="sidebar-item w-full flex items-center px-4 py-3.5 rounded-2xl text-red-500 hover:bg-red-50">
                            <i class="fas fa-sign-out-alt w-6 mr-3 text-lg"></i>
                            <span class="font-medium text-left">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 flex flex-col bg-slate-50 min-h-screen">
            <!-- Topbar -->
            <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-8 sticky top-0 z-40">
                <div class="flex items-center gap-4">
                    <h2 class="text-xl font-semibold text-slate-800">
                        @yield('header_title', 'Overview')
                    </h2>
                </div>
                
                <div class="flex items-center gap-6">
                    <div class="hidden sm:flex flex-col items-end">
                        <span class="text-sm font-bold text-slate-800">{{ auth()->user()->name }}</span>
                        <span class="text-xs font-medium text-slate-400">Administrator</span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 border-2 border-indigo-100 p-0.5 shadow-inner">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6366f1&color=fff&bold=true" alt="User Avatar" class="w-full h-full rounded-[14px] object-cover">
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <div class="p-8 pb-12">
                @if(session('success'))
                    <div class="mb-6 animate-fade-in">
                        <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-6 py-4 rounded-2xl flex items-center shadow-sm">
                            <i class="fas fa-check-circle mr-3 text-lg"></i>
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 animate-fade-in">
                        <div class="bg-rose-50 border border-rose-100 text-rose-700 px-6 py-4 rounded-2xl flex items-center shadow-sm">
                            <i class="fas fa-exclamation-circle mr-3 text-lg"></i>
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                {{ $slot }}
            </div>

            <!-- Footer -->
            <footer class="mt-auto p-8 border-t border-slate-200 bg-white/50">
                <p class="text-sm text-center text-slate-400 font-medium italic">
                    &copy; {{ date('Y') }} Tugas Kuliah
                </p>
            </footer>
        </main>
    </div>

    @stack('scripts')
</body>
</html>
