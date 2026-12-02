{{-- Réutilise le modèle général des pages client. --}}
@extends('client_layout.master')
{{-- Définit le titre qui apparaîtra dans l'onglet du navigateur. --}}
@section('title', 'Accueil client - MCB Bank')
{{-- Commence le contenu spécifique de la page d'accueil. --}}
@section('content')
    {{-- Ouvre une ligne Bootstrap répartie sur toute la largeur. --}}
    <div class="row w-100">
        {{-- Commence la colonne de gauche. --}}
        <div class="col" style="padding: 22px; padding-top: 0;">
            {{-- Affiche le bloc de bienvenue de la banque. --}}
            <div class="jumbotron shadowBlack" style="padding: 25px; min-height: 241px; max-height: 241px;">
                {{-- Présente le nom de notre banque. --}}
                <h4 class="display-5">Welcome to MCB Bank</h4>
                {{-- Vérifie que la session appartient à un véritable client. --}}
                @if (auth()->check() && auth()->user()->role === 'client')
                    {{-- Affiche la dernière notification du client si elle existe. --}}
                    @if ($latestNotice)
                        {{-- Échappe le message afin de ne pas interpréter du HTML. --}}
                        <p class="lead alert alert-warning" style="white-space:pre-line"><b>Latest Notification:</b> {{ \Illuminate\Support\Str::limit($latestNotice->message, 120) }}</p>
                    {{-- Prend en charge le cas où aucune notification n'existe. --}}
                    @else
                        {{-- Affiche une information claire sur l'état vide. --}}
                        <p class="lead alert alert-warning">Aucune notification pour le moment.</p>
                    {{-- Termine la condition sur les notifications. --}}
                    @endif
                {{-- Propose la connexion aux autres visiteurs. --}}
                @else
                    {{-- Évite d'afficher des messages privés à une personne non connectée. --}}
                    <p class="lead alert alert-warning">Connectez-vous pour consulter vos notifications.</p>
                {{-- Termine la vérification de la session. --}}
                @endif
            </div>
            {{-- Ouvre le carrousel Bootstrap présent dans le template. --}}
            <div id="carouselExampleIndicators" class="carousel slide my-2 rounded-1 shadowBlack" data-ride="carousel">
                {{-- Contient les trois diapositives du carrousel. --}}
                <div class="carousel-inner">
                    {{-- La première diapositive sera visible au chargement. --}}
                    <div class="carousel-item active">
                        {{-- Affiche la première image du template. --}}
                        <img class="d-block w-100" src="{{ asset('banque/images/1.jpg') }}" alt="Première diapositive" style="max-height: 250px;">
                    </div>
                    {{-- Crée la deuxième diapositive. --}}
                    <div class="carousel-item">
                        {{-- Affiche la deuxième image du template. --}}
                        <img class="d-block w-100" src="{{ asset('banque/images/2.jpg') }}" alt="Deuxième diapositive" style="max-height: 250px;">
                    </div>
                    {{-- Crée la troisième diapositive. --}}
                    <div class="carousel-item">
                        {{-- Affiche la troisième image du template. --}}
                        <img class="d-block w-100" src="{{ asset('banque/images/3.jpg') }}" alt="Troisième diapositive" style="max-height: 250px;">
                    </div>
                </div>
                {{-- Crée le bouton qui permet de revenir à la diapositive précédente. --}}
                <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                    {{-- Affiche la flèche gauche du carrousel. --}}
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    {{-- Ajoute un libellé pour les outils d'accessibilité. --}}
                    <span class="sr-only">Previous</span>
                </a>
                {{-- Crée le bouton qui permet de passer à la diapositive suivante. --}}
                <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                    {{-- Affiche la flèche droite du carrousel. --}}
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    {{-- Ajoute un libellé pour les outils d'accessibilité. --}}
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div>
        {{-- Commence la colonne de droite. --}}
        <div class="col">
            {{-- Crée la première ligne de cartes d'accès rapide. --}}
            <div class="row" style="padding: 22px; padding-top: 0;">
                {{-- Commence la carte du résumé de compte. --}}
                <div class="col-12">
                    {{-- Applique la présentation du template à cette carte. --}}
                    <div class="card shadowBlack">
                        {{-- Affiche l'image représentant les comptes. --}}
                        <img class="card-img-top" src="{{ asset('banque/images/acount.jpg') }}" alt="Compte bancaire" style="max-height: 155px; min-height: 155px;">
                        {{-- Ouvre la zone contenant le bouton de cette carte. --}}
                        <div class="card-body">
                            {{-- Ouvre maintenant le résumé personnel des comptes du client. --}}
                            <a href="{{ route('client.accounts.index') }}" class="btn btn-outline-success btn-block">Account Summary</a>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Crée la deuxième ligne de cartes d'accès rapide. --}}
            <div class="row" style="padding: 22px;">
                {{-- Commence la carte des notifications. --}}
                <div class="col">
                    {{-- Applique le style de carte fourni. --}}
                    <div class="card shadowBlack">
                        {{-- Affiche l'image de cloche du template. --}}
                        <img class="card-img-top" src="{{ asset('banque/images/bell.gif') }}" alt="Notifications" style="max-height: 155px; min-height: 155px;">
                        {{-- Ouvre la zone contenant son bouton. --}}
                        <div class="card-body">
                            {{-- Relie la carte à la véritable liste des notifications. --}}
                            <a href="{{ route('client.notices.index') }}" class="btn btn-outline-primary btn-block">Check Notification</a>
                        </div>
                    </div>
                </div>
                {{-- Commence la carte de contact. --}}
                <div class="col">
                    {{-- Applique le style de carte fourni. --}}
                    <div class="card shadowBlack">
                        {{-- Affiche l'illustration de contact du template. --}}
                        <img class="card-img-top" src="{{ asset('banque/images/contacts.gif') }}" alt="Contacter la banque" style="max-height: 155px; min-height: 155px;">
                        {{-- Ouvre la zone contenant le bouton de contact. --}}
                        <div class="card-body">
                            {{-- Relie la carte au formulaire de feedback du client. --}}
                            <a href="{{ route('client.feedback') }}" class="btn btn-outline-primary btn-block">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
{{-- Termine le contenu propre à la page d'accueil. --}}
@endsection
