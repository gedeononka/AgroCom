<x-app-layout>
    <div class="py-8 max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow p-6">
            <h1 class="text-2xl font-bold mb-2">{{ $produit->titre }}</h1>
            <img src="{{ $produit->image_path ? asset('storage/'.$produit->image_path) : 'https://via.placeholder.com/300' }}" class="w-full h-64 object-cover rounded mb-4">
            <p class="text-gray-700 mb-2">{{ $produit->description }}</p>
            <p class="font-bold text-lg">{{ $produit->prix }} FCFA</p>

            @if(auth()->user()->hasRole('acheteur'))
                <form action="{{ route('commandes.add', $produit->id) }}" method="POST" class="mt-4">
                    @csrf
                    <input type="number" name="quantite" value="1" min="1" class="border rounded p-1 w-20">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded ml-2">Ajouter au panier</button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
