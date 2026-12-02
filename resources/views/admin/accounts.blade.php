{{-- Hérite du même layout administrateur que les étapes 3 et 4. --}}
@extends('admin_layout.master')

{{-- Définit le titre de la page des caissiers. --}}
@section('title', 'Gestion des caissiers - MCB Bank')

{{-- Commence le contenu spécifique à la liste des caissiers. --}}
@section('content')
    {{-- Centre la carte de gestion des caissiers. --}}
    <div class="container">
        {{-- Vérifie si le contrôleur a envoyé un message de réussite. --}}
        @if (session('success'))
            {{-- Affiche le message de réussite de l'opération CRUD. --}}
            <div class="alert alert-success" role="alert">{{ session('success') }}</div>
        {{-- Termine le contrôle du message de réussite. --}}
        @endif

        {{-- Vérifie si le contrôleur a envoyé un message d'erreur métier. --}}
        @if (session('error'))
            {{-- Affiche ce message d'erreur sans interrompre la page. --}}
            <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
        {{-- Termine le contrôle du message d'erreur métier. --}}
        @endif

        {{-- Vérifie s'il existe des erreurs de validation des formulaires. --}}
        @if ($errors->any())
            {{-- Présente les erreurs afin que l'utilisateur puisse corriger le formulaire. --}}
            <div class="alert alert-danger" role="alert">
                {{-- Affiche un titre explicite avant la liste des erreurs. --}}
                <strong>Merci de corriger les champs suivants :</strong>
                {{-- Ouvre la liste des messages de validation. --}}
                <ul class="mb-0">
                    {{-- Parcourt tous les messages renvoyés par Laravel. --}}
                    @foreach ($errors->all() as $error)
                        {{-- Affiche chaque message en échappant les caractères HTML. --}}
                        <li>{{ $error }}</li>
                    {{-- Termine le parcours des messages. --}}
                    @endforeach
                {{-- Ferme la liste des messages. --}}
                </ul>
            {{-- Ferme le message d'erreur de validation. --}}
            </div>
        {{-- Termine la vérification des erreurs de formulaire. --}}
        @endif

        {{-- Ouvre la carte du template original maccounts.html. --}}
        <div class="card w-100 text-center shadowBlue">
            {{-- Définit la partie supérieure de la carte. --}}
            <div class="card-header">
                {{-- Conserve le titre original du template. --}}
                All Staff Accounts
                {{-- Ouvre le formulaire de création dans une fenêtre modale Bootstrap. --}}
                <button type="button" class="btn btn-outline-success btn-sm float-right" data-toggle="modal" data-target="#createCashierModal">Add New Account</button>
            {{-- Ferme l'en-tête de la carte. --}}
            </div>
            {{-- Définit le fond sombre de la zone de tableau. --}}
            <div class="card-body bg-dark text-white">
                {{-- Permet le défilement horizontal sur les petits écrans. --}}
                <div class="table-responsive">
                    {{-- Affiche les caissiers provenant réellement de la base de données. --}}
                    <table class="table table-bordered text-white">
                        {{-- Ouvre la ligne des titres de colonnes. --}}
                        <thead>
                            {{-- Crée l'en-tête de notre tableau. --}}
                            <tr>
                                {{-- Indique l'adresse e-mail et le nom du caissier. --}}
                                <th>Email</th>
                                {{-- Conserve la colonne historique du template, sans révéler de secret. --}}
                                <th>Password</th>
                                {{-- Indique le rôle attribué au compte. --}}
                                <th>Account Type</th>
                                {{-- Contient les boutons de modification et de suppression. --}}
                                <th>Actions</th>
                            {{-- Ferme la ligne de l'en-tête. --}}
                            </tr>
                        {{-- Ferme la zone des titres de colonnes. --}}
                        </thead>
                        {{-- Ouvre les données du tableau. --}}
                        <tbody>
                            {{-- Parcourt les caissiers transmis par CashierController. --}}
                            @forelse ($cashiers as $cashier)
                                {{-- Crée une ligne pour le caissier courant. --}}
                                <tr>
                                    {{-- Affiche son e-mail et son nom sans permettre d'injection HTML. --}}
                                    <td>{{ $cashier->email }}<small class="d-block text-muted">{{ $cashier->name }}</small></td>
                                    {{-- Ne montre jamais le mot de passe ni son hachage. --}}
                                    <td>••••••••</td>
                                    {{-- Affiche le rôle stocké en base, qui doit être cashier. --}}
                                    <td>{{ $cashier->role }}</td>
                                    {{-- Regroupe les actions réservées à cet enregistrement. --}}
                                    <td>
                                        {{-- Ouvre la fenêtre d'édition propre à l'identifiant du caissier. --}}
                                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#editCashierModal-{{ $cashier->id }}">Edit</button>
                                        {{-- Commence le formulaire HTTP de suppression du caissier. --}}
                                        <form method="POST" action="{{ route('admin.cashiers.destroy', ['cashierId' => $cashier->id]) }}" class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer ce caissier ?');">
                                            {{-- Ajoute le jeton CSRF obligatoire à toute opération d'écriture. --}}
                                            @csrf
                                            {{-- Demande à Laravel de traiter cette requête comme DELETE. --}}
                                            @method('DELETE')
                                            {{-- Envoie uniquement l'identifiant de ce caissier à supprimer. --}}
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        {{-- Ferme le formulaire de suppression. --}}
                                        </form>
                                    {{-- Ferme la cellule des actions. --}}
                                    </td>
                                {{-- Termine la ligne du caissier. --}}
                                </tr>
                            {{-- Affiche un message lorsque la base ne contient encore aucun caissier. --}}
                            @empty
                                {{-- Occupe les quatre colonnes du tableau. --}}
                                <tr><td colspan="4" class="text-center text-warning">Aucun caissier enregistré pour le moment.</td></tr>
                            {{-- Termine la boucle des caissiers. --}}
                            @endforelse
                        {{-- Ferme la liste des données. --}}
                        </tbody>
                    {{-- Termine le tableau des caissiers. --}}
                    </table>
                {{-- Termine le bloc défilant. --}}
                </div>
            {{-- Termine le corps de la carte. --}}
            </div>
            {{-- Reprend la signature en bas de la carte. --}}
            <div class="card-footer text-muted">MCB Bank</div>
        {{-- Termine la carte du template. --}}
        </div>
    {{-- Termine le conteneur de la page. --}}
    </div>

    {{-- Ouvre la fenêtre de création d'un nouveau caissier. --}}
    <div class="modal fade" id="createCashierModal" tabindex="-1" role="dialog" aria-labelledby="createCashierModalLabel" aria-hidden="true">
        {{-- Centre la fenêtre modale. --}}
        <div class="modal-dialog" role="document">
            {{-- Conserve le fond sombre du template. --}}
            <div class="modal-content bg-dark text-white">
                {{-- Affiche le titre de la fenêtre de création. --}}
                <div class="modal-header">
                    {{-- Conserve le libellé New Cashier Account. --}}
                    <h5 class="modal-title" id="createCashierModalLabel">New Cashier Account</h5>
                    {{-- Permet de fermer la fenêtre sans enregistrer. --}}
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                {{-- Ferme l'en-tête de la fenêtre modale. --}}
                </div>
                {{-- Envoie les données au contrôleur de création de caissier. --}}
                <form method="POST" action="{{ route('admin.cashiers.store') }}">
                    {{-- Insère le jeton de protection contre les requêtes falsifiées. --}}
                    @csrf
                    {{-- Marque ce formulaire afin de le rouvrir après une erreur de validation. --}}
                    <input type="hidden" name="_form" value="create">
                    {{-- Regroupe les champs de création. --}}
                    <div class="modal-body">
                        {{-- Affiche le champ du nom du caissier. --}}
                        <div class="form-group"><label for="create-name">Nom</label><input id="create-name" class="form-control" type="text" name="name" value="{{ old('_form') === 'create' ? old('name') : '' }}" maxlength="255" required></div>
                        {{-- Affiche le champ de l'adresse électronique. --}}
                        <div class="form-group"><label for="create-email">E-mail</label><input id="create-email" class="form-control" type="email" name="email" value="{{ old('_form') === 'create' ? old('email') : '' }}" maxlength="255" required></div>
                        {{-- Affiche le champ du mot de passe sans préremplissage. --}}
                        <div class="form-group"><label for="create-password">Mot de passe (8 caractères minimum)</label><input id="create-password" class="form-control" type="password" name="password" minlength="8" autocomplete="new-password" required></div>
                        {{-- Demande une seconde saisie pour éviter les erreurs de frappe. --}}
                        <div class="form-group"><label for="create-confirm">Confirmer le mot de passe</label><input id="create-confirm" class="form-control" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" required></div>
                        {{-- Précise que Laravel détermine lui-même le rôle du nouvel utilisateur. --}}
                        <small class="text-info">Le rôle cashier est attribué automatiquement.</small>
                    {{-- Ferme la zone des champs. --}}
                    </div>
                    {{-- Présente les boutons du formulaire. --}}
                    <div class="modal-footer">
                        {{-- Permet de fermer la fenêtre sans enregistrement. --}}
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        {{-- Enregistre réellement le caissier en base après validation. --}}
                        <button type="submit" class="btn btn-primary">Save Account</button>
                    {{-- Ferme le pied de la fenêtre. --}}
                    </div>
                {{-- Termine le formulaire de création. --}}
                </form>
            {{-- Termine la zone de contenu de la fenêtre. --}}
            </div>
        {{-- Ferme le cadre de la fenêtre modale. --}}
        </div>
    {{-- Ferme la fenêtre de création. --}}
    </div>

    {{-- Prépare une fenêtre de modification différente pour chaque caissier. --}}
    @foreach ($cashiers as $cashier)
        {{-- Ouvre la fenêtre rattachée à l'identifiant réel du caissier. --}}
        <div class="modal fade" id="editCashierModal-{{ $cashier->id }}" tabindex="-1" role="dialog" aria-labelledby="editCashierModalLabel-{{ $cashier->id }}" aria-hidden="true">
            {{-- Centre la fenêtre modale de modification. --}}
            <div class="modal-dialog" role="document">
                {{-- Reprend les couleurs sombres du template. --}}
                <div class="modal-content bg-dark text-white">
                    {{-- Affiche l'en-tête du formulaire de modification. --}}
                    <div class="modal-header">
                        {{-- Affiche le titre Edit Cashier Account. --}}
                        <h5 class="modal-title" id="editCashierModalLabel-{{ $cashier->id }}">Edit Cashier Account</h5>
                        {{-- Permet de fermer la fenêtre sans modifier les données. --}}
                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                    {{-- Ferme l'en-tête du formulaire. --}}
                    </div>
                    {{-- Envoie les nouvelles informations au contrôleur de modification. --}}
                    <form method="POST" action="{{ route('admin.cashiers.update', ['cashierId' => $cashier->id]) }}">
                        {{-- Ajoute le jeton de protection de la requête. --}}
                        @csrf
                        {{-- Transforme le formulaire POST en requête PATCH. --}}
                        @method('PATCH')
                        {{-- Signale que les erreurs éventuelles proviennent d'une modification. --}}
                        <input type="hidden" name="_form" value="edit">
                        {{-- Conserve l'identifiant du formulaire affiché. --}}
                        <input type="hidden" name="cashier_id" value="{{ $cashier->id }}">
                        {{-- Ouvre la zone des champs de modification. --}}
                        <div class="modal-body">
                            {{-- Renseigne le nom enregistré du caissier. --}}
                            <div class="form-group"><label for="edit-name-{{ $cashier->id }}">Nom</label><input id="edit-name-{{ $cashier->id }}" class="form-control" type="text" name="name" maxlength="255" value="{{ old('_form') === 'edit' && old('cashier_id') == $cashier->id ? old('name') : $cashier->name }}" required></div>
                            {{-- Renseigne son adresse électronique enregistrée. --}}
                            <div class="form-group"><label for="edit-email-{{ $cashier->id }}">E-mail</label><input id="edit-email-{{ $cashier->id }}" class="form-control" type="email" name="email" maxlength="255" value="{{ old('_form') === 'edit' && old('cashier_id') == $cashier->id ? old('email') : $cashier->email }}" required></div>
                            {{-- Laisse le nouveau mot de passe vide pour conserver l'ancien. --}}
                            <div class="form-group"><label for="edit-password-{{ $cashier->id }}">Nouveau mot de passe (facultatif)</label><input id="edit-password-{{ $cashier->id }}" class="form-control" type="password" name="password" minlength="8" autocomplete="new-password"></div>
                            {{-- Demande la confirmation uniquement si le mot de passe change. --}}
                            <div class="form-group"><label for="edit-confirm-{{ $cashier->id }}">Confirmer le nouveau mot de passe</label><input id="edit-confirm-{{ $cashier->id }}" class="form-control" type="password" name="password_confirmation" minlength="8" autocomplete="new-password"></div>
                            {{-- Indique clairement le fonctionnement du champ facultatif. --}}
                            <small class="text-info">Laisser le mot de passe vide pour le conserver.</small>
                        {{-- Ferme la zone des champs. --}}
                        </div>
                        {{-- Contient les boutons de validation et de fermeture. --}}
                        <div class="modal-footer">
                            {{-- Ferme la fenêtre sans enregistrer les modifications. --}}
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            {{-- Valide les changements avec le contrôleur et Eloquent. --}}
                            <button type="submit" class="btn btn-primary">Update Account</button>
                        {{-- Ferme le pied du formulaire de modification. --}}
                        </div>
                    {{-- Termine le formulaire de modification du caissier courant. --}}
                    </form>
                {{-- Termine le contenu de la fenêtre. --}}
                </div>
            {{-- Ferme le cadre de la fenêtre de modification. --}}
            </div>
        {{-- Termine la fenêtre de modification de ce caissier. --}}
        </div>
    {{-- Termine la création des fenêtres individuelles. --}}
    @endforeach

    {{-- Vérifie si le formulaire de création contenait des erreurs. --}}
    @if ($errors->any() && old('_form') === 'create')
        {{-- Attend que les ressources JavaScript soient chargées avant d'ouvrir la fenêtre. --}}
        <script>
            // Attend que la page ait terminé de préparer son contenu.
            document.addEventListener('DOMContentLoaded', function () {
                // Rouvre la fenêtre pour permettre la correction du formulaire.
                window.jQuery('#createCashierModal').modal('show');
            });
        </script>
    {{-- Termine le traitement d'erreur du formulaire de création. --}}
    @endif

    {{-- Vérifie si l'erreur provenait du formulaire de modification. --}}
    @if ($errors->any() && old('_form') === 'edit')
        {{-- Attend la fin du chargement avant d'ouvrir la bonne fenêtre. --}}
        <script>
            // Attend que le navigateur ait construit le document.
            document.addEventListener('DOMContentLoaded', function () {
                // Récupère l'identifiant du caissier validé dans le formulaire précédent.
                const cashierId = @json(old('cashier_id'));
                // Ouvre uniquement la fenêtre correspondante si elle existe.
                if (window.jQuery && document.getElementById('editCashierModal-' + cashierId)) {
                    // Réaffiche les champs du caissier qui était en cours de modification.
                    window.jQuery('#editCashierModal-' + cashierId).modal('show');
                }
            });
        </script>
    {{-- Termine le traitement d'erreur du formulaire de modification. --}}
    @endif
{{-- Termine le contenu Blade de la page des caissiers. --}}
@endsection
