<x-app-layout>
    <div class="max-w-3xl mx-auto py-12">
        <!-- Header -->
        <div class="mb-12 text-center">
            <h1 class="text-4xl font-black text-gray-900 tracking-tighter uppercase italic">Editer <span class="text-red-600">Boutique</span></h1>
            <p class="text-gray-500 font-medium mt-3">Mettez à jour les informations de votre point de vente.</p>
        </div>

        <div class="bg-white rounded-[2.5rem] p-10 shadow-sm border border-gray-100">
            <form action="{{ route('shops.update', $shop) }}" method="POST" class="space-y-8">
                @csrf
                @method('PATCH')

                <!-- Shop Name -->
                <div>
                    <x-input-label for="name" :value="__('Nom de la boutique')" />
                    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $shop->name)" required autofocus placeholder="Ex: Ma Boutique de Gaz" />
                    <x-input-error class="mt-2" :messages="$errors->get('name')" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- City -->
                    <div>
                        <x-input-label for="city" :value="__('Ville')" />
                        <select id="city" name="city" class="mt-1 block w-full border-gray-300 focus:border-red-600 focus:ring-red-600 rounded-xl shadow-sm py-3 px-4" required>
                            @foreach($cities as $city)
                                <option value="{{ $city }}" {{ old('city', $shop->city) == $city ? 'selected' : '' }}>{{ $city }}</option>
                            @endforeach
                        </select>
                        <x-input-error class="mt-2" :messages="$errors->get('city')" />
                    </div>

                    <!-- Neighborhood -->
                    <div>
                        <x-input-label for="neighborhood" :value="__('Quartier')" />
                        <x-text-input id="neighborhood" name="neighborhood" type="text" class="mt-1 block w-full" :value="old('neighborhood', $shop->neighborhood)" placeholder="Ex: Akpakpa" />
                        <x-input-error class="mt-2" :messages="$errors->get('neighborhood')" />
                    </div>
                </div>

                <!-- Address -->
                <div>
                    <x-input-label for="address" :value="__('Adresse complète')" />
                    <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address', $shop->address)" required placeholder="Ex: Rue 123, en face de la pharmacie" />
                    <x-input-error class="mt-2" :messages="$errors->get('address')" />
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Phone -->
                    <div>
                        <x-input-label for="phone" :value="__('Téléphone de contact')" />
                        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $shop->phone)" required placeholder="Ex: +229 01..." />
                        <x-input-error class="mt-2" :messages="$errors->get('phone')" />
                    </div>

                    <!-- Image URL (Optional) -->
                    <div>
                        <x-input-label for="image_url" :value="__('Lien image (Optionnel)')" />
                        <x-text-input id="image_url" name="image_url" type="url" class="mt-1 block w-full" :value="old('image_url', $shop->image_url)" placeholder="https://..." />
                        <x-input-error class="mt-2" :messages="$errors->get('image_url')" />
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <x-input-label for="description" :value="__('Description (Optionnel)')" />
                    <textarea id="description" name="description" rows="4" class="mt-1 block w-full border-gray-300 focus:border-red-600 focus:ring-red-600 rounded-xl shadow-sm">{{ old('description', $shop->description) }}</textarea>
                    <x-input-error class="mt-2" :messages="$errors->get('description')" />
                </div>

                <div class="pt-6">
                    <button type="submit" class="w-full py-5 bg-black text-white text-xs font-black uppercase tracking-[0.2em] rounded-2xl hover:bg-red-600 transition-all shadow-xl shadow-gray-200">
                        Enregistrer les modifications
                    </button>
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
