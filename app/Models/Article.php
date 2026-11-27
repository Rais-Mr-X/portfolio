<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

/**
 * Article de blog rédigé en Markdown.
 */
class Article extends Model
{
    use HasFactory;

    protected $fillable = ['titre', 'slug', 'categorie', 'extrait', 'contenu', 'couverture', 'publie', 'publie_le'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['publie' => 'boolean', 'publie_le' => 'datetime'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Articles visibles : publiés et dont la date de publication est passée (programmation possible).
     */
    #[Scope]
    protected function visibles(Builder $requete): void
    {
        $requete->where('publie', true)->where('publie_le', '<=', now())->orderByDesc('publie_le');
    }

    public function estVisible(): bool
    {
        return $this->publie && $this->publie_le?->isPast();
    }

    /**
     * Contenu converti en HTML : le HTML brut et les liens dangereux du Markdown sont neutralisés.
     */
    public function contenuHtml(): HtmlString
    {
        return new HtmlString(Str::markdown($this->contenu, ['html_input' => 'escape', 'allow_unsafe_links' => false]));
    }

    public function minutesDeLecture(): int
    {
        return max(1, (int) ceil(str_word_count(strip_tags($this->contenu)) / 200));
    }

    protected function urlCouverture(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->couverture ? asset('storage/'.$this->couverture) : null);
    }
}
