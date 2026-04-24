<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vous êtes ? - ProxyGaz</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(rgba(0,0,0,0.8), rgba(0,0,0,0.8)), url('https://i.pinimg.com/1200x/0c/cc/6a/0ccc6a9635f33e1d68bb716f18de0ea8.jpg');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 selection:bg-red-100 uppercase overflow-hidden">
    
    <div class="w-full max-w-2xl">
        <form action="{{ route('auth.google.complete') }}" method="POST" class="space-y-16">
            @csrf
            
            <div class="text-center">
                <h1 class="text-5xl md:text-7xl font-black text-white tracking-tighter italic">Vous êtes ?</h1>
            </div>

            <div class="grid grid-cols-2 gap-12">
                <!-- Client Option -->
                <label class="group block cursor-pointer">
                    <input type="radio" name="role" value="client" class="peer sr-only" required>
                    <div class="h-32 flex items-center justify-center border-b-[3px] border-white/10 group-hover:border-white/30 peer-checked:border-red-600 transition-all duration-300">
                        <span class="text-lg md:text-xl font-black text-white/40 group-hover:text-white peer-checked:text-white transition-all tracking-tight text-center">Recherche de gaz</span>
                    </div>
                </label>

                <!-- Seller Option -->
                <label class="group block cursor-pointer">
                    <input type="radio" name="role" value="seller" class="peer sr-only" required>
                    <div class="h-32 flex items-center justify-center border-b-[3px] border-white/10 group-hover:border-white/30 peer-checked:border-red-600 transition-all duration-300">
                        <span class="text-lg md:text-xl font-black text-white/40 group-hover:text-white peer-checked:text-white transition-all tracking-tight text-center">Vendeur</span>
                    </div>
                </label>
            </div>

            <div class="flex justify-center pt-8">
                <button type="submit" class="px-20 py-5 bg-red-600 text-white rounded-full text-[10px] font-black uppercase tracking-[0.5em] hover:bg-white hover:text-black transition-all duration-500 shadow-2xl">
                    Terminer
                </button>
            </div>
        </form>
    </div>

</body>
</html>
