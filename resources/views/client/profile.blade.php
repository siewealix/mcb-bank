{{-- Réutilise le modèle de présentation de l'espace client. --}}
@extends('client_layout.master')
{{-- Définit le titre de la fiche personnelle. --}}
@section('title', 'Mon profil - MCB Bank')
{{-- Ouvre le contenu de la page de profil. --}}
@section('content')
    {{-- Place le profil dans un conteneur Bootstrap. --}}
    <div class="container pb-4">
        {{-- Ouvre une carte semblable aux fiches originales du TP. --}}
        <div class="card w-100 mx-auto shadowBlack">
            {{-- Affiche le titre de la rubrique. --}}
            <div class="card-header text-center">My Personal Information</div>
            {{-- Ouvre la zone des informations personnelles. --}}
            <div class="card-body">
                {{-- Présente une indication sur la confidentialité des données. --}}
                <p class="text-muted">Ces informations sont visibles uniquement dans votre session client.</p>
                {{-- Adapte le tableau sur les petits écrans. --}}
                <div class="table-responsive">
                    {{-- Réutilise le style foncé de accounts.html. --}}
                    <table class="table table-striped table-dark w-100 mx-auto">
                        {{-- Ouvre les lignes du profil. --}}
                        <tbody>
                            {{-- Montre le nom du titulaire connecté. --}}
                            <tr><th scope="row">Name</th><td>{{ $client->name }}</td></tr>
                            {{-- Montre son adresse électronique. --}}
                            <tr><th scope="row">Email</th><td>{{ $client->email }}</td></tr>
                            {{-- Affiche l'identifiant masqué pour limiter son exposition. --}}
                            <tr><th scope="row">CNIC</th><td>{{ $maskedCnic }}</td></tr>
                            {{-- Présente la ville renseignée. --}}
                            <tr><th scope="row">City</th><td>{{ $client->city ?? 'Non renseignée' }}</td></tr>
                            {{-- Présente l'adresse postale renseignée. --}}
                            <tr><th scope="row">Address</th><td>{{ $client->address ?? 'Non renseignée' }}</td></tr>
                            {{-- Présente le numéro de téléphone. --}}
                            <tr><th scope="row">Contact Number</th><td>{{ $client->phone ?? 'Non renseigné' }}</td></tr>
                            {{-- Présente la source de revenus facultative. --}}
                            <tr><th scope="row">Source of Income</th><td>{{ $client->source_of_income ?? 'Non renseignée' }}</td></tr>
                        {{-- Termine les lignes du tableau. --}}
                        </tbody>
                    {{-- Ferme le tableau de profil. --}}
                    </table>
                {{-- Ferme la zone responsive. --}}
                </div>
                {{-- Permet de revenir aux comptes personnels. --}}
                <a href="{{ route('client.accounts.index') }}" class="btn btn-outline-success">Voir mes comptes</a>
                {{-- Précise qu'aucune modification de profil n'est autorisée dans cette étape. --}}
                <small class="text-muted d-block mt-3">Consultation uniquement. Aucun changement de données depuis cette page.</small>
            {{-- Termine la zone des informations personnelles. --}}
            </div>
            {{-- Préserve le pied du template du formateur. --}}
            <div class="card-footer text-muted">MCB Bank</div>
        {{-- Ferme la carte de profil. --}}
        </div>
    {{-- Ferme le conteneur Bootstrap. --}}
    </div>
{{-- Termine la vue personnelle. --}}
@endsection
