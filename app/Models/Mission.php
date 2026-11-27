<?php

namespace App\Models;

use App\Enums\StatutMission;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Number;

/**
 * Projet ou prestation suivi dans le CRM, du premier contact au paiement.
 */
class Mission extends Model
{
    use HasFactory;

    protected $fillable = ['contact_crm_id', 'titre', 'domaine', 'statut', 'description', 'montant', 'devise', 'montant_encaisse', 'date_debut', 'echeance'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'statut' => StatutMission::class,
            'montant' => 'decimal:2',
            'montant_encaisse' => 'decimal:2',
            'date_debut' => 'date',
            'echeance' => 'date',
        ];
    }

    /**
     * @return BelongsTo<ContactCrm, $this>
     */
    public function contact(): BelongsTo
    {
        return $this->belongsTo(ContactCrm::class, 'contact_crm_id');
    }

    /**
     * @return HasMany<NoteCrm, $this>
     */
    public function notes(): HasMany
    {
        return $this->hasMany(NoteCrm::class)->latest('date_echange');
    }

    public function estEnRetard(): bool
    {
        return $this->statut->estOuverte() && $this->echeance?->isPast();
    }

    public function resteAEncaisser(): float
    {
        return max(0, (float) $this->montant - (float) $this->montant_encaisse);
    }

    public function formater(float|string|null $valeur): string
    {
        return $valeur === null ? '—' : Number::currency((float) $valeur, $this->devise, 'fr');
    }
}
