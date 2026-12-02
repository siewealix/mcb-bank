{{-- Réutilise la structure du template client fournie dans le TP. --}}
@extends('client_layout.master')
{{-- Définit le titre du formulaire. --}}
@section('title', 'Contact Us - MCB Bank')
{{-- Ouvre le contenu original du fichier feedback.html. --}}
@section('content')
    {{-- Centre le formulaire de contact. --}}
    <div class="container">
        {{-- Crée une carte blanche semblable au modèle du formateur. --}}
        <div class="card w-75 mx-auto shadowBlack">
            {{-- Conserve l'intitulé Help Card du modèle. --}}
            <div class="card-header text-center">Help Card</div>
            {{-- Ouvre la carte contenant le formulaire. --}}
            <div class="card-body">
                {{-- Affiche le message après envoi réussi. --}}
                @if (session('success'))
                    {{-- Affiche la confirmation de Laravel. --}}
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                {{-- Termine la confirmation. --}}
                @endif
                {{-- Signale les champs qui n'ont pas passé la validation. --}}
                @if ($errors->any())
                    {{-- Regroupe les erreurs du formulaire dans une alerte. --}}
                    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                {{-- Termine les erreurs. --}}
                @endif
                {{-- Empêche un envoi sans compte actif. --}}
                @if ($accounts->isEmpty())
                    {{-- Explique pourquoi le formulaire ne peut pas être utilisé. --}}
                    <p class="alert alert-warning">Vous ne disposez d'aucun compte bancaire actif pour envoyer un feedback.</p>
                {{-- Montre le formulaire si un compte actif existe. --}}
                @else
                    {{-- Soumet le message à la méthode store du contrôleur client. --}}
                    <form method="POST" action="{{ route('client.feedback.store') }}">
                        {{-- Ajoute la protection CSRF exigée par Laravel. --}}
                        @csrf
                        {{-- Reprend le cadre vert du template initial. --}}
                        <div class="alert alert-success w-75 mx-auto">
                            {{-- Rappelle ce que le client doit saisir. --}}
                            <h5>Enter your message</h5>
                            {{-- Crée le groupe de sélection du compte. --}}
                            <div class="form-group">
                                {{-- Associe une étiquette au sélecteur. --}}
                                <label for="feedback-account">Account No.</label>
                                {{-- Envoie l'identifiant réel du compte choisi au serveur. --}}
                                <select id="feedback-account" name="bank_account_id" class="form-control" required>
                                    {{-- Affiche les comptes autorisés dans cette session. --}}
                                    @foreach ($accounts as $account)
                                        {{-- Compare le choix actuel avec la précédente saisie en cas d'erreur. --}}
                                        <option value="{{ $account->id }}" @selected(old('bank_account_id') == $account->id)>{{ $account->account_number }}</option>
                                    {{-- Termine la liste des comptes personnels. --}}
                                    @endforeach
                                {{-- Termine le sélecteur. --}}
                                </select>
                            {{-- Termine le groupe du numéro de compte. --}}
                            </div>
                            {{-- Présente la zone de saisie du message. --}}
                            <div class="form-group">
                                {{-- Lie une étiquette à la zone de texte. --}}
                                <label for="feedback-message">Message</label>
                                {{-- Échappe automatiquement l'ancien contenu en cas d'erreur de validation. --}}
                                <textarea id="feedback-message" name="message" class="form-control" rows="4" maxlength="2000" required placeholder="Write your message">{{ old('message') }}</textarea>
                            {{-- Termine la zone de saisie. --}}
                            </div>
                            {{-- Envoie le feedback réel vers Laravel. --}}
                            <button type="submit" class="btn btn-primary btn-block btn-sm my-1">Send</button>
                        {{-- Ferme le cadre vert du formulaire. --}}
                        </div>
                    {{-- Ferme le formulaire. --}}
                    </form>
                {{-- Termine le contrôle des comptes actifs. --}}
                @endif
            {{-- Termine la carte d'envoi. --}}
            </div>
            {{-- Conserve la signature du template d'origine. --}}
            <div class="card-footer text-muted text-center">MCB Bank</div>
        {{-- Termine la carte. --}}
        </div>
        {{-- Ajoute l'historique personnel, sans afficher les messages d'autrui. --}}
        <div class="card w-75 mx-auto mt-3">
            {{-- Présente la liste des messages déjà envoyés. --}}
            <div class="card-header">My feedbacks</div>
            {{-- Affiche les messages en conservant les retours à la ligne. --}}
            <div class="card-body">
                {{-- Parcourt les dix derniers messages du client. --}}
                @forelse ($feedbacks as $feedback)
                    {{-- Affiche le numéro du compte et la date d'envoi. --}}
                    <p class="mb-1"><strong>#{{ $feedback->bankAccount->account_number }}</strong> · {{ $feedback->created_at->format('d/m/Y H:i') }}</p>
                    {{-- Échappe le texte pour éviter l'interprétation de code HTML. --}}
                    <p class="alert alert-light" style="white-space:pre-line">{{ $feedback->message }}</p>
                {{-- Affiche un état vide tant qu'aucun message n'a été envoyé. --}}
                @empty
                    {{-- Explique l'absence de messages enregistrés. --}}
                    <p class="text-muted">Aucun feedback envoyé pour le moment.</p>
                {{-- Termine la boucle de messages. --}}
                @endforelse
                {{-- Affiche les liens de pagination Bootstrap. --}}
                {{ $feedbacks->links('pagination::bootstrap-4') }}
            {{-- Termine l'historique. --}}
            </div>
        {{-- Ferme la deuxième carte. --}}
        </div>
    {{-- Ferme le conteneur principal. --}}
    </div>
{{-- Termine le contenu client. --}}
@endsection
