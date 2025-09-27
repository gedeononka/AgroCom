<x-app-layout>
    <div class="py-8 max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">Ajouter un produit</h1>

        <form action="{{ route('produits.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block mb-1">Titre</label>
                <input type="text" name="titre" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block mb-1">Description</label>
                <textarea name="description" class="w-full border rounded p-2"></textarea>
            </div>
            <div>
                <label class="block mb-1">Prix (FCFA)</label>
                <input type="number" name="prix" class="w-full border rounded p-2" required>
            </div>
            <div>
                <label class="block mb-1">Stock</label>
                <input type="number" name="stock" class="w-full border rounded p-2" value="0" required>
            </div>
            <div>
                <label class="block mb-1">Image</label>
                <input type="file" name="image" class="w-full">
            </div>
            <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Enregistrer</button>
        </form>
    </div>
</x-app-layout>
