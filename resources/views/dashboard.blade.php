<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @php
                    $user = auth()->user();
                @endphp

                {{-- Admin Dashboard --}}
                @if($user->role === 'admin')
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Total Clients</h3>
                        <p class="text-2xl">{{ \App\Models\Utilisateur::where('role','client')->count() }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Total Exécutants</h3>
                        <p class="text-2xl">{{ \App\Models\Utilisateur::where('role','executant')->count() }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Total Missions</h3>
                        <p class="text-2xl">{{ \App\Models\Mission::count() }}</p>
                    </div>
                @endif

                {{-- Client Dashboard --}}
                @if($user->role === 'client')
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Mes Missions</h3>
                        <p class="text-2xl">{{ $user->missions()->count() }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Offres Reçues</h3>
                        <p class="text-2xl">{{ $user->missions()->with('offres')->get()->sum(fn($m) => $m->offres->count()) }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Paiements</h3>
                        <p class="text-2xl">{{ $user->payements()->count() }}</p>
                    </div>
                @endif

                {{-- Exécutant Dashboard --}}
                @if($user->role === 'executant')
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Mes Offres</h3>
                        <p class="text-2xl">{{ $user->offres()->count() }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Missions en cours</h3>
                        <p class="text-2xl">{{ $user->missions()->where('status','en_cours')->count() }}</p>
                    </div>
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h3 class="text-lg font-semibold mb-2">Paiements reçus</h3>
                        <p class="text-2xl">{{ $user->payements()->where('status','payee')->count() }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
