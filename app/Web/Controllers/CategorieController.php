<?php

declare(strict_types=1);

namespace App\Web\Controllers;

use App\Models\Categorie;
use Core\Controller;
use Core\Request;

final class CategorieController extends Controller
{
    /** Liste les catégories visibles par l'utilisateur connecté. */
    public function index(Request $request): void
    {
        $categories = Categorie::ForUser((int) $this->auth->id());

        $this->view('categories/index.twig', ['categories' => $categories]);
    }

    /** Ajoute une catégorie personnalisée selon les besoins de l'utilisateur. */
    public function store(Request $request): void
    {
        $userId = (int) $this->auth->id();   
        $nom = trim((string) $request->input('nom', ''));
        $type = (string) $request->input('type', '');

        if ($nom === '' || mb_strlen($nom) > 80 || !in_array($type, ['revenu', 'depense'], true)) {
            $this->session->flash('error', 'Nom ou type invalide.');
            $this->redirect('/categories');
        }

        foreach (Categorie::ForUser($userId) as $c) {
            if (mb_strtolower($c['nom']) === mb_strtolower($nom) && $c['type'] === $type) {
                $this->session->flash('error', 'Cette catégorie existe déjà.');
                $this->redirect('/categories');
            }
        }

        Categorie::insert([
            'nom' => $nom,
            'type' => $type,
            'id_utilisateur' => $userId,
        ]);

        $this->session->flash('success', 'Catégorie ajoutée.');
        $this->redirect('/categories');
    }
}