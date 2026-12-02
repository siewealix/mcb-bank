
{{-- Indique au navigateur que nous utilisons HTML5. --}}
<!DOCTYPE html>
{{-- Ouvre notre document HTML et définit le français comme langue. --}}
<html lang="fr">
{{-- Ouvre la partie qui contient les réglages du document. --}}
<head>
    {{-- Permet de correctement afficher les accents et les caractères spéciaux. --}}
    <meta charset="UTF-8">
    {{-- Adapte l'affichage aux téléphones et aux ordinateurs. --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Affiche le titre défini par la page, ou MCB Bank par défaut. --}}
    <title>@yield('title', 'MCB Bank')</title>
    {{-- Charge la feuille Bootstrap fournie dans le template. --}}
    <link rel="stylesheet" href="{{ asset('banque/css/bootstrap.min.css') }}">
    {{-- Charge les styles personnalisés fournis dans le template. --}}
    <link rel="stylesheet" href="{{ asset('banque/css/custom.css') }}">
    {{-- Charge les icônes Font Awesome fournies dans le template. --}}
    <link rel="stylesheet" href="{{ asset('banque/font-awesome/css/font-awesome.min.css') }}">
{{-- Ferme la partie des réglages de la page. --}}
</head>
{{-- Ouvre la partie visible du document avec la couleur du template. --}}
<body style="background: #96D678; background-size: 100%;">
    {{-- Affiche la barre de navigation commune aux pages client. --}}
    @include('client_layout.header')
    {{-- Ajoute l'espace nécessaire sous la barre de navigation fixe. --}}
    <br><br><br>
    {{-- Affiche le contenu propre à la page actuellement visitée. --}}
    @yield('content')
    {{-- Charge jQuery pour les composants interactifs du template. --}}
    <script src="{{ asset('banque/js/jquery-3.2.1.min.js') }}"></script>
    {{-- Charge Popper pour positionner les éléments Bootstrap. --}}
    <script src="{{ asset('banque/js/popper.min.js') }}"></script>
    {{-- Charge les composants JavaScript de Bootstrap. --}}
    <script src="{{ asset('banque/js/bootstrap.min.js') }}"></script>
    {{-- Ouvre notre petit script d'initialisation des infobulles. --}}
    <script>
        // Attend que le navigateur ait terminé le chargement du document.
        $(function () {
            // Active les infobulles sur les éléments qui en possèdent.
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
{{-- Ferme la partie visible du document. --}}
</body>
{{-- Termine notre document HTML. --}}
</html>
