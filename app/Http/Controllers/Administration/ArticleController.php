<?php

namespace App\Http\Controllers\Administration;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerArticleRequest;
use App\Models\Article;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    public function index(): View
    {
        return view('administration.articles.index', ['articles' => Article::query()->latest('publie_le')->latest()->paginate(15)]);
    }

    public function create(): View
    {
        return view('administration.articles.formulaire', ['article' => new Article(['publie_le' => now()])]);
    }

    public function store(EnregistrerArticleRequest $requete): RedirectResponse
    {
        Article::query()->create($this->donnees($requete, new Article));

        return to_route('administration.articles.index')->with('succes', 'Article enregistré.');
    }

    public function edit(Article $article): View
    {
        return view('administration.articles.formulaire', compact('article'));
    }

    public function update(EnregistrerArticleRequest $requete, Article $article): RedirectResponse
    {
        $article->update($this->donnees($requete, $article));

        return to_route('administration.articles.index')->with('succes', 'Article mis à jour.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        if ($article->couverture) {
            Storage::disk('public')->delete($article->couverture);
        }

        $article->delete();

        return back()->with('succes', 'Article supprimé.');
    }

    /**
     * @return array<string, mixed>
     */
    private function donnees(EnregistrerArticleRequest $requete, Article $article): array
    {
        $donnees = [...$requete->safe()->except('couverture'), 'publie_le' => $requete->date('publie_le') ?? now()];

        if ($requete->hasFile('couverture')) {
            if ($article->couverture) {
                Storage::disk('public')->delete($article->couverture);
            }

            $donnees['couverture'] = $requete->file('couverture')->store('blog', 'public');
        }

        return $donnees;
    }
}
