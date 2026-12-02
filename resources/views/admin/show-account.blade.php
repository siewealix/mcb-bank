{{-- Réutilise le layout commun du manager. --}}
@extends('admin_layout.master')
{{-- Définit le titre de la fiche réelle de compte. --}}
@section('title', 'Fiche du compte - MCB Bank')
{{-- Ouvre le contenu spécifique au profil du titulaire. --}}
@section('content')
    {{-- Centre le profil dans la fenêtre. --}}
    <div class="container">
        {{-- Affiche le message de création si l'utilisateur vient de remplir le formulaire. --}}
        @if (session('success'))
            {{-- Présente la confirmation envoyée par le contrôleur. --}}
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        {{-- Termine le bloc de confirmation. --}}
        @endif
        {{-- Présente la carte du modèle original mshow.html. --}}
        <div class="card w-100 text-center shadowBlue">
            {{-- Affiche le nom et le numéro réellement enregistrés. --}}
            <div class="card-header">Account profile for {{ $account->user->name }} <kbd>#{{ $account->account_number }}</kbd></div>
            {{-- Applique le corps sombre du template. --}}
            <div class="card-body bg-dark text-white">
                {{-- Centre la photographie du titulaire. --}}
                <div class="text-center">
                    {{-- N'affiche l'image que si un client a fourni une photo. --}}
                    @if ($account->user->photo_path)
                        {{-- Charge la photo via une route réservée aux administrateurs. --}}
                        <img src="{{ route('admin.bank-accounts.photo', ['accountNumber' => $account->account_number]) }}" width="100" height="100" class="rounded-circle m-2" style="object-fit:cover; border:2px solid white" alt="Photographie du titulaire">
                    {{-- Termine le test sur la présence de l'image. --}}
                    @else
                        {{-- Remplace la photo absente par un simple texte. --}}
                        <p class="text-muted">Aucune photographie enregistrée.</p>
                    {{-- Termine le choix entre image et texte. --}}
                    @endif
                {{-- Ferme le bloc photographique. --}}
                </div>
                {{-- Prévoit le défilement sur les petits écrans. --}}
                <div class="table-responsive">
                    {{-- Regroupe les informations du profil. --}}
                    <table class="table table-bordered text-white">
                        {{-- Ouvre les lignes de données. --}}
                        <tbody>
                            {{-- Affiche le nom et le numéro. --}}
                            <tr><td>Name</td><th>{{ $account->user->name }}</th><td>Account No</td><th>{{ $account->account_number }}</th></tr>
                            {{-- Affiche l'agence et son code. --}}
                            <tr><td>Branch Name</td><th>{{ $account->branch_name }}</th><td>Branch Code</td><th>{{ $account->branch_code }}</th></tr>
                            {{-- Affiche le montant fictif et le type. --}}
                            <tr><td>Current Balance (demo)</td><th>Rs. {{ number_format((float) $account->balance, 2, '.', ' ') }}</th><td>Account Type</td><th>{{ ucfirst($account->account_type) }}</th></tr>
                            {{-- Affiche l'identifiant et la ville du titulaire. --}}
                            <tr><td>CNIC</td><th>{{ $account->user->cnic }}</th><td>City</td><th>{{ $account->user->city }}</th></tr>
                            {{-- Affiche le contact et l'adresse du client. --}}
                            <tr><td>Contact Number</td><th>{{ $account->user->phone }}</th><td>Address</td><th>{{ $account->user->address }}</th></tr>
                            {{-- Affiche l'adresse e-mail et la source des revenus. --}}
                            <tr><td>Email</td><th>{{ $account->user->email }}</th><td>Source of income</td><th>{{ $account->user->source_of_income ?? 'Non renseignée' }}</th></tr>
                        {{-- Termine les lignes de données. --}}
                        </tbody>
                    {{-- Ferme le tableau de profil. --}}
                    </table>
                {{-- Termine la zone de défilement. --}}
                </div>
                {{-- Propose un retour à la liste des comptes. --}}
                <a href="{{ route('admin.home') }}" class="btn btn-primary btn-sm">Retour à la liste</a>
            {{-- Ferme le corps sombre. --}}
            </div>
            {{-- Conserve le pied de carte du template. --}}
            <div class="card-footer text-muted">MCB Bank</div>
        {{-- Ferme la carte de profil. --}}
        </div>
    {{-- Termine le conteneur du profil. --}}
    </div>
{{-- Termine la section de contenu. --}}
@endsection
