<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-gray-900 leading-tight tracking-tight uppercase italic">
            Mon <span class="text-red-600">Profil</span>
        </h2>
    </x-slot>

    <div class="py-12 space-y-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            <div class="p-8 bg-white border border-gray-100 shadow-sm rounded-[2.5rem]">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            @if(!Auth::user()->google_id)
                <div class="p-8 bg-white border border-gray-100 shadow-sm rounded-[2.5rem]">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            @else
                <div class="p-8 bg-gray-50 border border-dashed border-gray-200 rounded-[2.5rem]">
                    <div class="flex items-center gap-4 text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 00-2-2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <p class="text-xs font-black uppercase tracking-widest">Le changement de mot de passe est géré par Google.</p>
                    </div>
                </div>
            @endif

            <div class="p-8 bg-white border border-gray-100 shadow-sm rounded-[2.5rem]">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
