{{-- Réutilise la navigation et les styles de l'espace administrateur. --}}
@extends('admin_layout.master')
{{-- Définit le titre de la gestion des messages. --}}
@section('title', 'Feedback clients - MCB Bank')
{{-- Ouvre le contenu issu du template mfeedback.html. --}}
@section('content')
    {{-- Centre la carte des feedbacks. --}}
    <div class="container">
        {{-- Reprend le style de carte administrateur du modèle d'origine. --}}
        <div class="card w-100 text-center shadowBlue">
            {{-- Affiche le titre du tableau. --}}
            <div class="card-header">Feedback from Account Holder</div>
            {{-- Ouvre le corps de la carte. --}}
            <div class="card-body">
                {{-- Affiche la confirmation après une suppression réelle. --}}
                @if (session('success'))
                    {{-- Présente le message retourné par le contrôleur. --}}
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                {{-- Termine l'alerte. --}}
                @endif
                {{-- Évite un dépassement de largeur sur petit écran. --}}
                <div class="table-responsive">
                    {{-- Crée la table sombre du template fourni. --}}
                    <table class="table table-bordered table-sm bg-dark text-white">
                        {{-- Déclare les en-têtes attendus. --}}
                        <thead>
                            {{-- Commence la ligne des colonnes. --}}
                            <tr>
                                {{-- Affiche le nom de l'expéditeur. --}}
                                <th scope="col">From</th>
                                {{-- Affiche le numéro de compte. --}}
                                <th scope="col">Account No.</th>
                                {{-- Affiche le contact du client. --}}
                                <th scope="col">Contact</th>
                                {{-- Affiche le message envoyé. --}}
                                <th scope="col">Message</th>
                                {{-- Affiche les actions disponibles. --}}
                                <th scope="col">Action</th>
                            {{-- Termine l'en-tête. --}}
                            </tr>
                        {{-- Ferme les intitulés. --}}
                        </thead>
                        {{-- Ouvre les données dynamiques provenant de MySQL. --}}
                        <tbody>
                            {{-- Parcourt les messages disponibles pour l'administrateur. --}}
                            @forelse ($feedbacks as $feedback)
                                {{-- Crée une ligne par message réellement enregistré. --}}
                                <tr>
                                    {{-- Affiche le nom du client en échappant le HTML. --}}
                                    <td>{{ $feedback->user->name }}</td>
                                    {{-- Affiche le compte même s'il a depuis été archivé. --}}
                                    <td>{{ $feedback->bankAccount->account_number }}</td>
                                    {{-- Montre le contact disponible dans le profil du client. --}}
                                    <td>{{ $feedback->user->phone ?? 'Non renseigné' }}</td>
                                    {{-- Affiche le texte sans exécuter de HTML. --}}
                                    <td style="white-space:pre-line">{{ $feedback->message }}</td>
                                    {{-- Réserve la dernière colonne à la suppression. --}}
                                    <td>
                                        {{-- Déclenche une suppression par requête protégée après confirmation. --}}
                                        <form method="POST" action="{{ route('admin.feedback.destroy', ['feedbackId' => $feedback->id]) }}" onsubmit="return confirm('Supprimer ce feedback ?');">
                                            {{-- Ajoute la protection CSRF. --}}
                                            @csrf
                                            {{-- Transforme le formulaire HTML en requête DELETE Laravel. --}}
                                            @method('DELETE')
                                            {{-- Envoie la demande de suppression du message choisi. --}}
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        {{-- Termine le formulaire de suppression. --}}
                                        </form>
                                    {{-- Ferme la cellule des actions. --}}
                                    </td>
                                {{-- Ferme la ligne courante. --}}
                                </tr>
                            {{-- Affiche une explication si la table est encore vide. --}}
                            @empty
                                {{-- Étend la cellule vide sur les cinq colonnes. --}}
                                <tr><td colspan="5">Aucun feedback client pour le moment.</td></tr>
                            {{-- Termine la boucle Blade. --}}
                            @endforelse
                        {{-- Termine le tableau. --}}
                        </tbody>
                    {{-- Ferme le tableau. --}}
                    </table>
                {{-- Ferme la zone défilable. --}}
                </div>
                {{-- Ajoute la pagination adaptée à Bootstrap 4. --}}
                <div class="d-flex justify-content-center">{{ $feedbacks->links('pagination::bootstrap-4') }}</div>
            {{-- Termine le contenu de la carte. --}}
            </div>
            {{-- Conserve la signature du template. --}}
            <div class="card-footer text-muted">MCB Bank</div>
        {{-- Ferme la carte. --}}
        </div>
    {{-- Ferme le conteneur. --}}
    </div>
{{-- Termine le contenu de la page. --}}
@endsection
