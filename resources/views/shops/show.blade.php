<x-app-layout>
    <div class="space-y-12 pb-12">
        <!-- Back Navigation -->
        <a href="{{ route('shops.index') }}" class="group inline-flex items-center gap-3 text-gray-400 hover:text-gray-900 transition-colors">
            <div class="h-10 w-10 flex items-center justify-center rounded-xl bg-gray-100 group-hover:bg-black group-hover:text-white transition-all">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
            </div>
            <span class="text-xs font-bold uppercase tracking-widest">Retour aux boutiques</span>
        </a>

        <!-- Shop Hero -->
        <div class="relative h-64 md:h-80 rounded-[3rem] overflow-hidden bg-gray-900 shadow-2xl">
            <img src="{{ $shop->image_url }}" alt="{{ $shop->name }}" class="absolute inset-0 w-full h-full object-cover opacity-60">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
            
            @if($shop->is_premium)
                <div class="absolute top-8 left-8 md:top-10 md:left-10 px-4 py-1.5 bg-amber-400 text-black text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg z-10">
                    Premium
                </div>
            @endif

            <div class="absolute bottom-10 left-10 md:left-16 space-y-3">
                <span class="text-white/60 text-[10px] md:text-xs font-bold uppercase tracking-[0.2em]">{{ $shop->city }} • {{ $shop->neighborhood }}</span>
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-black text-white tracking-tighter leading-none">{{ $shop->name }}</h1>
                <div class="flex items-center gap-2 text-white/80">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    </svg>
                    <p class="text-sm md:text-base font-medium">{{ $shop->address }}</p>
                </div>
            </div>
        </div>

        <!-- Shop Content Area -->
        <div class="grid lg:grid-cols-3 gap-12">
            <!-- Stock Listing (Left/Main) -->
            <div class="lg:col-span-2 space-y-8">
                <div class="flex items-center gap-6">
                    <h2 class="text-xl font-black text-gray-900 tracking-tight">Modèles disponibles</h2>
                    <div class="h-px flex-grow bg-gray-100"></div>
                </div>

                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-100 text-green-600 rounded-2xl text-xs font-bold uppercase tracking-widest">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-50 border border-red-100 text-red-600 rounded-2xl text-xs font-bold uppercase tracking-widest">
                        {{ session('error') }}
                    </div>
                @endif

                @if($shop->stocks->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($shop->stocks as $stock)
                            <div class="bg-white rounded-[2rem] p-6 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 group relative overflow-hidden">
                                <div class="flex items-start gap-6">
                                    <div class="h-28 w-28 rounded-2xl bg-gray-50 overflow-hidden flex-none border border-gray-50">
                                        <img src="{{ $stock->gasModel->image_url }}" alt="{{ $stock->gasModel->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    </div>
                                    <div class="flex flex-col justify-between h-28 py-1">
                                        <div>
                                            <p class="text-[9px] font-extrabold text-red-600 uppercase tracking-widest mb-1">{{ $stock->gasModel->brand }}</p>
                                            <h3 class="text-base md:text-lg font-bold text-gray-900 tracking-tight leading-tight">{{ $stock->gasModel->name }}</h3>
                                        </div>
                                        <div class="flex items-center gap-1.5 pt-2">
                                            <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Poids:</span>
                                            <span class="text-xs font-black text-gray-900">{{ $stock->gasModel->weight }}kg</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-8 flex items-end justify-between">
                                    <div class="space-y-1">
                                        @if(Auth::user()->is_premium)
                                            <p class="text-xl md:text-2xl font-black text-gray-900 tracking-tighter leading-none">{{ number_format($stock->price, 0, ',', ' ') }} FCFA</p>
                                            <div class="flex items-center gap-1.5">
                                                <div class="h-1.5 w-1.5 rounded-full {{ $stock->quantity > 0 ? 'bg-green-500' : 'bg-red-500' }}"></div>
                                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">
                                                    {{ $stock->quantity > 0 ? $stock->quantity . ' restant' : 'Rupture de stock' }}
                                                </p>
                                            </div>
                                        @else
                                            <p class="text-xl md:text-2xl font-black text-gray-900 tracking-tighter leading-none blur-[6px] select-none">9 999 FCFA</p>
                                            <div class="flex items-center gap-1.5">
                                                <div class="h-1.5 w-1.5 rounded-full bg-gray-200"></div>
                                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">Disponibilité masquée</p>
                                            </div>
                                        @endif
                                    </div>

                                    @if(Auth::user()->is_premium)
                                        @if($stock->quantity > 0)
                                            <form action="{{ route('reservations.store') }}" method="POST">
                                                @csrf
                                                <input type="hidden" name="shop_id" value="{{ $shop->id }}">
                                                <input type="hidden" name="gas_model_id" value="{{ $stock->gas_model_id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="h-11 px-5 bg-black text-white text-[9px] font-black uppercase tracking-[0.2em] rounded-xl hover:bg-red-600 transition-colors shadow-lg shadow-gray-200">
                                                    Réserver
                                                </button>
                                            </form>
                                        @else
                                            <button disabled class="h-11 px-5 bg-gray-100 text-gray-400 text-[9px] font-black uppercase tracking-[0.2em] rounded-xl cursor-not-allowed">
                                                Indisponible
                                            </button>
                                        @endif
                                    @else
                                        <form action="{{ route('subscribe') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="h-11 px-5 bg-amber-400 text-black text-[9px] font-black uppercase tracking-[0.2em] rounded-xl hover:bg-black hover:text-white transition-all shadow-lg shadow-amber-100 flex items-center justify-center">
                                                Devenir Premium
                                            </button>
                                        </form>
                                    @endif
                                </div>
                                
                                @if(!Auth::user()->is_premium)
                                    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-white via-white/80 to-transparent pointer-events-none group-hover:via-white/90 transition-all"></div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-20 bg-white rounded-[2.5rem] border border-dashed border-gray-200">
                        <div class="h-20 w-20 rounded-full bg-gray-50 flex items-center justify-center text-gray-300 mb-6">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <p class="text-lg font-black text-gray-400 uppercase tracking-tighter">Pas de gaz pour le moment</p>
                        <p class="text-sm text-gray-300 font-medium mt-2">Cette boutique n'a pas encore de stock disponible.</p>
                    </div>
                @endif
            </div>

            <!-- Shop Sidebar (Right) -->
            <div class="space-y-8">
                <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm space-y-8">
                    <div class="space-y-4">
                        <h4 class="text-sm font-black uppercase tracking-widest text-gray-900">À propos de la boutique</h4>
                        <p class="text-sm text-gray-500 leading-relaxed font-medium">
                            {{ $shop->description ?? 'Cette boutique est un partenaire certifié ProxyGaz assurant une disponibilité régulière de bouteilles de gaz domestique.' }}
                        </p>
                    </div>
                    
                    <div class="space-y-4 pt-8 border-t border-gray-100">
                        <div class="flex items-center gap-4">
                            <div class="h-12 w-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Contact Direct</p>
                                <p class="text-sm font-black text-gray-900 mt-0.5">{{ $shop->phone ?? '+229 00 00 00 00' }}</p>
                            </div>
                        </div>
                    </div>

                    <button class="w-full py-5 bg-red-600 text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.25em] hover:bg-black transition-all shadow-xl shadow-red-100">
                        Lancer l'itinéraire
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
