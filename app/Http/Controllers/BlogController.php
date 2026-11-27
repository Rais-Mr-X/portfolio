<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $requete): View
    {
        $categorie = $requete->string('categorie')->toString() ?: null;

        return view('public.blog', [
            'articles' => Article::visibles()->when($categorie, fn ($requeteArticles) => $requeteArticles->where('categorie', $categorie))->paginate(9)->withQueryString(),
            'categories' => Article::visibles()->reorder()->distinct()->orderBy('categorie')->pluck('categorie'),
            'categorieActive' => $categorie,
        ]);
    }

    public function afficher(Article $article): View
    {
        abort_unless($article->estVisible(), 404);

        return view('public.article', [
            'article' => $article,
            'suggestions' => Article::visibles()->whereKeyNot($article->getKey())->take(3)->get(),
        ]);
    }
}
