{{-- Ouvre la barre de navigation sombre du template client. --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    {{-- Affiche la marque de la banque et un lien vers son accueil. --}}
    <a class="navbar-brand" href="{{ route('client.home') }}">
        {{-- Charge le logo original du dossier public. --}}
        <img src="{{ asset('banque/images/logo.png') }}" width="30" height="30" class="d-inline-block align-top" alt="Logo MCB Bank">
        {{-- Affiche le nom de la banque fictive. --}}
        MCB Bank
    {{-- Ferme le lien de la marque. --}}
    </a>
    {{-- Prévoit un menu mobile avec Bootstrap. --}}
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Afficher le menu">
        {{-- Représente l'icône du menu mobile. --}}
        <span class="navbar-toggler-icon"></span>
    {{-- Termine le bouton mobile. --}}
    </button>
    {{-- Regroupe les liens qui se replient sur les petits écrans. --}}
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
        {{-- Affiche les rubriques de navigation. --}}
        <ul class="navbar-nav mr-auto">
            {{-- Commence l'élément de l'accueil. --}}
            <li class="nav-item">
                {{-- Renvoie vers la page d'accueil client. --}}
                <a class="nav-link" href="{{ route('client.home') }}">Home</a>
            {{-- Ferme le menu Home. --}}
            </li>
            {{-- Affiche le lien fonctionnel vers la liste des comptes personnels. --}}
            <li class="nav-item"><a class="nav-link" href="{{ route('client.accounts.index') }}">Accounts</a></li>
            {{-- Affiche la fiche personnelle du client connecté. --}}
            <li class="nav-item"><a class="nav-link" href="{{ route('client.profile') }}">My Profile</a></li>
            {{-- Ajoute le lien réel vers les notifications. --}}
            <li class="nav-item"><a class="nav-link" href="{{ route('client.notices.index') }}">Notifications</a></li>
            {{-- Ajoute le lien réel pour contacter la banque. --}}
            <li class="nav-item"><a class="nav-link" href="{{ route('client.feedback') }}">Feedback</a></li>
        {{-- Termine les liens principaux. --}}
        </ul>
        {{-- Place les boutons de session à droite. --}}
        <div class="form-inline my-2 my-lg-0">
            {{-- Détecte un client authentifié dans la session. --}}
            @if (auth()->check() && auth()->user()->role === 'client')
                {{-- Affiche uniquement le nom de la personne connectée. --}}
                <span class="text-light mr-2">{{ auth()->user()->name }}</span>
                {{-- Prépare un formulaire de déconnexion sécurisé. --}}
                <form method="POST" action="{{ route('client.logout') }}" class="form-inline">
                    {{-- Exige un jeton CSRF pour la déconnexion. --}}
                    @csrf
                    {{-- Permet au client de se déconnecter réellement. --}}
                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fa fa-sign-out fa-fw"></i> Logout</button>
                {{-- Termine le formulaire de déconnexion. --}}
                </form>
            {{-- Détecte un administrateur connecté sur le même navigateur. --}}
            @elseif (auth()->check() && auth()->user()->role === 'admin')
                {{-- Renvoie cet administrateur vers son propre espace. --}}
                <a href="{{ route('admin.home') }}" class="btn btn-outline-primary btn-sm">Administration</a>
            {{-- Prévoit le cas du visiteur non connecté. --}}
            @else
                {{-- Ouvre le formulaire de connexion des clients. --}}
                <a href="{{ route('client.login') }}" class="btn btn-outline-light btn-sm">Client Login</a>
            {{-- Termine la gestion de l'état de session. --}}
            @endif
        {{-- Termine le bloc d'actions. --}}
        </div>
    {{-- Ferme le panneau repliable. --}}
    </div>
{{-- Termine la barre de navigation. --}}
</nav>
