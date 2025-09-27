<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Welcome --}}
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-gray-800">
                           Bonjour <span class="text-blue-600">{{ Auth::user()->name }}</span> !
                        </h2>
                        <p class="text-gray-600 mt-2">
                            Voici les actions que vous pouvez effectuer :
                        </p>
                    </div>

                    {{-- Menu dynamique selon le rôle --}}
                    <nav class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                        {{-- Producteur --}}
                        @if(auth()->user()->hasRole('producteur'))
                            <a href="{{ route('produits.create') }}" 
                               class="flex items-center p-4 bg-green-50 rounded-2xl shadow hover:bg-green-100 transition">
                                <span class="text-2xl mr-3">➕</span>
                                <span class="font-semibold text-gray-700">Publier un produit</span>
                            </a>

                            <a href="{{ route('produits.index') }}" 
                               class="flex items-center p-4 bg-green-50 rounded-2xl shadow hover:bg-green-100 transition">
                                <span class="text-2xl mr-3">📦</span>
                                <span class="font-semibold text-gray-700">Mes produits</span>
                            </a>
                        @endif

                        {{-- Acheteur --}}
                       @if(auth()->user()->hasRole('acheteur'))
    <div class="space-y-4">
        <!-- Lien vers la liste des produits -->
        <a href="{{ route('produits.index') }}" 
           class="flex items-center p-4 bg-blue-50 rounded-2xl shadow hover:bg-blue-100 transition duration-200">
            <span class="text-2xl mr-3">🛒</span>
            <span class="font-semibold text-gray-700">Voir les produits</span>
        </a>

        <!-- Lien vers le panier / commandes -->
        <a href="{{ route('commandes.index') }}" 
           class="flex items-center p-4 bg-blue-50 rounded-2xl shadow hover:bg-blue-100 transition duration-200">
            <span class="text-2xl mr-3">📝</span>
            <span class="font-semibold text-gray-700">Mes commandes</span>
        </a>
    </div>
@endif


                        {{-- Admin --}}
                        @if(auth()->user()->hasRole('admin'))
                            <a href="{{ route('users.index') }}" 
                               class="flex items-center p-4 bg-red-50 rounded-2xl shadow hover:bg-red-100 transition">
                                <span class="text-2xl mr-3">👥</span>
                                <span class="font-semibold text-gray-700">Gérer les utilisateurs</span>
                            </a>
                        @endif

                    </nav>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
