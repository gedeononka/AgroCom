<x-app-layout>
    <div class="py-8 max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">Profil utilisateur</h1>

        <div class="bg-white p-6 rounded-2xl shadow">
            <p><span class="font-semibold">Nom :</span> {{ $user->name }}</p>
            <p><span class="font-semibold">Email :</span> {{ $user->email }}</p>
            <p><span class="font-semibold">Téléphone :</span> {{ $user->telephone ?? '-' }}</p>
            <p><span class="font-semibold">Rôle :</span> {{ $user->roles->pluck('name')->join(', ') }}</p>
            <p><span class="font-semibold">Bloqué :</span> {{ $user->blocked ? 'Oui' : 'Non' }}</p>

            <div class="mt-4 flex gap-2">
                <a href="{{ route('users.edit', $user->id) }}"                                           class="inline-block px-3 py-1 bg-gray-500 text-white text-sm rounded hover:bg-gray-600 transition duration-300">

Modifier</a>
                <a href="{{ route('users.index') }}"
class=" text-white text-sm rounded hover:bg-green-600 transition duration-300"
                           style="background-color: #10b981 !important;">                      Retour                                           

            </div>
        </div>
    </div>
</x-app-layout>
