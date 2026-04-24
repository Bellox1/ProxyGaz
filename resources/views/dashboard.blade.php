<x-app-layout>
    <div x-data="{ 
        activeCity: 'all',
        selectedShop: null,
        shops: {{ $shops->toJson() }},
        get filteredShops() {
            if (this.activeCity === 'all') return this.shops;
            return this.shops.filter(s => s.city === this.activeCity)
        }
    }" class="pb-12">
        
        <!-- MAIN VIEW: City Filter & Shops Grid -->
        <div x-show="!selectedShop" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0" class="space-y-10">
            <!-- Header & City Tabs -->
            <div class="space-y-8">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6">
                    <div class="space-y-1">
                        <h1 class="text-3xl font-black text-gray-900 tracking-tight">Où est votre <span class="text-red-600">Gaz</span> aujourd'hui ?</h1>
                        <p class="text-gray-500 font-medium tracking-tight">Explorez toutes les boutiques ou filtrez par ville</p>
                    </div>
                    
                    <div class="flex items-center gap-2 p-1.5 bg-gray-100 rounded-2xl overflow-x-auto no-scrollbar">
                        <button 
                            @click="activeCity = 'all'"
                            :class="activeCity === 'all' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'"
                            class="px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-widest transition-all whitespace-nowrap"
                        >
                            Toutes les villes
                        </button>
                        @foreach($cities as $city)
                            <button 
                                @click="activeCity = '{{ $city }}'"
                                :class="activeCity === '{{ $city }}' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-700'"
                                class="px-5 py-2.5 rounded-xl text-xs font-bold uppercase tracking-widest transition-all whitespace-nowrap"
                            >
                                {{ $city }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Shops Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <template x-for="shop in filteredShops" :key="shop.id">
                    <div 
                        @click="selectedShop = shop; window.scrollTo({top: 0, behavior: 'smooth'})"
                        class="group bg-white rounded-[2.5rem] border border-gray-100 p-5 shadow-sm hover:shadow-2xl hover:shadow-gray-200/50 transition-all duration-500 cursor-pointer"
                    >
                        <div class="relative aspect-[16/11] rounded-[1.8rem] bg-gray-50 overflow-hidden mb-6">
                            <img :src="shop.image_url" :alt="shop.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            <div x-show="shop.is_premium" class="absolute top-5 left-5 px-3 py-1 bg-amber-400 text-black text-[9px] font-black uppercase tracking-widest rounded-full shadow-lg">
                                Premium
                            </div>
                        </div>
                        
                        <div class="px-2 space-y-2">
                            <div class="flex items-center justify-between">
                                <span class="text-[10px] font-bold text-red-600 uppercase tracking-widest" x-text="shop.city"></span>
                                <div class="flex items-center gap-1.5">
                                    <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                    <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">En ligne</span>
                                </div>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 tracking-tight" x-text="shop.name"></h3>
                            <div class="flex items-center gap-2 text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                </svg>
                                <p class="text-xs font-medium" x-text="shop.neighborhood"></p>
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-50 flex items-center justify-between px-2">
                             <div class="flex -space-x-1">
                                <div class="h-6 w-6 rounded-full bg-gray-100 border-2 border-white"></div>
                                <div class="h-6 w-6 rounded-full bg-gray-50 border-2 border-white"></div>
                             </div>
                             <div class="text-xs font-bold text-gray-900 group-hover:text-red-600 transition-colors">
                                Voir le stock →
                             </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- DETAILED VIEW: Full View of a Shop -->
        <div x-show="selectedShop" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-12" x-transition:enter-end="opacity-100 translate-x-0" class="space-y-12">
            <!-- Back Navigation -->
            <button @click="selectedShop = null" class="group flex items-center gap-3 text-gray-400 hover:text-gray-900 transition-colors">
                <div class="h-10 w-10 flex items-center justify-center rounded-xl bg-gray-100 group-hover:bg-black group-hover:text-white transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                </div>
                <span class="text-xs font-bold uppercase tracking-widest">Retour aux boutiques</span>
            </button>

            <!-- Shop Hero -->
            <div class="relative h-64 md:h-80 rounded-[3rem] overflow-hidden bg-gray-900 shadow-2xl">
                <img :src="selectedShop?.image_url" class="absolute inset-0 w-full h-full object-cover opacity-60">
                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>
                
                <div class="absolute bottom-10 left-10 md:left-16 space-y-4">
                    <div class="flex items-center gap-4">
                        <template x-if="selectedShop?.is_premium">
                            <span class="px-4 py-1.5 bg-amber-400 text-black text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg">Premium Vendor</span>
                        </template>
                        <span class="text-white/60 text-xs font-bold uppercase tracking-widest" x-text="selectedShop?.city + ' • ' + selectedShop?.neighborhood"></span>
                    </div>
                    <h2 class="text-4xl md:text-6xl font-black text-white tracking-tighter" x-text="selectedShop?.name"></h2>
                    <div class="flex items-center gap-3 text-white/80">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        </svg>
                        <p class="text-base font-medium" x-text="selectedShop?.address"></p>
                    </div>
                </div>
            </div>

            <!-- Shop Content Area -->
            <div class="grid lg:grid-cols-3 gap-12">
                <!-- Stock Listing (Left/Main) -->
                <div class="lg:col-span-2 space-y-8">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-black text-gray-900 tracking-tight">Modèles disponibles</h3>
                        <div class="h-px flex-grow mx-8 bg-gray-100 font-medium"></div>
                    </div>

                    <!-- Stock Grid (if has stock) -->
                    <template x-if="selectedShop?.stocks?.length > 0">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <template x-for="stock in selectedShop?.stocks" :key="stock.id">
                                <div class="bg-white rounded-[2rem] p-6 border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 group">
                                    <div class="flex gap-6">
                                        <div class="h-24 w-24 rounded-2xl bg-gray-50 overflow-hidden flex-none">
                                            <img :src="stock.gas_model.image_url" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                        </div>
                                        <div class="flex flex-col justify-between py-1">
                                            <div>
                                                <p class="text-[10px] font-bold text-red-600 uppercase tracking-widest" x-text="stock.gas_model.brand"></p>
                                                <h4 class="text-lg font-bold text-gray-900 tracking-tight" x-text="stock.gas_model.name"></h4>
                                            </div>
                                            <div class="flex items-baseline gap-1">
                                                <span class="text-sm font-bold text-gray-400">Poids:</span>
                                                <span class="text-sm font-bold text-gray-900" x-text="stock.gas_model.weight + 'kg'"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-8 flex items-center justify-between">
                                        <div class="space-y-1">
                                            <p class="text-2xl font-black text-gray-900 tracking-tighter" x-text="stock.price + ' FCFA'"></p>
                                            <div class="flex items-center gap-1.5">
                                                <div :class="stock.quantity > 0 ? 'bg-green-500' : 'bg-red-500'" class="h-1.5 w-1.5 rounded-full"></div>
                                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest" x-text="stock.quantity > 0 ? stock.quantity + ' unités' : 'Rupture'"></p>
                                            </div>
                                        </div>
                                        <button class="h-12 px-6 bg-black text-white text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-red-600 transition-colors shadow-lg">
                                            Commander
                                        </button>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>

                    <!-- Empty State (no stock) -->
                    <template x-if="!selectedShop?.stocks?.length">
                        <div class="flex flex-col items-center justify-center py-20 bg-white rounded-[2.5rem] border border-dashed border-gray-200">
                            <div class="h-20 w-20 rounded-full bg-gray-50 flex items-center justify-center text-gray-300 mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <p class="text-lg font-black text-gray-400 uppercase tracking-tighter">Pas de gaz pour le moment</p>
                            <p class="text-sm text-gray-300 font-medium mt-2">Cette boutique n'a pas encore de stock disponible.</p>
                        </div>
                    </template>
                </div>

                <!-- Shop Sidebar (Right) -->
                <div class="space-y-8">
                    <div class="bg-white rounded-[2.5rem] p-8 border border-gray-100 shadow-sm space-y-8">
                        <div class="space-y-4">
                            <h4 class="text-sm font-black uppercase tracking-widest text-gray-900">À propos de la boutique</h4>
                            <p class="text-sm text-gray-500 leading-relaxed font-medium">
                                Cette boutique est un partenaire certifié ProxyGaz assurant une disponibilité régulière de bouteilles de gaz domestique.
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
                                    <p class="text-sm font-black text-gray-900 mt-0.5" x-text="selectedShop?.phone || '+229 00 00 00 00'"></p>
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
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</x-app-layout>
