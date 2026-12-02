{{-- Réutilise le layout du template original côté client. --}}
@extends('client_layout.master')
{{-- Définit le titre de l'onglet du navigateur. --}}
@section('title', 'Mes comptes - MCB Bank')
{{-- Commence le contenu propre à la liste des comptes. --}}
@section('content')
    {{-- Centre la page et conserve la présentation Bootstrap du formateur. --}}
    <div class="container pb-4">
        {{-- Affiche l'en-tête et le lien vers le profil personnel. --}}
        <div class="card shadowBlack mb-3">
            {{-- Présente le titre de la section. --}}
            <div class="card-header text-center"><h4 class="mb-0">Your account Information</h4></div>
            {{-- Accueille le client authentifié sans afficher d'autres profils. --}}
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                {{-- Affiche uniquement le nom du propriétaire connecté. --}}
                <p class="mb-2">Titulaire : <strong>{{ $client->name }}</strong></p>
                {{-- Conduit vers la page personnelle privée. --}}
                <a class="btn btn-outline-primary btn-sm" href="{{ route('client.profile') }}">My Profile</a>
            {{-- Ferme le corps de carte. --}}
            </div>
        {{-- Ferme la carte d'accueil. --}}
        </div>
        {{-- Prépare la carte de la liste des comptes réels. --}}
        <div class="card shadowBlack">
            {{-- Donne le nombre de comptes actifs appartenant au client. --}}
            <div class="card-header">Accounts <span class="badge badge-success">{{ $accounts->count() }}</span></div>
            {{-- Ouvre le contenu principal. --}}
            <div class="card-body">
                {{-- Prévoit une information claire pour un client sans compte actif. --}}
                @if ($accounts->isEmpty())
                    {{-- N'invente aucun numéro ou solde quand il n'existe aucun compte. --}}
                    <p class="alert alert-info mb-0">Aucun compte actif ne vous est actuellement associé.</p>
                {{-- Utilise un tableau lorsque des comptes sont présents. --}}
                @else
                    {{-- Permet au tableau de défiler sur un écran étroit. --}}
                    <div class="table-responsive">
                        {{-- Reprend les styles sombres du tableau accounts.html. --}}
                        <table class="table table-striped table-dark table-bordered mb-0">
                            {{-- Ouvre les colonnes du tableau. --}}
                            <thead>
                                {{-- Déclare les intitulés des comptes. --}}
                                <tr><th scope="col">Account No.</th><th scope="col">Branch</th><th scope="col">Account Type</th><th scope="col">Balance (démo)</th><th scope="col">Action</th></tr>
                            {{-- Ferme l'en-tête. --}}
                            </thead>
                            {{-- Ouvre les lignes qui proviennent de MySQL. --}}
                            <tbody>
                                {{-- Parcourt uniquement les comptes validés dans le contrôleur. --}}
                                @foreach ($accounts as $account)
                                    {{-- Ouvre la ligne du compte actuel. --}}
                                    <tr>
                                        {{-- Affiche le numéro réel du compte. --}}
                                        <td>{{ $account->account_number }}</td>
                                        {{-- Affiche le nom de l'agence si elle est connue. --}}
                                        <td>{{ $account->branch_name ?? 'Non renseignée' }}</td>
                                        {{-- Affiche le type de compte. --}}
                                        <td>{{ ucfirst($account->account_type) }}</td>
                                        {{-- Affiche uniquement un montant fictif pour le TP. --}}
                                        <td>Rs. {{ number_format((float) $account->balance, 2, '.', ' ') }}</td>
                                        {{-- Fournit le lien vers la fiche de ce compte uniquement. --}}
                                        <td><a class="btn btn-outline-light btn-sm" href="{{ route('client.accounts.show', ['accountNumber' => $account->account_number]) }}">View</a></td>
                                    {{-- Ferme la ligne du compte. --}}
                                    </tr>
                                {{-- Termine la boucle Eloquent. --}}
                                @endforeach
                            {{-- Ferme les lignes du tableau. --}}
                            </tbody>
                        {{-- Ferme le tableau des comptes. --}}
                        </table>
                    {{-- Termine le conteneur de tableau. --}}
                    </div>
                {{-- Termine la condition de présence de comptes. --}}
                @endif
                {{-- Précise qu'aucune opération financière réelle n'est réalisée ici. --}}
                <small class="text-muted d-block mt-3">Données de démonstration : consultation uniquement, aucune opération bancaire réelle.</small>
            {{-- Termine le corps de la carte. --}}
            </div>
            {{-- Conserve la marque du template dans le pied de carte. --}}
            <div class="card-footer text-muted">MCB Bank</div>
        {{-- Ferme la carte de liste. --}}
        </div>
    {{-- Ferme le conteneur général. --}}
    </div>
{{-- Termine le contenu de la vue. --}}
@endsection
