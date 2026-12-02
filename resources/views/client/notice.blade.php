{{-- Utilise les mêmes styles que la page notice.html du template. --}}
@extends('client_layout.master')
{{-- Définit le titre des notifications client. --}}
@section('title', 'Notifications - MCB Bank')
{{-- Commence la page des notifications personnelles. --}}
@section('content')
    {{-- Centre le contenu comme dans le template original. --}}
    <div class="container">
        {{-- Conserve les dimensions générales de la carte. --}}
        <div class="card w-75 mx-auto shadowBlack">
            {{-- Reprend le titre du modèle fourni. --}}
            <div class="card-header text-center">Notification from Bank</div>
            {{-- Ouvre la zone principale des notifications. --}}
            <div class="card-body">
                {{-- Affiche une confirmation lorsqu'un message est marqué lu. --}}
                @if (session('success'))
                    {{-- Présente la confirmation provenant du contrôleur. --}}
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                {{-- Termine la confirmation. --}}
                @endif
                {{-- Parcourt uniquement les messages reçus par le client authentifié. --}}
                @forelse ($notices as $notice)
                    {{-- Reprend la présentation verte de la notification d'origine. --}}
                    <div class="alert alert-success">
                        {{-- Affiche la date et le numéro du compte associé. --}}
                        <p class="mb-1"><strong>Account #{{ $notice->bankAccount->account_number }}</strong> · {{ $notice->created_at->format('d/m/Y H:i') }}</p>
                        {{-- Signale si le client a déjà marqué ce message comme lu. --}}
                        <p class="small mb-1">{{ $notice->read_at ? 'Lu' : 'Non lu' }}</p>
                        {{-- Affiche le texte, avec échappement HTML et conservation des lignes. --}}
                        <p class="mb-2" style="white-space:pre-line">{{ $notice->message }}</p>
                        {{-- Propose la validation de lecture si le message est encore non lu. --}}
                        @if ($notice->read_at === null)
                            {{-- Envoie la modification au serveur par une méthode POST protégée. --}}
                            <form method="POST" action="{{ route('client.notices.read', ['noticeId' => $notice->id]) }}">
                                {{-- Ajoute la protection CSRF du formulaire. --}}
                                @csrf
                                {{-- Permet au client de marquer ce message comme lu. --}}
                                <button type="submit" class="btn btn-outline-success btn-sm">Marquer comme lu</button>
                            {{-- Ferme le formulaire d'accusé de lecture. --}}
                            </form>
                        {{-- Termine le contrôle de l'état de lecture. --}}
                        @endif
                    {{-- Ferme la carte d'une notification. --}}
                    </div>
                {{-- Affiche un état vide si aucun message n'existe. --}}
                @empty
                    {{-- Explique l'absence de notification personnelle. --}}
                    <p class="text-muted">Aucune notification pour le moment.</p>
                {{-- Termine la liste des notifications. --}}
                @endforelse
                {{-- Affiche la pagination si plusieurs messages existent. --}}
                {{ $notices->links('pagination::bootstrap-4') }}
            {{-- Ferme le corps de la carte. --}}
            </div>
            {{-- Conserve le pied de page du template. --}}
            <div class="card-footer text-muted text-center">MCB Bank</div>
        {{-- Termine la carte. --}}
        </div>
    {{-- Ferme la page. --}}
    </div>
{{-- Termine le contenu de la vue. --}}
@endsection
