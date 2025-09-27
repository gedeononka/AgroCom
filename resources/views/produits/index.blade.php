<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold mb-4">Produits</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($produits as $produit)
                    <div class="bg-white rounded-2xl shadow p-4">
                        <img src="{{ $produit->image_path ? asset('storage/'.$produit->image_path) : 'https://via.placeholder.com/150' }}" alt="{{ $produit->titre }}" class="rounded mb-2 w-full h-24 object-cover">
                        <h2 class="font-semibold text-lg">{{ $produit->titre }}</h2>
                        <p class="text-gray-500 text-sm">{{ $produit->description }}</p>
                        <p class="font-bold mt-2">{{ $produit->prix }} FCFA</p>

                        <div class="mt-4 flex justify-between">
                            <a href="{{ route('produits.show', $produit->id) }}" class="text-blue-600 hover:underline">Voir</a>

                            @if(auth()->user()->hasRole('producteur') && auth()->id() === $produit->user_id)
                                <div class="flex gap-2">
                                    <a href="{{ route('produits.edit', $produit->id) }}" class="text-yellow-600 hover:underline">Modifier</a>
                                    <form action="{{ route('produits.destroy', $produit->id) }}" method="POST" onsubmit="return confirm('Supprimer ce produit ?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-6">
                {{ $produits->links() }}
            </div>
        </div>
    </div>
</x-app-layout>