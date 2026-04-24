<x-app-layout>
    <div class="space-y-12 pb-24">
        <!-- Dashboard Header -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <h1 class="text-4xl font-black text-gray-900 tracking-tighter uppercase italic">Tableau de <span class="text-red-600">Bord</span></h1>
                <p class="text-gray-500 font-medium mt-2 flex items-center gap-2">
                    Boutique: <span class="text-gray-900 font-bold uppercase tracking-widest text-xs">{{ $shop->name }}</span>
                    <span class="px-2 py-0.5 bg-green-100 text-green-700 text-[8px] font-black rounded-full uppercase tracking-widest">En ligne</span>
                </p>
            </div>
            
            <div class="flex items-center gap-4">
                <a href="{{ route('shops.edit', $shop) }}" class="px-6 py-3 bg-white border border-gray-100 shadow-sm rounded-xl text-xs font-black uppercase tracking-widest text-gray-600 hover:bg-gray-50 transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Editer Boutique
                </a>
                <a href="{{ route('stocks.create') }}" class="px-6 py-3 bg-black text-white shadow-xl shadow-gray-200 rounded-xl text-xs font-black uppercase tracking-widest hover:bg-red-600 transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Ajouter du Stock
                </a>
            </div>
        </div>

        <!-- Summary Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-xl hover:shadow-gray-100 transition-all duration-500">
                <p class="text-xs font-black uppercase tracking-[0.2em] text-gray-400 mb-4">Total Commandes</p>
                <h3 class="text-4xl font-black text-gray-900">{{ $stats['total_reservations'] }}</h3>
                <p class="mt-2 text-xs font-medium text-gray-400 leading-relaxed italic truncate">Toutes les réservations depuis le début.</p>
            </div>

            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-xl hover:shadow-gray-100 transition-all duration-500">
                <p class="text-xs font-black uppercase tracking-[0.2em] text-red-600 mb-4">En attente</p>
                <h3 class="text-4xl font-black text-gray-900">{{ $stats['pending_reservations'] }}</h3>
                <p class="mt-2 text-[10px] text-gray-400 font-bold uppercase tracking-widest italic truncate">Réservations non validées.</p>
            </div>

            <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-gray-100 hover:shadow-xl hover:shadow-gray-100 transition-all duration-500">
                <p class="text-xs font-black uppercase tracking-[0.2em] text-gray-400 mb-4">Gaz en rupture</p>
                <h3 class="text-4xl font-black {{ $stats['out_of_stock'] > 0 ? 'text-red-600' : 'text-gray-900' }}">{{ $stats['out_of_stock'] }}</h3>
                <p class="mt-2 text-[10px] text-gray-400 font-bold uppercase tracking-widest italic truncate">Modèles de bouteilles épuisés.</p>
            </div>

            <div class="bg-red-600 p-8 rounded-[2rem] shadow-2xl shadow-red-100 text-white transform hover:scale-[1.02] transition-all duration-500">
                <p class="text-xs font-black uppercase tracking-[0.2em] text-white/60 mb-4">Modèles Actifs</p>
                <h3 class="text-4xl font-black">{{ $stats['active_models'] }}</h3>
                <p class="mt-2 text-[10px] text-white/50 font-bold uppercase tracking-widest italic truncate">Types de gaz en boutique.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Stock Management (Center Column) -->
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-[2.5rem] p-4 md:p-10 shadow-sm border border-gray-100">
                    <div class="flex justify-between items-center mb-10">
                        <h2 class="text-xl font-black text-gray-900 uppercase tracking-tight italic">Gestion des <span class="text-red-600">Stocks</span></h2>
                        <span class="text-gray-400 text-[10px] font-black uppercase tracking-widest">Mise à jour instantanée</span>
                    </div>

                    <div class="space-y-6">
                        <!-- Success Message -->
                        @if(session('success'))
                            <div class="p-4 bg-green-50 rounded-2xl border border-green-100 flex items-center gap-3 mb-6">
                                <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                                <p class="text-xs font-black text-green-700 uppercase tracking-widest">{{ session('success') }}</p>
                            </div>
                        @endif

                        @forelse($stocks as $stock)
                            <form action="{{ route('stocks.update', $stock) }}" method="POST" class="flex items-center justify-between p-6 bg-gray-50 rounded-3xl border border-gray-100 hover:border-gray-300 transition-all">
                                @csrf
                                @method('PATCH')
                                <div class="flex items-center gap-4">
                                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center border border-gray-200 shadow-sm p-2 overflow-hidden">
                                        @if($stock->gasModel->image_url)
                                            <img src="{{ $stock->gasModel->image_url }}" alt="{{ $stock->gasModel->name }}" class="max-h-full max-w-full object-contain">
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                            </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <h4 class="font-black text-xs uppercase tracking-widest text-gray-900">{{ $stock->gasModel->name }} {{ $stock->gasModel->brand ? '- ' . $stock->gasModel->brand : '' }}</h4>
                                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-tighter mt-1">{{ number_format($stock->price, 0, ',', ' ') }} FCFA</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-4">
                                    <div class="flex items-center bg-white rounded-xl border border-gray-200 p-1">
                                        <input type="number" 
                                               name="quantity"
                                               value="{{ $stock->quantity }}" 
                                               class="w-16 border-none bg-transparent text-center font-black text-gray-900 focus:ring-0 p-2"
                                               min="0">
                                    </div>
                                    <span class="text-[10px] font-black uppercase tracking-widest {{ $stock->quantity <= 0 ? 'text-red-500' : 'text-gray-400' }}">Dispo</span>
                                    <button type="submit" class="p-3 bg-white hover:bg-black hover:text-white text-gray-400 rounded-xl transition-all border border-gray-100 shadow-sm group">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        @empty
                            <div class="text-center py-20 text-gray-400 italic font-medium">Configurez vos modèles de bouteilles pour commencer.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Recent Reservations (Right Column) -->
            <div class="space-y-8">
                <div class="bg-black rounded-[2.5rem] p-4 md:p-8 shadow-2xl text-white">
                    <div class="flex justify-between items-center mb-8 px-2">
                        <h2 class="text-xl font-black uppercase tracking-tight italic">Activités <span class="text-red-500">Récentes</span></h2>
                    </div>

                    <div class="space-y-6">
                        @forelse($recentReservations as $res)
                            <div class="flex flex-col p-4 hover:bg-white/5 rounded-3xl transition-colors group">
                                <div class="flex gap-4">
                                    <div class="flex-shrink-0">
                                        <img src="{{ $res->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($res->user->name).'&background=333&color=fff' }}" 
                                             class="w-10 h-10 rounded-full border border-white/10 p-0.5 object-cover" 
                                             alt="User Profile">
                                    </div>
                                    <div class="flex-grow min-w-0">
                                        <div class="flex justify-between items-start">
                                            <p class="text-[10px] font-black uppercase tracking-widest {{ $res->status === 'pending' ? 'text-red-500' : 'text-green-500' }} mb-1">{{ $res->status }}</p>
                                            <span class="text-[9px] text-gray-600 font-bold uppercase tracking-tighter">{{ $res->created_at->diffForHumans() }}</span>
                                        </div>
                                        <h5 class="text-sm font-bold truncate tracking-tight">{{ $res->user->name }}</h5>
                                        <p class="text-[10px] font-medium text-gray-500 tracking-wide mt-1">Réserve: <span class="text-white">{{ $res->stock->gasModel->name }}</span></p>
                                    </div>
                                </div>
                                
                                @if($res->status === 'pending')
                                    <div class="mt-4 flex gap-2">
                                        <form action="{{ route('reservations.confirm', $res) }}" method="POST" class="flex-1">
                                            @csrf
                                            <button type="submit" class="w-full py-2.5 bg-red-600 hover:bg-red-700 text-white text-[9px] font-black uppercase tracking-widest rounded-xl transition-all">
                                                Confirmer
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center py-10 text-gray-600 italic text-sm">Aucune activité récente.</div>
                        @endforelse
                    </div>

                    <div class="mt-8 pt-6 border-t border-white/5">
                        <a href="{{ route('reservations.index') }}" class="block text-center text-[10px] font-black uppercase tracking-[0.3em] text-gray-500 hover:text-white transition-colors">
                            Voir toutes les réservations
                        </a>
                    </div>
                </div>

                <!-- Premium Ad / Subscription -->
                <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm relative overflow-hidden group">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-50 rounded-full opacity-50 group-hover:scale-150 transition-all duration-700"></div>
                    <div class="relative z-10">
                        <p class="text-[10px] font-black uppercase tracking-widest text-red-600 mb-2">ProxyGaz PREMIUM</p>
                         <h4 class="text-lg font-black text-gray-900 tracking-tight leading-tight mb-4 uppercase italic">Augmentez vos <span class="text-red-500">Ventes</span></h4>
                         <p class="text-xs text-gray-500 font-medium leading-relaxed mb-6">Passez en version PRO pour être premier dans les recherches et attirer plus de clients.</p>
                         <button class="w-full py-4 bg-gray-900 text-white text-[10px] font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-black transition-all">S'abonner maintenant</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
