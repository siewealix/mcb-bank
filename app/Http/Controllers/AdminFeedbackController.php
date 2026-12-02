<?php

// Définit l'espace de noms des contrôleurs Laravel.
namespace App\Http\Controllers;

// Importe le modèle des feedbacks.
use App\Models\Feedback;
// Indique le type de réponse après une suppression.
use Illuminate\Http\RedirectResponse;
// Indique le type de réponse des pages HTML.
use Illuminate\View\View;

// Regroupe la lecture et la suppression des feedbacks par l'administrateur.
class AdminFeedbackController extends Controller
{
    // Affiche tous les messages avec leurs auteurs et comptes.
    public function index(): View
    {
        // Prépare une recherche des messages présents dans la base.
        $feedbacks = Feedback::query()
            // Charge les auteurs pour remplir la colonne From.
            ->with(['user', 'bankAccount'])
            // Montre les messages les plus récents en premier.
            ->latest()
            // Répartit les résultats sur des pages de dix lignes.
            ->paginate(10);

        // Envoie les données réelles au template administratif mfeedback.html.
        return view('admin.feedback', ['feedbacks' => $feedbacks]);
    }

    // Supprime le feedback sélectionné par l'administrateur.
    public function destroy(int $feedbackId): RedirectResponse
    {
        // Recherche le message grâce à son identifiant et retourne une erreur 404 si besoin.
        $feedback = Feedback::query()->findOrFail($feedbackId);

        // Supprime uniquement le message, sans toucher à son auteur ni à son compte.
        $feedback->delete();

        // Retourne à la liste avec une confirmation.
        return redirect()->route('admin.feedback')->with('success', 'Le feedback a été supprimé.');
    }
}
