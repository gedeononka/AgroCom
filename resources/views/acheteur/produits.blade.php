<x-app-layout>
    <div class="py-8 max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Produits disponibles</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($produits as $produit)
                <div class="border p-4 rounded shadow">
                    @if($produit->image_path)
                        <img src="{{ asset('storage/' . $produit->image_path) }}" class="w-full h-16 object-cover mb-2 rounded">
                    @endif
                    <h2 class="text-lg font-semibold">{{ $produit->titre }}</h2>
                    <p class="text-gray-600">{{ $produit->description }}</p>
                    <p class="mt-2 font-bold">Prix : {{ $produit->prix }} FCFA</p>
                    <form action="{{ route('commandes.add', $produit->id) }}" method="POST" class="mt-2">
                        @csrf
                        <label>Quantité :</label>
                        <input type="number" name="quantite" value="1" min="1" class="w-16 border rounded p-1">
                        <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">Ajouter au panier</button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $produits->links() }}
        </div>
    </div>
</x-app-layout>