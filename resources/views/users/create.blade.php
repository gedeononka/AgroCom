<x-app-layout>
    <div class="py-8 max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Ajouter un utilisateur</h1>

        @if ($errors->any())
            <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.store') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label class="block mb-1 font-semibold">Nom</label>
                <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-semibold">Téléphone</label>
                <input type="text" name="telephone" value="{{ old('telephone') }}" class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block mb-1 font-semibold">Mot de passe</label>
                <input type="password" name="password" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-semibold">Confirmation du mot de passe</label>
                <input type="password" name="password_confirmation" class="w-full border rounded p-2" required>
            </div>

            <div>
                <label class="block mb-1 font-semibold">Rôle</label>
                <select name="role" class="w-full border rounded p-2" required>
                    @foreach ($roles as $role)
                        <option value="{{ $role }}">{{ ucfirst($role) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 mt-4">
                <button type="submit" class=" text-white text-sm rounded hover:bg-green-600 transition duration-300"
                           style="background-color: #10b981 !important;">Enregistrer
                </button>
                <a href="{{ route('users.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded transition">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</x-app-layout>
