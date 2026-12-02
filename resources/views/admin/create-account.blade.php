{{-- Utilise le layout commun des pages administrateur. --}}
@extends('admin_layout.master')
{{-- Définit le titre de cette page de création. --}}
@section('title', 'Nouveau compte bancaire - MCB Bank')
{{-- Ouvre la section de contenu héritée de maddnew.html. --}}
@section('content')
    {{-- Centre le formulaire sur la page. --}}
    <div class="container">
        {{-- Crée une carte identique à la structure du template. --}}
        <div class="card w-100 text-center shadowBlue">
            {{-- Conserve le titre d'origine du formulaire. --}}
            <div class="card-header">New Account Forum</div>
            {{-- Ouvre la zone de saisie sur fond sombre. --}}
            <div class="card-body bg-dark text-white">
                {{-- Explique que cette application n'effectue aucune opération financière réelle. --}}
                <p class="alert alert-warning">Application pédagogique : solde initial fictif, aucun dépôt réel.</p>
                {{-- Vérifie si Laravel a renvoyé des erreurs de saisie. --}}
                @if ($errors->any())
                    {{-- Montre la liste des champs invalides. --}}
                    <div class="alert alert-danger text-left" role="alert">
                        {{-- Ouvre la liste des problèmes. --}}
                        <ul class="mb-0">
                            {{-- Parcourt les messages de validation. --}}
                            @foreach ($errors->all() as $error)
                                {{-- Affiche un message d'erreur sûr et échappé par Blade. --}}
                                <li>{{ $error }}</li>
                            {{-- Termine le parcours des erreurs. --}}
                            @endforeach
                        {{-- Ferme la liste. --}}
                        </ul>
                    {{-- Termine le bloc d'erreurs. --}}
                    </div>
                {{-- Termine le contrôle des erreurs. --}}
                @endif
                {{-- Envoie réellement le formulaire au contrôleur bancaire. --}}
                <form action="{{ route('admin.bank-accounts.store') }}" method="POST" enctype="multipart/form-data">
                    {{-- Protège le formulaire contre les requêtes intersites. --}}
                    @csrf
                    {{-- Rend le tableau du template utilisable sur téléphone. --}}
                    <div class="table-responsive">
                        {{-- Reprend le tableau à quatre colonnes du formateur. --}}
                        <table class="table text-white">
                            {{-- Ouvre les lignes de saisie. --}}
                            <tbody>
                                {{-- Présente le nom et le CNIC. --}}
                                <tr>
                                    {{-- Indique le nom complet du client. --}}
                                    <th><label for="name">Name</label></th>
                                    {{-- Permet de saisir le nom du client. --}}
                                    <td><input required id="name" type="text" name="name" value="{{ old('name') }}" maxlength="255" class="form-control input-sm"></td>
                                    {{-- Indique le CNIC du titulaire. --}}
                                    <th><label for="cnic">CNIC</label></th>
                                    {{-- Conserve le CNIC sous forme textuelle. --}}
                                    <td><input required id="cnic" type="text" name="cnic" value="{{ old('cnic') }}" maxlength="30" class="form-control input-sm"></td>
                                {{-- Termine la ligne. --}}
                                </tr>
                                {{-- Regroupe le numéro généré et le type de compte. --}}
                                <tr>
                                    {{-- Identifie le numéro de compte. --}}
                                    <th>Account Number</th>
                                    {{-- Empêche l'utilisateur d'imposer un numéro. --}}
                                    <td><input type="text" class="form-control input-sm" placeholder="Généré à l'enregistrement" readonly></td>
                                    {{-- Indique le type de compte. --}}
                                    <th><label for="account_type">Account Type</label></th>
                                    {{-- Propose uniquement les deux choix du template. --}}
                                    <td><select required id="account_type" name="account_type" class="form-control input-sm">
                                        {{-- Présente le type courant. --}}
                                        <option value="current" {{ old('account_type', 'current') === 'current' ? 'selected' : '' }}>Current</option>
                                        {{-- Présente le type épargne. --}}
                                        <option value="saving" {{ old('account_type') === 'saving' ? 'selected' : '' }}>Saving</option>
                                    {{-- Termine la liste déroulante. --}}
                                    </select></td>
                                {{-- Termine la deuxième ligne. --}}
                                </tr>
                                {{-- Regroupe les informations de résidence. --}}
                                <tr>
                                    {{-- Présente le champ de ville. --}}
                                    <th><label for="city">City</label></th>
                                    {{-- Saisit la ville. --}}
                                    <td><input required id="city" type="text" name="city" value="{{ old('city') }}" maxlength="100" class="form-control input-sm"></td>
                                    {{-- Présente le champ d'adresse. --}}
                                    <th><label for="address">Address</label></th>
                                    {{-- Saisit l'adresse postale. --}}
                                    <td><input required id="address" type="text" name="address" value="{{ old('address') }}" maxlength="1000" class="form-control input-sm"></td>
                                {{-- Termine la ligne. --}}
                                </tr>
                                {{-- Regroupe la connexion future du client. --}}
                                <tr>
                                    {{-- Présente le champ de l'adresse électronique. --}}
                                    <th><label for="email">Email</label></th>
                                    {{-- Saisit une adresse électronique unique. --}}
                                    <td><input required id="email" type="email" name="email" value="{{ old('email') }}" maxlength="255" class="form-control input-sm"></td>
                                    {{-- Présente le mot de passe du compte client. --}}
                                    <th><label for="password">Password</label></th>
                                    {{-- Masque le mot de passe pendant la saisie. --}}
                                    <td><input required id="password" type="password" name="password" minlength="8" autocomplete="new-password" class="form-control input-sm"></td>
                                {{-- Termine la ligne. --}}
                                </tr>
                                {{-- Ajoute une confirmation pour éviter les erreurs de mot de passe. --}}
                                <tr>
                                    {{-- Affiche l'étiquette de confirmation. --}}
                                    <th><label for="password_confirmation">Confirm Password</label></th>
                                    {{-- Vérifie les deux saisies sur le serveur. --}}
                                    <td><input required id="password_confirmation" type="password" name="password_confirmation" minlength="8" autocomplete="new-password" class="form-control input-sm"></td>
                                    {{-- Conserve la deuxième moitié de la rangée libre. --}}
                                    <th></th><td></td>
                                {{-- Termine la rangée supplémentaire. --}}
                                </tr>
                                {{-- Regroupe le montant fictif et la provenance des revenus. --}}
                                <tr>
                                    {{-- Présente le solde initial de démonstration. --}}
                                    <th><label for="opening_balance">Deposit (demo)</label></th>
                                    {{-- Limite la valeur à au moins 500 comme le modèle d'origine. --}}
                                    <td><input required id="opening_balance" type="number" min="500" step="0.01" name="opening_balance" value="{{ old('opening_balance', '500') }}" class="form-control input-sm"></td>
                                    {{-- Affiche la source des revenus. --}}
                                    <th><label for="source_of_income">Source of income</label></th>
                                    {{-- Accepte une description facultative. --}}
                                    <td><input id="source_of_income" type="text" name="source_of_income" value="{{ old('source_of_income') }}" maxlength="150" class="form-control input-sm"></td>
                                {{-- Termine la ligne. --}}
                                </tr>
                                {{-- Regroupe le contact et la photo du client. --}}
                                <tr>
                                    {{-- Présente le numéro de contact. --}}
                                    <th><label for="phone">Contact Number</label></th>
                                    {{-- Accepte un numéro sous forme de texte pour préserver les zéros. --}}
                                    <td><input required id="phone" type="tel" name="phone" value="{{ old('phone') }}" maxlength="30" class="form-control input-sm"></td>
                                    {{-- Présente la photographie facultative. --}}
                                    <th><label for="photo">Photo</label></th>
                                    {{-- Autorise le choix d'un fichier PNG ou JPEG. --}}
                                    <td><input id="photo" type="file" name="photo" accept="image/png,image/jpeg" class="form-control input-sm"></td>
                                {{-- Termine la rangée. --}}
                                </tr>
                                {{-- Présente les boutons de commande du formulaire. --}}
                                <tr>
                                    {{-- Réserve toute la largeur aux boutons. --}}
                                    <td colspan="4">
                                        {{-- Enregistre le compte si toutes les validations réussissent. --}}
                                        <button type="submit" class="btn btn-primary btn-sm">Save Account</button>
                                        {{-- Vide les champs saisis dans le formulaire. --}}
                                        <button type="reset" class="btn btn-secondary btn-sm">Reset</button>
                                    {{-- Ferme la cellule des commandes. --}}
                                    </td>
                                {{-- Termine la dernière ligne. --}}
                                </tr>
                            {{-- Ferme les rangées de saisie. --}}
                            </tbody>
                        {{-- Ferme le tableau du formulaire. --}}
                        </table>
                    {{-- Termine le défilement horizontal du formulaire. --}}
                    </div>
                {{-- Termine le formulaire d'enregistrement. --}}
                </form>
            {{-- Termine le fond sombre du formulaire. --}}
            </div>
            {{-- Conserve la signature du template. --}}
            <div class="card-footer text-muted">MCB Bank</div>
        {{-- Ferme la carte du formulaire. --}}
        </div>
    {{-- Termine le conteneur principal. --}}
    </div>
{{-- Termine le contenu de cette vue. --}}
@endsection
