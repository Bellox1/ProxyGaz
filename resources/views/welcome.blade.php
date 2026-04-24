<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ProxyGaz - Trouvez votre gaz sans déplacement</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0a0a0a url("/storage/bg.svg") no-repeat center center fixed;
            background-size: cover;
            color: #ffffff;
        }
        .text-glow {
            text-shadow: 0 0 20px rgba(255, 255, 255, 0.2);
        }
        .btn-ghost {
            background: transparent;
            color: white;
            transition: all 0.3s ease;
        }
        .btn-ghost:hover {
            opacity: 0.8;
        }
        .btn-primary {
            background: #f53003;
            color: white;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background: #ff451d;
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(245, 48, 3, 0.4);
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }
        .feature-card:hover {
            background: rgba(255, 255, 255, 0.08);
            border-color: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="antialiased min-h-screen flex flex-col overflow-x-hidden">

    <!-- Header / Navigation -->
    <header class="w-full max-w-7xl mx-auto px-6 py-8 flex justify-between items-center z-50">
        <div class="flex items-center gap-3">
            <img src="/storage/logo.png" alt="ProxyGaz Logo" class="h-12 lg:h-24 w-auto brightness-0 invert whitespace-nowrap">
        </div>

        <nav class="flex items-center gap-6">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-ghost font-bold text-sm lg:text-base">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost font-bold text-sm lg:text-base">Connexion</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary px-6 py-2.5 rounded-full font-extrabold text-sm lg:text-base tracking-tight">Nous rejoindre</a>
                    @endif
                @endauth
            @endif
        </nav>
    </header>

    <!-- Main Content -->
    <main class="flex-grow flex flex-col justify-center">
        <!-- Hero Section -->
        <div class="max-w-7xl mx-auto px-6 w-full grid lg:grid-cols-2 gap-16 items-center">
            <div class="space-y-10 animate-in fade-in slide-in-from-bottom duration-1000">
                <div class="space-y-4">
                    <h1 class="text-5xl lg:text-7xl font-extrabold leading-[1.1] text-glow">
                        Ne tournez plus <br>
                        <span class="text-[#f53003]">pour du gaz !</span>
                    </h1>
                    <p class="text-lg lg:text-xl text-white/90 max-w-xl leading-relaxed">
                        ProxyGaz vous permet de localiser instantanément les bouteilles disponibles, de vérifier les prix réels et de réserver sans vous déplacer. 
                    </p>
                </div>

                <div class="flex flex-wrap gap-5">
                    <a href="{{ route('register') }}" class="btn-primary px-10 py-4 rounded-xl font-extrabold text-lg shadow-2xl tracking-tight">
                        Trouver une bouteille
                    </a>
                    <a href="#vendeurs" class="px-10 py-4 bg-white/20 hover:bg-white/30 rounded-xl font-bold text-lg transition duration-300">
                        Espace Vendeur
                    </a>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-8 pt-8">
                    <div class="space-y-1">
                        <p class="text-2xl font-black text-white">+<span id="user-counter">0</span></p>
                        <p class="text-xs text-white/70 uppercase font-bold tracking-widest">Utilisateurs</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-2xl font-black text-white">24/7</p>
                        <p class="text-xs text-white/70 uppercase font-bold tracking-widest">Disponibilité</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-2xl font-black text-white">Bénin</p>
                        <p class="text-xs text-white/70 uppercase font-bold tracking-widest">Couverture</p>
                    </div>
                </div>
            </div>

            <div class="relative flex justify-center items-center h-[500px] lg:h-[650px] animate-in zoom-in duration-1000">
                <!-- Centerpiece -->
                <img src="/storage/gaz2.png" alt="Tous les modèles" class="relative z-10 w-full max-w-[500px] drop-shadow-[0_0_50px_rgba(245,48,3,0.3)]">
                
                <!-- Floating single bottle -->
                <div class="absolute -bottom-10 -right-5 lg:-right-20 z-20 w-1/2 max-w-[250px] animate-bounce duration-5000">
                    <img src="/storage/gaz1.png" alt="Gaz unique" class="w-full drop-shadow-2xl">
                </div>

                <!-- Live Indicator -->
                <div class="absolute top-10 right-0 lg:-right-10 z-30 bg-black/90 border border-white/40 p-4 rounded-2xl shadow-2xl flex items-center gap-3 backdrop-blur-md">
                    <div class="h-3 w-3 rounded-full bg-green-500 animate-pulse shadow-[0_0_10px_#22c55e]"></div>
                    <span class="text-sm font-black tracking-tighter uppercase italic text-white">Stock en temps réel</span>
                </div>
            </div>
        </div>

        <!-- Features Section (Based on Cahier de charge) -->
        <section class="max-w-7xl mx-auto px-6 w-full py-24">
            <div class="grid md:grid-cols-3 gap-6">
                <!-- Feature 1 -->
                <div class="feature-card p-8 rounded-3xl space-y-4">
                    <div class="w-12 h-12 bg-red-600/30 rounded-2xl flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Géolocalisation</h3>
                    <p class="text-white/80 text-sm leading-relaxed">Trouvez les boutiques de gaz ouvertes les plus proches de vous instantanément.</p>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card p-8 rounded-3xl space-y-4">
                    <div class="w-12 h-12 bg-blue-600/30 rounded-2xl flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Modèles & Prix</h3>
                    <p class="text-white/80 text-sm leading-relaxed">Vérifiez la disponibilité des bouteilles de 6kg, 12.5kg et leurs prix exacts avant de partir.</p>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card p-8 rounded-3xl space-y-4">
                    <div class="w-12 h-12 bg-green-600/30 rounded-2xl flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-white">Réservation Directe</h3>
                    <p class="text-white/80 text-sm leading-relaxed">Réservez votre gaz en ligne. Ne perdez plus de temps dans les files d'attente ou face aux ruptures.</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="w-full max-w-7xl mx-auto px-6 py-12 flex flex-col md:flex-row justify-between items-center gap-8 border-t border-white/10">
        <div class="flex items-center gap-4">
            <img src="/storage/logo.png" alt="ProxyGaz Logo" class="h-8 lg:h-16 w-auto brightness-0 invert uppercase opacity-90">
            <p class="text-xs font-bold text-white/60 tracking-tight uppercase">© {{ date('Y') }} ProxyGaz - Bénin.</p>
        </div>
        
        <div class="flex gap-8 text-xs font-black uppercase tracking-widest text-white/50">
            <a href="#" class="hover:text-white transition">Politique</a>
            <a href="#" class="hover:text-white transition">Conditions</a>
            <a href="#" class="hover:text-white transition">Contact</a>
        </div>
    </footer>

    <script>
        function animateCounter(id, target, duration) {
            let startTimestamp = null;
            const element = document.getElementById(id);
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                element.innerText = Math.floor(progress * target);
                if (progress < 1) {
                    window.requestAnimationFrame(step);
                }
            };
            window.requestAnimationFrame(step);
        }

        document.addEventListener('DOMContentLoaded', () => {
            animateCounter('user-counter', 500, 2000);
        });
    </script>
</body>
</html>
