{{-- Réutilise le layout général déjà créé pour le client. --}}
@extends('client_layout.master')
{{-- Définit le titre de la fiche dans le navigateur. --}}
@section('title', 'Détail du compte - MCB Bank')
{{-- Ouvre le contenu de la fiche du compte. --}}
@section('content')
    {{-- Utilise le conteneur du template accounts.html. --}}
    <div class="container pb-4">
        {{-- Centre la carte comme dans le modèle initial du formateur. --}}
        <div class="card w-100 mx-auto shadowBlack">
            {{-- Reprend le titre original de la fiche du compte. --}}
            <div class="card-header text-center">Your account Information</div>
            {{-- Ouvre la partie qui présente les informations du compte. --}}
            <div class="card-body">
                {{-- Prépare l'affichage centré de la photographie. --}}
                <div class="text-center">
                    {{-- Vérifie qu'une photo a été fournie lors de la création du titulaire. --}}
                    @if ($account->user->photo_path)
                        {{-- Utilise une route protégée par la session du client propriétaire. --}}
                        <img src="{{ route('client.accounts.photo', ['accountNumber' => $account->account_number]) }}" height="150" width="150" alt="Photographie du titulaire" class="rounded-circle m-2" style="object-fit:cover; border:5px solid #555;">
                    {{-- Remplace la photo manquante par un simple texte. --}}
                    @else
                        {{-- Évite d'exposer une photographie fictive tirée du template. --}}
                        <p class="text-muted">Aucune photographie enregistrée.</p>
                    {{-- Termine la condition sur la photographie. --}}
                    @endif
                {{-- Ferme la zone photographique. --}}
                </div>
                {{-- Rend le tableau consultable sur téléphone. --}}
                <div class="table-responsive">
                    {{-- Conserve le tableau sombre et rayé du fichier accounts.html. --}}
                    <table class="table table-striped table-dark w-100 mx-auto">
                        {{-- Affiche la première ligne du tableau. --}}
                        <thead>
                            {{-- Affiche le numéro de compte tel qu'il est dans la base. --}}
                            <tr><th scope="col">Account No.</th><th scope="col">{{ $account->account_number }}</th></tr>
                        {{-- Termine l'en-tête du tableau. --}}
                        </thead>
                        {{-- Ouvre les informations détaillées du compte. --}}
                        <tbody>
                            {{-- Affiche le nom du propriétaire pour confirmer le compte. --}}
                            <tr><th scope="row">Holder Name</th><td>{{ $account->user->name }}</td></tr>
                            {{-- Affiche le nom de l'agence. --}}
                            <tr><th scope="row">Branch</th><td>{{ $account->branch_name ?? 'Non renseignée' }}</td></tr>
                            {{-- Affiche le code de l'agence. --}}
                            <tr><th scope="row">Branch Code</th><td>{{ $account->branch_code ?? 'Non renseigné' }}</td></tr>
                            {{-- Affiche le type de compte. --}}
                            <tr><th scope="row">Account Type</th><td>{{ ucfirst($account->account_type) }}</td></tr>
                            {{-- Affiche la date de création enregistrée par Laravel. --}}
                            <tr><th scope="row">Account Created</th><td>{{ $account->created_at?->format('d/m/Y H:i') ?? 'Non renseignée' }}</td></tr>
                            {{-- Affiche le solde fictif enregistré pour le TP. --}}
                            <tr><th scope="row">Balance (démo)</th><td>Rs. {{ number_format((float) $account->balance, 2, '.', ' ') }}</td></tr>
                            {{-- Affiche le statut du compte autorisé. --}}
                            <tr><th scope="row">Account Status</th><td>Active</td></tr>
                        {{-- Termine les informations détaillées. --}}
                        </tbody>
                    {{-- Ferme le tableau de la fiche. --}}
                    </table>
                {{-- Ferme la zone de défilement. --}}
                </div>
                {{-- Propose le retour à la liste personnelle des comptes. --}}
                <a href="{{ route('client.accounts.index') }}" class="btn btn-outline-success">Retour à mes comptes</a>
                {{-- Propose d'ouvrir les informations personnelles. --}}
                <a href="{{ route('client.profile') }}" class="btn btn-outline-primary">My Profile</a>
            {{-- Ferme la partie principale. --}}
            </div>
            {{-- Conserve la signature du template MCB Bank. --}}
            <div class="card-footer text-muted">MCB Bank - Consultation de démonstration</div>
        {{-- Ferme la carte du compte. --}}
        </div>
    {{-- Ferme le conteneur. --}}
    </div>
{{-- Termine le contenu de cette page. --}}
@endsection
