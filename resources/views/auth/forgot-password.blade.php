<x-guest-layout 
    title="Mot de passe oublié ?" 
    subtitle="Pas de soucis. Indiquez-nous votre adresse email et nous vous enverrons un lien de réinitialisation.">

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Votre Adresse Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus placeholder="votre@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="pt-2">
            <x-primary-button class="w-full justify-center py-3.5 text-lg md:py-4 md:text-xl">
                {{ __('Envoyer le lien de réinitialisation') }}
            </x-primary-button>
        </div>

        <div class="flex items-center justify-center mt-6">
            <a class="text-sm text-gray-600 hover:text-red-600 font-bold flex items-center gap-2" href="{{ route('login') }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                {{ __('Retour à la connexion') }}
            </a>
        </div>
    </form>
</x-guest-layout>
