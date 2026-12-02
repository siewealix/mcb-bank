{{-- Réutilise les feuilles de style du template client. --}}
@extends('client_layout.master')
{{-- Affiche le titre de la connexion dans le navigateur. --}}
@section('title', 'Connexion client - MCB Bank')
{{-- Ouvre le contenu principal. --}}
@section('content')
    {{-- Centre le formulaire inspiré du modèle login.html. --}}
    <div class="container">
        {{-- Crée une carte de taille réduite. --}}
        <div class="card w-75 mx-auto shadowBlack">
            {{-- Affiche l'en-tête de connexion client. --}}
            <div class="card-header text-center">Client Login</div>
            {{-- Ouvre le corps de la carte. --}}
            <div class="card-body">
                {{-- Affiche les erreurs de connexion sans révéler de mot de passe. --}}
                @if ($errors->any())
                    {{-- Crée un message d'erreur lisible. --}}
                    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                {{-- Termine l'affichage des erreurs. --}}
                @endif
                {{-- Transmet le formulaire à la route client.login.submit. --}}
                <form method="POST" action="{{ route('client.login.submit') }}">
                    {{-- Protège l'envoi grâce à un jeton CSRF. --}}
                    @csrf
                    {{-- Crée le groupe du champ e-mail. --}}
                    <div class="form-group">
                        {{-- Nomme clairement le champ demandé. --}}
                        <label for="client-email">Email</label>
                        {{-- Retient l'adresse après une erreur, sans modifier le secret. --}}
                        <input id="client-email" type="email" name="email" class="form-control" value="{{ old('email') }}" autocomplete="username" required>
                    {{-- Ferme le groupe de l'e-mail. --}}
                    </div>
                    {{-- Crée le groupe du mot de passe. --}}
                    <div class="form-group">
                        {{-- Nomme le champ mot de passe. --}}
                        <label for="client-password">Password</label>
                        {{-- Cache les caractères saisis grâce au type password. --}}
                        <input id="client-password" type="password" name="password" class="form-control" autocomplete="current-password" required>
                    {{-- Ferme le groupe mot de passe. --}}
                    </div>
                    {{-- Déclenche la tentative de connexion. --}}
                    <button type="submit" class="btn btn-primary btn-block">Login</button>
                {{-- Termine le formulaire. --}}
                </form>
            {{-- Ferme le corps de la carte. --}}
            </div>
            {{-- Conserve la signature du template. --}}
            <div class="card-footer text-muted text-center">MCB Bank</div>
        {{-- Ferme la carte principale. --}}
        </div>
    {{-- Ferme le conteneur central. --}}
    </div>
{{-- Termine la section d'affichage. --}}
@endsection
