<x-app-layout>
    <div class="max-w-4xl mx-auto py-12">
        <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100 text-center">
            <div class="mb-8 flex justify-center">
                <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center text-red-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
            </div>
            
            <h1 class="text-3xl font-black text-gray-900 uppercase tracking-tighter italic">Vendez avec <span class="text-red-600">ProxyGaz</span></h1>
            <p class="mt-4 text-gray-500 font-medium max-w-lg mx-auto leading-relaxed">
                Vous n'avez pas encore configuré votre boutique. Pour commencer à vendre vos bouteilles de gaz et recevoir des réservations, vous devez d'abord créer votre boutique.
            </p>

            <div class="mt-12 flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('shops.create') }}" class="px-10 py-5 bg-black text-white text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-red-600 transition-all shadow-xl shadow-gray-100">
                    Créer ma boutique
                </a>
                <a href="{{ route('profile.edit') }}" class="px-10 py-5 bg-gray-50 text-gray-500 text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-gray-200 transition-all border border-gray-200">
                    Modifier mon profil
                </a>
            </div>

            <p class="mt-10 text-[10px] text-gray-400 font-black uppercase tracking-[0.3em]">Besoin d'aide ? Contactez le support.</p>
        </div>
    </div>
</x-app-layout>
