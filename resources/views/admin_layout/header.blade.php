
{{-- Ouvre la barre de navigation administrateur reprise du template du formateur. --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">

    {{-- Rend le logo cliquable pour revenir à la page d'accueil administrateur. --}}
    <a class="navbar-brand" href="{{ route('admin.home') }}">

        {{-- Affiche le logo d'origine enregistré dans public/banque/images. --}}
        <img src="{{ asset('banque/images/logo.png') }}" width="30" height="30" class="d-inline-block align-top" alt="Logo MCB Bank">

        {{-- Affiche le nom de notre application bancaire. --}}
        MCB Bank

    {{-- Termine le lien du logo. --}}
    </a>

    {{-- Crée le bouton qui déplie le menu sur un petit écran. --}}
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Afficher la navigation">

        {{-- Affiche le symbole composé de trois traits. --}}
        <span class="navbar-toggler-icon"></span>

    {{-- Termine le bouton de navigation responsive. --}}
    </button>

    {{-- Contient les liens visibles ou repliés selon la taille de l'écran. --}}
    <div class="collapse navbar-collapse" id="navbarSupportedContent">

        {{-- Regroupe les quatre menus d'administration du template. --}}
        <ul class="navbar-nav mr-auto">

            {{-- Crée le menu de l'accueil et souligne sa route quand elle est affichée. --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.home', 'admin.accounts.show', 'admin.accounts.notice') ? 'active' : '' }}" href="{{ route('admin.home') }}">Home</a>
            </li>

            {{-- Crée le menu vers la liste des comptes caissiers. --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.accounts') ? 'active' : '' }}" href="{{ route('admin.accounts') }}">Accounts</a>
            </li>

            {{-- Crée le menu du formulaire de création de compte bancaire. --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.accounts.create') ? 'active' : '' }}" href="{{ route('admin.accounts.create') }}">Add New Account</a>
            </li>

            {{-- Crée le menu de consultation des messages des clients. --}}
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.feedback') ? 'active' : '' }}" href="{{ route('admin.feedback') }}">Feedback</a>
            </li>

        {{-- Ferme la liste des menus de navigation. --}}
        </ul>

        {{-- Aligne le texte de bienvenue et le bouton de déconnexion à droite. --}}
        <div class="form-inline my-2 my-lg-0">

            {{-- Affiche le message de bienvenue conservé du template HTML. --}}
            <span class="btn btn-outline-success">Welcome Manager</span>

            {{-- Crée un formulaire permettant de déconnecter l'administrateur. --}}
            <form action="{{ route('logout') }}" method="POST" class="ml-1">

                {{-- Ajoute le jeton de sécurité obligatoire pour les formulaires POST Laravel. --}}
                @csrf

                {{-- Crée le bouton qui déclenche la déconnexion. --}}
                <button type="submit" class="btn btn-outline-danger" title="Logout">

                    {{-- Affiche l'icône de déconnexion Font Awesome. --}}
                    <i class="fa fa-sign-out fa-fw"></i>

                {{-- Termine le bouton de déconnexion. --}}
                </button>

            {{-- Termine le formulaire de déconnexion. --}}
            </form>

        {{-- Termine la zone située à droite du menu. --}}
        </div>

    {{-- Ferme la zone de navigation repliable. --}}
    </div>

{{-- Termine la barre de navigation commune aux pages admin. --}}
</nav>
