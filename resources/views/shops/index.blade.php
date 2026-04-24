<x-app-layout>
    <div x-data="{ 
        activeCity: 'all',
        shops: {{ $shops->toJson() }},
        get filteredShops() {
            if (this.activeCity === 'all') return this.shops;
            return this.shops.filter(s => s.city === this.activeCity)
        }
    }" class="pb-12 space-y-10">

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
                <a :href="`/shops/${shop.id}`"
                    class="group bg-white rounded-[2.5rem] border border-gray-100 p-5 shadow-sm hover:shadow-2xl hover:shadow-gray-200/50 transition-all duration-500 cursor-pointer block"
                >
                    <div class="relative aspect-[4/3] rounded-[1.8rem] bg-gray-50 overflow-hidden mb-6">
                        <img :src="shop.image_url" :alt="shop.name" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div x-show="shop.is_premium" class="absolute top-5 left-5 px-3 py-1.5 bg-amber-400 text-black text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg">
                            Premium
                        </div>
                    </div>
                    
                    <div class="px-2 space-y-1.5">
                        <div class="flex items-center justify-between">
                            <span class="text-[9px] font-extrabold text-red-600 uppercase tracking-widest" x-text="shop.city"></span>
                            <div class="flex items-center gap-1">
                                <span class="h-1 w-1 rounded-full bg-green-500"></span>
                                <span class="text-[9px] font-bold text-gray-400 uppercase tracking-widest">En ligne</span>
                            </div>
                        </div>
                        <h3 class="text-lg md:text-xl font-bold text-gray-900 tracking-tight leading-tight" x-text="shop.name"></h3>
                        <div class="flex items-center gap-2 text-gray-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            </svg>
                            <p class="text-[11px] font-medium" x-text="shop.neighborhood"></p>
                        </div>
                    </div>

                    <div class="mt-8 pt-5 border-t border-gray-50 flex items-center justify-between px-2">
                         <div class="flex -space-x-1">
                            <div class="h-5 w-5 rounded-full bg-gray-100 border-2 border-white"></div>
                            <div class="h-5 w-5 rounded-full bg-gray-50 border-2 border-white"></div>
                         </div>
                         <div class="text-[10px] font-black uppercase tracking-widest text-gray-900 group-hover:text-red-600 transition-colors">
                            Voir le stock →
                         </div>
                    </div>
                </a>
            </template>
        </div>
    </div>

    <style>
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</x-app-layout>
