{{-- Réutilise le modèle général de la partie administrateur. --}}
@extends('admin_layout.master')
{{-- Définit le titre de la page courante. --}}
@section('title', 'Comptes bancaires - MCB Bank')
{{-- Commence le contenu de la page provenant de mindex.html. --}}
@section('content')
    {{-- Centre la page dans la largeur disponible. --}}
    <div class="container-fluid px-3">
        {{-- Affiche les messages envoyés par les contrôleurs. --}}
        @if (session('success'))
            {{-- Présente la confirmation de création ou d'archivage. --}}
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        {{-- Termine la condition du message. --}}
        @endif
        {{-- Crée la carte principale de la liste bancaire. --}}
        <div class="card w-100 text-center shadowBlue">
            {{-- Reprend le titre du tableau d'origine. --}}
            <div class="card-header">All accounts</div>
            {{-- Ouvre le corps sombre du template. --}}
            <div class="card-body bg-dark text-white">
                {{-- Affiche un lien de création réellement fonctionnel. --}}
                <div class="text-right mb-3">
                    {{-- Ouvre le formulaire du nouveau client. --}}
                    <a class="btn btn-primary btn-sm" href="{{ route('admin.accounts.create') }}">Add New Account</a>
                {{-- Ferme la zone du bouton. --}}
                </div>
                {{-- Rend le tableau lisible sur les petits écrans. --}}
                <div class="table-responsive">
                    {{-- Affiche la structure du tableau du formateur. --}}
                    <table class="table table-bordered table-striped text-white">
                        {{-- Regroupe les titres de colonnes. --}}
                        <thead>
                            {{-- Définit la ligne d'en-tête. --}}
                            <tr>
                                {{-- Numéro visible de la ligne. --}}
                                <th scope="col">#</th>
                                {{-- Nom de la personne propriétaire du compte. --}}
                                <th scope="col">Holder Name</th>
                                {{-- Identifiant du compte bancaire. --}}
                                <th scope="col">Account No.</th>
                                {{-- Agence correspondant au compte. --}}
                                <th scope="col">Branch Name</th>
                                {{-- Solde initial simulé dans notre TP. --}}
                                <th scope="col">Current Balance (demo)</th>
                                {{-- Type du compte de l'utilisateur. --}}
                                <th scope="col">Account type</th>
                                {{-- Numéro de téléphone de contact. --}}
                                <th scope="col">Contact</th>
                                {{-- Commandes qui peuvent être utilisées par l'administrateur. --}}
                                <th scope="col">Actions</th>
                            {{-- Termine l'en-tête. --}}
                            </tr>
                        {{-- Ferme la ligne d'en-tête. --}}
                        </thead>
                        {{-- Ouvre les données réelles issues de la base. --}}
                        <tbody>
                            {{-- Parcourt les comptes disponibles sur la page actuelle. --}}
                            @forelse ($accounts as $account)
                                {{-- Présente un compte bancaire enregistré. --}}
                                <tr>
                                    {{-- Affiche le rang de l'enregistrement. --}}
                                    <th scope="row">{{ $accounts->firstItem() + $loop->index }}</th>
                                    {{-- Affiche le nom du titulaire échappé automatiquement par Blade. --}}
                                    <td>{{ $account->user->name }}</td>
                                    {{-- Affiche le numéro généré par le serveur. --}}
                                    <td>{{ $account->account_number }}</td>
                                    {{-- Affiche l'agence fictive de démonstration. --}}
                                    <td>{{ $account->branch_name }}</td>
                                    {{-- Affiche le montant pour lecture uniquement. --}}
                                    <td>Rs. {{ number_format((float) $account->balance, 2, '.', ' ') }}</td>
                                    {{-- Affiche le type bancaire. --}}
                                    <td>{{ ucfirst($account->account_type) }}</td>
                                    {{-- Affiche le numéro de contact. --}}
                                    <td>{{ $account->user->phone }}</td>
                                    {{-- Présente les actions autorisées sur cette ligne. --}}
                                    <td>
                                        {{-- Affiche la fiche du compte réel. --}}
                                        <a class="btn btn-success btn-sm mb-1" href="{{ route('admin.accounts.show', ['accountNumber' => $account->account_number]) }}">View</a>
                                        {{-- Ouvre la notification visuelle sans envoyer de message. --}}
                                        <a class="btn btn-primary btn-sm mb-1" href="{{ route('admin.accounts.notice', ['accountNumber' => $account->account_number]) }}">Send Notice</a>
                                        {{-- Soumet une demande d'archivage protégée. --}}
                                        <form method="POST" class="d-inline" action="{{ route('admin.bank-accounts.destroy', ['accountNumber' => $account->account_number]) }}" onsubmit="return confirm('Archiver ce compte de démonstration ?');">
                                            {{-- Ajoute le jeton CSRF obligatoire de Laravel. --}}
                                            @csrf
                                            {{-- Précise que cette requête est une suppression logique. --}}
                                            @method('DELETE')
                                            {{-- Déclenche l'archivage uniquement après confirmation. --}}
                                            <button type="submit" class="btn btn-danger btn-sm mb-1">Delete</button>
                                        {{-- Ferme le formulaire de suppression logique. --}}
                                        </form>
                                    {{-- Ferme la cellule des actions. --}}
                                    </td>
                                {{-- Termine la ligne du compte. --}}
                                </tr>
                            {{-- Prévoit le cas où aucun compte n'a encore été créé. --}}
                            @empty
                                {{-- Affiche un message lisible sur toute la largeur. --}}
                                <tr><td colspan="8">Aucun compte bancaire actif pour le moment.</td></tr>
                            {{-- Termine la boucle Blade. --}}
                            @endforelse
                        {{-- Ferme les données du tableau. --}}
                        </tbody>
                    {{-- Termine le tableau de comptes. --}}
                    </table>
                {{-- Termine la zone défilable horizontalement. --}}
                </div>
                {{-- Présente les liens de pagination de dix comptes par page. --}}
                <div class="d-flex justify-content-center">{{ $accounts->links('pagination::bootstrap-4') }}</div>
            {{-- Ferme le corps de la carte. --}}
            </div>
            {{-- Conserve la signature de la banque. --}}
            <div class="card-footer text-muted">MCB Bank</div>
        {{-- Termine la carte principale. --}}
        </div>
    {{-- Termine le conteneur. --}}
    </div>
{{-- Termine la section de contenu. --}}
@endsection
