<x-app-layout>
    <div class="max-w-3xl mx-auto py-12">
        <!-- Header -->
        <div class="mb-12 text-center">
            <h1 class="text-4xl font-black text-gray-900 tracking-tighter uppercase italic">Ajouter du <span class="text-red-600">Stock</span></h1>
            <p class="text-gray-500 font-medium mt-3">Choisissez un modèle de bouteille à ajouter à votre inventaire.</p>
        </div>

        <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100">
            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 rounded-2xl border border-red-100 flex items-center gap-3">
                    <div class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                    <p class="text-xs font-black text-red-700 uppercase tracking-widest">{{ session('error') }}</p>
                </div>
            @endif

            <form action="{{ route('stocks.store') }}" method="POST" class="space-y-8">
                @csrf

                <!-- Gas Model Selection -->
                <div>
                    <x-input-label for="gas_model_id" :value="__('Modèle de bouteille')" />
                    <select id="gas_model_id" name="gas_model_id" class="mt-1 block w-full border-gray-300 focus:border-red-600 focus:ring-red-600 rounded-xl shadow-sm py-3 px-4" required>
                        <option value="">Sélectionnez un modèle</option>
                        @foreach($availableModels as $model)
                            <option value="{{ $model->id }}" {{ old('gas_model_id') == $model->id ? 'selected' : '' }}>
                                {{ $model->name }} {{ $model->brand ? '- ' . $model->brand : '' }} ({{ $model->weight }}kg)
                            </option>
                        @endforeach
                    </select>
                    <x-input-error class="mt-2" :messages="$errors->get('gas_model_id')" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Price -->
                    <div>
                        <x-input-label for="price" :value="__('Prix de vente (FCFA)')" />
                        <x-text-input id="price" name="price" type="number" class="mt-1 block w-full" :value="old('price')" required placeholder="Ex: 5000" />
                        <x-input-error class="mt-2" :messages="$errors->get('price')" />
                    </div>

                    <!-- Quantity -->
                    <div>
                        <x-input-label for="quantity" :value="__('Quantité initiale')" />
                        <x-text-input id="quantity" name="quantity" type="number" class="mt-1 block w-full" :value="old('quantity', 0)" required placeholder="Ex: 10" />
                        <x-input-error class="mt-2" :messages="$errors->get('quantity')" />
                    </div>
                </div>

                <div class="pt-6">
                    @if($availableModels->isEmpty())
                        <div class="text-center p-6 bg-gray-50 rounded-2xl border border-dashed border-gray-200">
                            <p class="text-sm font-medium text-gray-500">Tous les modèles disponibles sont déjà dans votre stock.</p>
                        </div>
                    @else
                        <button type="submit" class="w-full py-5 bg-black text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-red-600 transition-all shadow-xl shadow-gray-200">
                            Ajouter au stock
                        </button>
                    @endif
                    
                    <div class="mt-4 text-center">
                        <a href="{{ route('dashboard') }}" class="text-[10px] font-black uppercase text-gray-400 hover:text-red-500 tracking-widest transition-colors">
                            Annuler et retourner au dashboard
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
