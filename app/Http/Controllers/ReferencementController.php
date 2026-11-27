<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Projet;
use Illuminate\Http\Response;

/**
 * Fichiers destinés aux moteurs de recherche, générés à partir du contenu publié.
 */
class ReferencementController extends Controller
{
    public function sitemap(): Response
    {
        $pages = collect(['accueil' => 1.0, 'a-propos' => 0.8, 'projets.index' => 0.9, 'services' => 0.9, 'parcours' => 0.7, 'blog.index' => 0.8, 'outils' => 0.5, 'documents.index' => 0.6, 'contact' => 0.8])
            ->map(fn (float $priorite, string $route): array => ['url' => route($route), 'modifie_le' => null, 'priorite' => $priorite]);

        $projets = Projet::publies()->get(['slug', 'updated_at'])
            ->map(fn (Projet $projet): array => ['url' => route('projets.afficher', $projet), 'modifie_le' => $projet->updated_at, 'priorite' => 0.7]);

        $articles = Article::visibles()->get(['slug', 'updated_at'])
            ->map(fn (Article $article): array => ['url' => route('blog.afficher', $article), 'modifie_le' => $article->updated_at, 'priorite' => 0.6]);

        return response()
            ->view('referencement.sitemap', ['urls' => $pages->values()->concat($projets)->concat($articles)])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $contenu = implode("\n", [
            'User-agent: *',
            'Allow: /',
            'Disallow: /administration',
            'Disallow: /acces-reserve',
            'Sitemap: '.route('referencement.sitemap'),
            '',
        ]);

        return response($contenu)->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
