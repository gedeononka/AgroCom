<x-app-layout>
    <div class="py-8 max-w-4xl mx-auto">
        <h1 class="text-2xl font-bold mb-6">Mon panier</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 text-red-800 p-2 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if($panier->isEmpty())
            <p>Votre panier est vide.</p>
        @else
            <table class="w-full border rounded mb-4">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="px-4 py-2">Produit</th>
                        <th class="px-4 py-2">Quantité</th>
                        <th class="px-4 py-2">Prix unitaire</th>
                        <th class="px-4 py-2">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalGeneral = 0; @endphp
                    @foreach($panier as $produit)
                        @php
                            $quantite = $produit->pivot->quantite;
                            $prixUnitaire = $produit->pivot->prix_unitaire;
                            $totalLigne = $produit->pivot->total;
                            $totalGeneral += $totalLigne;
                        @endphp
                        <tr class="border-b">
                            <td class="px-4 py-2">{{ $produit->titre }}</td>
                            <td class="px-4 py-2">{{ $quantite }}</td>
                            <td class="px-4 py-2">{{ number_format($prixUnitaire, 0, ',', ' ') }} FCFA</td>
                            <td class="px-4 py-2">{{ number_format($totalLigne, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <p class="text-right font-bold mb-4">Total : {{ number_format($totalGeneral, 0, ',', ' ') }} FCFA</p>

            @if(isset($commande))
                <form action="{{ route('commandes.checkout', $commande->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        Passer la commande
                    </button>
                </form>
            @endif
        @endif

        @if(isset($commandesTerminees) && $commandesTerminees->isNotEmpty())
            <div class="mt-8">
                <h2 class="text-xl font-bold mb-4">Mes commandes terminées</h2>
                @foreach($commandesTerminees as $commande)
                    <div class="border p-4 rounded mb-4">
                        <h3 class="font-semibold">Commande #{{ $commande->id }}</h3>
                        <p class="text-gray-600">Total : {{ number_format($commande->total_prix, 0, ',', ' ') }} FCFA</p>
                        <p class="text-gray-600">Date : {{ $commande->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>