<x-guest-layout 
    title="Vérifiez votre email" 
    subtitle="Merci de vous être inscrit ! Avant de commencer, pourriez-vous vérifier votre adresse email en cliquant sur le lien que nous venons de vous envoyer ?">

    @if (session('status') == 'verification-link-sent')
        <div class="mb-6 font-bold text-sm text-green-600 bg-green-50 p-4 rounded-xl border border-green-100 uppercase tracking-tighter">
            {{ __('Un nouveau lien de vérification a été envoyé à l\'adresse email fournie lors de votre inscription.') }}
        </div>
    @endif

    <div class="mt-6 flex flex-col gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button class="w-full justify-center">
                {{ __('Renvoyer l\'email de vérification') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="flex justify-center">
            @csrf
            <button type="submit" class="underline text-sm text-gray-600 hover:text-red-600 font-bold uppercase tracking-widest text-[10px]">
                {{ __('Se déconnecter') }}
            </button>
        </form>
    </div>
</x-guest-layout>
