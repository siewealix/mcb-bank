{{-- Déclare que cette page suit la norme HTML5. --}}
<!DOCTYPE html>
{{-- Déclare le début de notre document HTML et sa langue. --}}
<html lang="fr">
{{-- Débute la zone de configuration de la page. --}}
<head>
    {{-- Définit l'encodage des caractères. --}}
    <meta charset="UTF-8">
    {{-- Adapte la taille de la page à l'écran utilisé. --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Donne un titre visible dans l'onglet du navigateur. --}}
    <title>Connexion administrateur - MCB Bank</title>
    {{-- Charge la feuille Bootstrap déjà copiée dans public/banque. --}}
    <link rel="stylesheet" href="{{ asset('banque/css/bootstrap.min.css') }}">
    {{-- Charge les styles personnalisés fournis par le formateur. --}}
    <link rel="stylesheet" href="{{ asset('banque/css/custom.css') }}">
    {{-- Charge les icônes du template original. --}}
    <link rel="stylesheet" href="{{ asset('banque/font-awesome/css/font-awesome.min.css') }}">
{{-- Termine la zone de configuration. --}}
</head>
{{-- Réutilise l'image de fond du template login.html. --}}
<body style="background: url('{{ asset('banque/images/bg-login2.jpg') }}') center center / cover fixed; min-height:100vh;">
    {{-- Affiche le bandeau supérieur de la page de connexion. --}}
    <h1 class="alert alert-success rounded-0">MCB Bank</h1>
    {{-- Centre horizontalement le formulaire en conservant la carte Bootstrap. --}}
    <main class="container d-flex justify-content-center" style="padding-top: 6vh;">
        {{-- Définit la taille maximale de la carte du formulaire. --}}
        <div class="card shadowBlack" style="max-width: 430px; width: 100%;">
            {{-- Affiche le titre principal. --}}
            <div class="card-header text-center"><h4 class="mb-0">Select Your Session</h4></div>
            {{-- Crée le formulaire de connexion du responsable. --}}
            <div class="card-body">
                {{-- Affiche le type de session que nous activons dans cette étape. --}}
                <h5 class="text-center">Manager Login</h5>
                {{-- Indique les rôles qui seront développés ultérieurement. --}}
                <p class="small text-muted text-center">Connexion administrateur uniquement pour cette étape.</p>
                {{-- Affiche une erreur si les identifiants ne correspondent pas. --}}
                @if ($errors->any())
                    {{-- Affiche un message général sans dévoiler les informations du compte. --}}
                    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                {{-- Termine le contrôle des erreurs. --}}
                @endif
                {{-- Ouvre le formulaire utilisant la méthode POST. --}}
                <form method="POST" action="{{ route('login.submit') }}">
                    {{-- Protège le formulaire avec le jeton CSRF généré par Laravel. --}}
                    @csrf
                    {{-- Affiche le champ de l'adresse électronique de l'administrateur. --}}
                    <div class="form-group"><label for="admin-email">E-mail</label><input id="admin-email" type="email" name="email" value="{{ old('email') }}" class="form-control" autocomplete="username" maxlength="255" required autofocus></div>
                    {{-- Affiche le champ secret du mot de passe, sans valeur préremplie. --}}
                    <div class="form-group"><label for="admin-password">Mot de passe</label><input id="admin-password" type="password" name="password" class="form-control" autocomplete="current-password" required></div>
                    {{-- Lance la vérification des identifiants sur le serveur Laravel. --}}
                    <button type="submit" class="btn btn-primary btn-block">Enter</button>
                {{-- Ferme le formulaire de connexion. --}}
                </form>
            {{-- Termine la zone principale de la carte. --}}
            </div>
        {{-- Termine la carte de connexion. --}}
        </div>
    {{-- Termine la zone centrale. --}}
    </main>
{{-- Ferme la partie visible du document. --}}
</body>
{{-- Termine le document HTML. --}}
</html>
