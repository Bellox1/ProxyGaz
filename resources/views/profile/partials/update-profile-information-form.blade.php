<section>
    <header>
        <h2 class="text-lg font-black text-gray-900 uppercase tracking-tight">
            Informations du compte
        </h2>

        <p class="mt-1 text-sm text-gray-500 font-medium">
            Mettez à jour les informations de votre profil et votre adresse e-mail.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" :value="__('Nom complet')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        @if($user->role !== 'client')
            <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                <p class="text-[10px] font-black uppercase tracking-widest text-gray-400 mb-1">Rôle actuel</p>
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 bg-red-600 text-white text-[10px] font-black uppercase tracking-widest rounded-full shadow-lg shadow-red-100">
                        {{ $user->role === 'seller' ? 'Vendeur' : 'Administrateur' }}
                    </span>
                    <p class="text-xs text-gray-500 font-medium italic">Accès professionnel activé</p>
                </div>
            </div>
        @endif

        <div>
            <x-input-label for="email" :value="__('Adresse E-mail')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full {{ $user->google_id ? 'bg-gray-50 text-gray-400' : '' }}" :value="old('email', $user->email)" required autocomplete="username" :readonly="$user->google_id" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        Votre adresse e-mail n'est pas vérifiée.

                        <button form="send-verification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Cliquez ici pour renvoyer l'e-mail de vérification.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            Un nouveau lien de vérification a été envoyé à votre adresse e-mail.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="px-8 py-3 bg-black text-white text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-red-600 transition-all shadow-lg shadow-gray-100">
                Enregistrer
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-xs font-bold text-green-600 uppercase tracking-widest"
                >Enregistré.</p>
            @endif
        </div>
    </form>
</section>
