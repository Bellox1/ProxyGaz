<x-app-layout>
    <div class="space-y-12 pb-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="space-y-1">
                <h1 class="text-3xl font-black text-gray-900 tracking-tight">Mes <span class="text-red-600">Réservations</span></h1>
                <p class="text-gray-500 font-medium tracking-tight">Suivez vos commandes en cours et votre historique.</p>
            </div>
            
            <div class="flex items-center gap-4">
                <a href="{{ route('shops.index') }}" class="px-6 py-3 bg-black text-white text-xs font-black uppercase tracking-widest rounded-xl hover:bg-gray-800 transition-all shadow-lg">
                    Nouvelle réservation
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="p-4 bg-green-50 border border-green-100 text-green-600 rounded-2xl text-xs font-bold uppercase tracking-widest">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 bg-red-50 border border-red-100 text-red-600 rounded-2xl text-xs font-bold uppercase tracking-widest">
                {{ session('error') }}
            </div>
        @endif

        @if($reservations->count() > 0)
            <div class="grid grid-cols-1 gap-6">
                @foreach($reservations as $reservation)
                    <div class="bg-white rounded-[2.5rem] border border-gray-100 p-8 shadow-sm hover:shadow-xl transition-all duration-500">
                        <div class="flex flex-col md:flex-row gap-8 items-center">
                            <!-- Shop Image -->
                            <div class="h-24 w-24 rounded-[1.5rem] bg-gray-50 overflow-hidden flex-none border border-gray-100">
                                <img src="{{ $reservation->gasModel->image_url }}" alt="{{ $reservation->gasModel->name }}" class="w-full h-full object-cover">
                            </div>
                            
                            <!-- Info -->
                            <div class="flex-grow space-y-2 text-center md:text-left">
                                <div class="flex items-center justify-center md:justify-start gap-3">
                                    <span class="px-3 py-1 bg-gray-100 text-gray-500 text-[9px] font-black uppercase tracking-widest rounded-full">
                                        #{{ $reservation->id }}
                                    </span>
                                    @php
                                        $statusClasses = [
                                            'pending' => 'bg-amber-100 text-amber-600',
                                            'confirmed' => 'bg-blue-100 text-blue-600',
                                            'completed' => 'bg-green-100 text-green-600',
                                            'cancelled' => 'bg-red-100 text-red-600',
                                        ];
                                        $statusLabels = [
                                            'pending' => 'En attente',
                                            'confirmed' => 'Confirmée',
                                            'completed' => 'Terminée',
                                            'cancelled' => 'Annulée',
                                        ];
                                    @endphp
                                    <span class="px-3 py-1 {{ $statusClasses[$reservation->status] }} text-[9px] font-black uppercase tracking-widest rounded-full">
                                        {{ $statusLabels[$reservation->status] }}
                                    </span>
                                </div>
                                <h3 class="text-xl font-black text-gray-900 tracking-tight">
                                    {{ $reservation->gasModel->brand }} {{ $reservation->gasModel->name }} ({{ $reservation->gasModel->weight }}kg)
                                </h3>
                                <p class="text-sm font-bold text-gray-400">
                                    Boutique: <span class="text-gray-900">{{ $reservation->shop->name }}</span>
                                </p>
                            </div>

                            <!-- Pricing -->
                            <div class="flex-none text-center md:text-right space-y-1">
                                <p class="text-2xl font-black text-gray-900 tracking-tighter">{{ number_format($reservation->total_price, 0, ',', ' ') }} FCFA</p>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Quantité: {{ $reservation->quantity }}</p>
                            </div>

                            <!-- Actions -->
                            <div class="flex-none">
                                @if($reservation->status === 'pending')
                                    <form action="{{ route('reservations.cancel', $reservation) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-6 py-3 border border-red-100 text-red-600 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-red-600 hover:text-white transition-all">
                                            Annuler
                                        </button>
                                    </form>
                                @else
                                    <button disabled class="px-6 py-3 bg-gray-50 text-gray-300 text-[10px] font-black uppercase tracking-widest rounded-xl cursor-not-allowed">
                                        {{ $statusLabels[$reservation->status] }}
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Footer Info -->
                        <div class="mt-8 pt-6 border-t border-gray-50 flex flex-col md:flex-row justify-between gap-4">
                            <div class="flex items-center gap-6 text-[10px] font-bold uppercase tracking-widest text-gray-400">
                                <div class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 00-2 2z" />
                                    </svg>
                                    Fait le: {{ $reservation->created_at->format('d/m/Y H:i') }}
                                </div>
                                @if($reservation->status === 'pending' && $reservation->expires_at)
                                    <div class="flex items-center gap-2 text-amber-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Expire à: {{ $reservation->expires_at->format('H:i') }}
                                    </div>
                                @endif
                            </div>
                            <div class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                </svg>
                                {{ $reservation->shop->address }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-32 bg-white rounded-[3rem] border border-dashed border-gray-200">
                <div class="h-24 w-24 rounded-full bg-gray-50 flex items-center justify-center text-gray-200 mb-8">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-black text-gray-900 tracking-tight">Aucune réservation</h3>
                <p class="text-sm text-gray-400 font-medium mt-2">Vous n'avez pas encore effectué de réservation de gaz.</p>
                <a href="{{ route('shops.index') }}" class="mt-8 px-8 py-4 bg-black text-white text-xs font-black uppercase tracking-widest rounded-2xl hover:bg-red-600 transition-all shadow-xl shadow-gray-200">
                    Trouver du gaz maintenant
                </a>
            </div>
        @endif
    </div>
</x-app-layout>
