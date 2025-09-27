<x-app-layout>
    <div class="py-8 max-w-4xl mx-auto">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl font-bold">Liste des utilisateurs</h1>
            <a href="{{ route('users.create') }}" 
                           class="inline-block px-3 py-1 bg-gray-500 text-white text-sm rounded hover:bg-gray-600 transition duration-300">
                Ajouter un utilisateur
            </a>
        </div>

        <table class="min-w-full bg-white rounded-2xl shadow overflow-hidden">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2">ID</th>
                    <th class="px-4 py-2">Nom</th>
                    <th class="px-4 py-2">Email</th>
                    <th class="px-4 py-2">Rôle</th>
                    <th class="px-4 py-2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="border-b">
                        <td class="px-4 py-2">{{ $user->id }}</td>
                        <td class="px-4 py-2">{{ $user->name }}</td>
                        <td class="px-4 py-2">{{ $user->email }}</td>
                        <td class="px-4 py-2">{{ $user->roles->pluck('name')->join(', ') }}</td>
                        <td class="px-4 py-2 flex gap-2">

                            <div class="flex gap-2 items-center">
                        <!-- Voir -->
                        <a href="{{ route('users.show', $user->id) }}" 
                           class="inline-block px-3 py-1 bg-gray-500 text-white text-sm rounded hover:bg-gray-600 transition duration-300">
                           {{ __('Voir') }}
                        </a>

                        <!-- Modifier (couleur verte) -->
                        <a href="{{ route('users.edit', $user->id) }}" 
                           class="inline-block px-3 py-1 bg-green-500 text-white text-sm rounded hover:bg-green-600 transition duration-300"
                           style="background-color: #10b981 !important;">
                           {{ __('Modifier') }}
                        </a>

                        <!-- Supprimer -->
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" 
                              class="inline-block"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"  
                                class="inline-block px-3 py-1 bg-green-500 text-white text-sm rounded hover:bg-green-600 transition duration-300"
                                 style="background-color: #ef4444 !important;">
                                {{ __('supprimer') }}
                            </button>
                        </form>
                    

                            @if(!$user->blocked)
                                <form action="{{ route('users.block', $user->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" 
                           class="inline-block px-3 py-1 bg-gray-500 text-white text-sm rounded hover:bg-gray-600 transition duration-300">
                                        Bloquer
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('users.unblock', $user->id) }}" method="POST" class="inline-block">
                                    @csrf
                                    <button type="submit" 
                           class="inline-block px-3 py-1 bg-gray-500 text-white text-sm rounded hover:bg-gray-600 transition duration-300">
                                        Débloquer
                                    </button>
                                </form>
                            @endif
                         </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
