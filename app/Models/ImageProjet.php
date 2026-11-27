<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

/**
 * Photo supplémentaire rattachée à un projet.
 */
class ImageProjet extends Model
{
    use HasFactory;

    protected $table = 'images_projet';

    protected $fillable = ['projet_id', 'chemin', 'legende', 'ordre'];

    /**
     * @return BelongsTo<Projet, $this>
     */
    public function projet(): BelongsTo
    {
        return $this->belongsTo(Projet::class);
    }

    protected function url(): Attribute
    {
        return Attribute::get(fn (): string => Str::startsWith($this->chemin, 'images/') ? asset($this->chemin) : asset('storage/'.$this->chemin));
    }
}
