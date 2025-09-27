<x-app-layout>
    <div class="py-8 max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">Modifier le produit</h1>

        <form action="{{ route('produits.update', $produit->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block mb-1">Titre</label>
                <input type="text" name="titre" class="w-full border rounded p-2" value="{{ $produit->titre }}" required>
            </div>
            <div>
                <label class="block mb-1">Description</label>
                <textarea name="description" class="w-full border rounded p-2">{{ $produit->description }}</textarea>
            </div>
            <div>
                <label class="block mb-1">Prix (FCFA)</label>
                <input type="number" name="prix" class="w-full border rounded p-2" value="{{ $produit->prix }}" required>
            </div>
            <div>
                <label class="block mb-1">Stock</label>
                <input type="number" name="stock" class="w-full border rounded p-2" value="{{ $produit->stock }}" required>
            </div>
            <div>
                <label class="block mb-1">Image</label>
                <input type="file" name="image" class="w-full">
                @if($produit->image_path)
                    <img src="{{ asset('storage/'.$produit->image_path) }}" alt="image" class="w-32 mt-2">
                @endif
            </div>
            <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Mettre à jour</button>
        </form>
    </div>
</x-app-layout>
