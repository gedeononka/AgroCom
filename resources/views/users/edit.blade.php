<x-app-layout>
    <div class="py-8 max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">Modifier utilisateur</h1>

        <form action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block mb-1">Nom</label>
                <input type="text" name="name" value="{{ $user->name }}" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block mb-1">Email</label>
                <input type="email" name="email" value="{{ $user->email }}" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block mb-1">Téléphone</label>
                <input type="text" name="telephone" value="{{ $user->telephone }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block mb-1">Rôle</label>
                <select name="role" class="w-full border rounded p-2">
                    <option value="admin" {{ $user->hasRole('admin') ? 'selected' : '' }}>Admin</option>
                    <option value="producteur" {{ $user->hasRole('producteur') ? 'selected' : '' }}>Producteur</option>
                    <option value="acheteur" {{ $user->hasRole('acheteur') ? 'selected' : '' }}>Acheteur</option>
                </select>
            </div>

            <div>
                <label class="block mb-1">Bloqué</label>
                <select name="blocked" class="w-full border rounded p-2">
                    <option value="0" {{ !$user->blocked ? 'selected' : '' }}>Non</option>
                    <option value="1" {{ $user->blocked ? 'selected' : '' }}>Oui</option>
                </select>
            </div>

            <button type="submit" class=" text-white text-sm rounded hover:bg-green-600 transition duration-300"
                           style="background-color: #10b981 !important;">Mettre à jour</button>
            <a href="{{ route('users.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Annuler</a>
        </form>
    </div>
</x-app-layout>
