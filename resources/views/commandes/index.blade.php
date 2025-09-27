<x-app-layout>
    <div class="py-8 max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold mb-4">Mes commandes</h1>

        @foreach($commandes as $commande)
            <div class="bg-white rounded-2xl shadow p-4 mb-4">
                <p class="font-semibold">Commande #{{ $commande->id }} - Statut : {{ $commande->statut }}</p>
                <p>Total : {{ $commande->total_prix }} FCFA</p>
                <ul class="mt-2">
                    @foreach($commande->produits as $produit)
                        <li>{{ $produit->titre }} x{{ $produit->pivot->quantite }} - {{ $produit->pivot->total }} FCFA</li>
                    @endforeach
                </ul>
                @if($commande->statut === 'en_cours')
                    <form action="{{ route('commandes.checkout', $commande->id) }}" method="POST" class="mt-2">
                        @csrf
                        <button class="bg-green-500 text-white px-4 py-2 rounded">Valider la commande</button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>
</x-app-layout>
