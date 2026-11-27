<?php

namespace App\Models;

use App\Enums\TypeNoteCrm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Échange ou événement consigné sur une mission (appel, réunion, paiement…).
 */
class NoteCrm extends Model
{
    use HasFactory;

    protected $table = 'notes_crm';

    protected $fillable = ['mission_id', 'type', 'contenu', 'date_echange'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['type' => TypeNoteCrm::class, 'date_echange' => 'datetime'];
    }

    /**
     * @return BelongsTo<Mission, $this>
     */
    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }
}
