{{-- Indique au navigateur que notre page est écrite en HTML5. --}}
<!DOCTYPE html>
{{-- Ouvre le document HTML et précise la langue des textes d'origine du template. --}}
<html lang="en">
{{-- Ouvre la partie des réglages non visibles de la page. --}}


<head>
    {{-- Permet d'afficher correctement les caractères spéciaux. --}}
    <meta charset="UTF-8">
    {{-- Adapte la page aux écrans de différentes dimensions. --}}
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Permet à chaque page de fournir son propre titre. --}}
    <title>@yield('title', 'Administration - MCB Bank')</title>
    {{-- Charge Bootstrap depuis les ressources publiques du template du TP. --}}
    <link rel="stylesheet" href="{{ asset('banque/css/bootstrap.min.css') }}">
    {{-- Charge les styles personnalisés utilisés pour les ombres des cartes. --}}
    <link rel="stylesheet" href="{{ asset('banque/css/custom.css') }}">
    {{-- Charge les icônes Font Awesome utilisées dans la navigation. --}}
    <link rel="stylesheet" href="{{ asset('banque/font-awesome/css/font-awesome.min.css') }}">
{{-- Ferme la partie des réglages du document. --}}
</head>


{{-- Ouvre le corps de page en conservant le fond vert fourni par le formateur. --}}
<body style="background: #96D678; background-size: 100%;">
    {{-- Insère le menu d'administration commun aux futures vues administrateur. --}}
    @include('admin_layout.header')
    {{-- Évite que le contenu passe derrière la barre de navigation fixe. --}}
    <br><br><br>
    {{-- Insère le contenu spécifique à la page administrateur visitée. --}}
    @yield('content')
    {{-- Charge jQuery, nécessaire à Bootstrap dans le template fourni. --}}
    <script src="{{ asset('banque/js/jquery-3.2.1.min.js') }}"></script>
    {{-- Charge Popper, utilisé pour positionner les infobulles. --}}
    <script src="{{ asset('banque/js/popper.min.js') }}"></script>
    {{-- Charge le JavaScript de Bootstrap fourni dans l'archive du TP. --}}
    <script src="{{ asset('banque/js/bootstrap.min.js') }}"></script>
    {{-- Démarre le code d'activation des infobulles du template. --}}
    <script>
        // Attend que le contenu de la page soit prêt.
        $(function () {
            // Active les infobulles sur les éléments portant data-toggle="tooltip".
            $('[data-toggle="tooltip"]').tooltip();
        });
    </script>
{{-- Ferme le corps de la page. --}}
</body>


{{-- Termine notre document HTML. --}}
</html>
