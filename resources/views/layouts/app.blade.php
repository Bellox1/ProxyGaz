<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ProxyGaz') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            [x-cloak] { display: none !important; }
            body {
                font-family: 'Inter', sans-serif;
                background-color: #fcfcfc;
                -webkit-font-smoothing: antialiased;
            }
            .nav-link {
                position: relative;
                color: #94a3b8;
                transition: color 0.3s ease;
            }
            .nav-link:hover {
                color: #ffffff;
            }
            .nav-link.active {
                color: #ffffff;
            }
            .nav-link::after {
                content: '';
                position: absolute;
                bottom: -6px;
                left: 0;
                width: 0;
                height: 1.5px;
                background: #f53003;
                transition: width 0.3s ease;
            }
            .nav-link:hover::after, .nav-link.active::after {
                width: 100%;
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="min-h-screen flex flex-col" x-data="{ mobileMenuOpen: false }">
            <!-- Top Navigation (Black) -->
            <header class="bg-black border-b border-white/5 sticky top-0 z-50">
                <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
                    <div class="flex items-center gap-12">
                        <a href="/">
                            <img src="/storage/logo.png" alt="ProxyGaz Logo" class="h-9 md:h-10 w-auto brightness-0 invert">
                        </a>
                        
                        <!-- Desktop Nav -->
                        <nav class="hidden md:flex items-center gap-10">
                            <a href="{{ route('shops.index') }}" class="nav-link flex items-center gap-2 text-sm font-medium tracking-tight {{ request()->routeIs('shops.*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                Trouver du gaz
                            </a>
                            <a href="{{ route('reservations.index') }}" class="nav-link flex items-center gap-2 text-sm font-medium tracking-tight {{ request()->routeIs('reservations.*') ? 'active' : '' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                Mes réservations
                            </a>
                            @if(Auth::user()->isSeller())
                                <a href="{{ route('dashboard') }}" class="nav-link flex items-center gap-2 text-sm font-medium tracking-tight {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    Tableau de bord
                                </a>
                            @endif
                        </nav>
                    </div>

                    <div class="flex items-center gap-8">
                        <!-- User Dropdown (Desktop only) -->
                        <div class="relative hidden md:block" x-data="{ userMenuOpen: false }">
                            <button @click="userMenuOpen = !userMenuOpen" @click.away="userMenuOpen = false" class="flex items-center gap-2 text-xs font-medium text-white/70 hover:text-white tracking-tight transition-colors focus:outline-none">
                                {{ Auth::user()->name }}
                                @if(Auth::user()->is_premium)
                                    <span class="px-1.5 py-0.5 bg-amber-400 text-black text-[8px] font-black uppercase tracking-widest rounded-md">PRO</span>
                                @endif
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 transition-transform duration-200" :class="userMenuOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="userMenuOpen" 
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="opacity-0 scale-95"
                                 x-transition:enter-end="opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="opacity-100 scale-100"
                                 x-transition:leave-end="opacity-0 scale-95"
                                 class="absolute right-0 mt-3 w-48 bg-[#0f0f0f] border border-white/5 rounded-xl shadow-2xl py-2 z-50">
                                
                                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-2 text-xs font-medium text-gray-400 hover:text-white hover:bg-white/5 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    Mon profil
                                </a>

                                <div class="h-px bg-white/5 my-1"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 text-xs font-medium text-red-500/80 hover:text-red-500 hover:bg-red-500/5 transition-colors text-left">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                        </svg>
                                        Deconnexion
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Mobile Toggle -->
                        <button @click="mobileMenuOpen = true" class="md:hidden p-2 text-white/70 hover:text-white transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 8h16M4 16h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile Menu (Drawer) -->
                <div x-show="mobileMenuOpen" x-cloak class="fixed inset-0 z-[60] md:hidden">
                    <div @click="mobileMenuOpen = false" class="absolute inset-0 bg-black/80 backdrop-blur-sm"></div>
                    <div x-show="mobileMenuOpen" 
                         x-transition:enter="transition ease-out duration-300 transform" 
                         x-transition:enter-start="translate-x-full" 
                         x-transition:enter-end="translate-x-0"
                         x-transition:leave="transition ease-in duration-300 transform" 
                         x-transition:leave-start="translate-x-0" 
                         x-transition:leave-end="translate-x-full"
                         class="absolute right-0 top-0 h-full w-72 bg-[#0a0a0a] border-l border-white/5 flex flex-col shadow-2xl">
                        
                        <div class="p-8 flex justify-between items-center bg-black/50">
                            <span class="text-[10px] font-semibold text-gray-500 uppercase tracking-[0.2em]">Menu</span>
                            <button @click="mobileMenuOpen = false" class="text-white/40 hover:text-red-500 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <nav class="p-8 flex flex-col gap-6 flex-grow">
                            <a href="{{ route('shops.index') }}" class="flex items-center gap-3 text-lg font-medium tracking-tight {{ request()->routeIs('shops.*') ? 'text-white' : 'text-gray-500' }} hover:text-white transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                                Trouver du gaz
                            </a>
                            <a href="{{ route('reservations.index') }}" class="flex items-center gap-3 text-lg font-medium tracking-tight {{ request()->routeIs('reservations.*') ? 'text-white' : 'text-gray-500' }} hover:text-white transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                                </svg>
                                Mes réservations
                            </a>
                            @if(Auth::user()->isSeller())
                                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 text-lg font-medium tracking-tight {{ request()->routeIs('dashboard') ? 'text-white' : 'text-gray-500' }} hover:text-white transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                    </svg>
                                    Tableau de bord
                                </a>
                            @endif
                            <div class="h-px bg-white/5 my-2"></div>
                            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 text-lg font-medium tracking-tight text-gray-500 hover:text-white transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 opacity-70" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Mon Profil
                            </a>
                        </nav>

                        <div class="p-8">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full py-4 bg-white/5 hover:bg-red-600/10 text-gray-400 hover:text-red-500 border border-white/10 hover:border-red-500/50 rounded-xl text-xs font-semibold tracking-wide transition-all duration-300">
                                    Se déconnecter
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content -->
            <main class="flex-grow">
                <div class="max-w-7xl mx-auto px-6 py-8 md:py-12">
                    {{ $slot }}
                </div>
            </main>

            <!-- Simple Footer -->
            <footer class="bg-white border-t border-gray-100 py-8">
                <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">© {{ date('Y') }} ProxyGaz Bénin</p>
                    <div class="flex gap-6 text-[10px] font-black uppercase tracking-widest text-gray-400">
                        <a href="#" class="hover:text-red-500 transition">Support</a>
                        <a href="#" class="hover:text-red-500 transition">Mentions Légales</a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
