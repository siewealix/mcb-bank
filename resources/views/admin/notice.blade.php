{{-- Utilise les styles et la navigation du layout administrateur. --}}
@extends('admin_layout.master')
{{-- Définit le titre du formulaire de notification. --}}
@section('title', 'Notification client - MCB Bank')
{{-- Commence le contenu issu du template mnotice.html. --}}
@section('content')
    {{-- Centre la page d'envoi de notification. --}}
    <div class="container">
        {{-- Reprend le cadre du template de l'administration. --}}
        <div class="card w-100 text-center shadowBlue">
            {{-- Affiche le nom du destinataire issu de la base. --}}
            <div class="card-header">Send Notice to {{ $account->user->name }}</div>
            {{-- Commence le corps de la carte. --}}
            <div class="card-body">
                {{-- Montre un message de confirmation après l'envoi réussi. --}}
                @if (session('success'))
                    {{-- Affiche la réponse de Laravel. --}}
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                {{-- Termine le message de succès. --}}
                @endif
                {{-- Présente les erreurs de validation du message. --}}
                @if ($errors->any())
                    {{-- Affiche la première erreur à corriger. --}}
                    <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
                {{-- Termine l'affichage des erreurs. --}}
                @endif
                {{-- Envoie le formulaire au vrai compte ciblé. --}}
                <form method="POST" action="{{ route('admin.accounts.notice.store', ['accountNumber' => $account->account_number]) }}">
                    {{-- Protège l'envoi contre les requêtes forgées. --}}
                    @csrf
                    {{-- Reprend le panneau vert de mnotice.html. --}}
                    <div class="alert alert-success w-75 mx-auto">
                        {{-- Rappelle le destinataire du message. --}}
                        <h5>Write notice for {{ $account->user->name }}</h5>
                        {{-- Affiche le compte concerné, sans permettre de modifier son propriétaire. --}}
                        <p class="text-muted">Account No. : {{ $account->account_number }}</p>
                        {{-- Associe un libellé au champ de message. --}}
                        <label for="notice-message">Notification message</label>
                        {{-- Conserve le message précédent uniquement en cas d'erreur de validation. --}}
                        <textarea id="notice-message" name="message" class="form-control" rows="4" maxlength="2000" required placeholder="Write your message">{{ old('message') }}</textarea>
                        {{-- Active enfin le bouton d'envoi. --}}
                        <button type="submit" class="btn btn-primary btn-block btn-sm my-1">Send</button>
                    {{-- Ferme la zone de rédaction. --}}
                    </div>
                {{-- Ferme le formulaire protégé. --}}
                </form>
            {{-- Termine le corps principal. --}}
            </div>
            {{-- Conserve la signature du modèle. --}}
            <div class="card-footer text-muted">MCB Bank</div>
        {{-- Termine la carte d'envoi. --}}
        </div>
    {{-- Termine le conteneur. --}}
    </div>
{{-- Termine le contenu de la page administrateur. --}}
@endsection
