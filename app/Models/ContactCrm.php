<?php

namespace App\Models;

use App\Enums\TypeContactCrm;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Personne ou organisation suivie dans le CRM (prospect, client, partenaire…).
 */
class ContactCrm extends Model
{
    use HasFactory;

    protected $table = 'contacts_crm';

    protected $fillable = ['type', 'nom', 'organisation', 'email', 'telephone', 'source', 'notes'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['type' => TypeContactCrm::class];
    }

    /**
     * @return HasMany<Mission, $this>
     */
    public function missions(): HasMany
    {
        return $this->hasMany(Mission::class);
    }

    public function libelleComplet(): string
    {
        return $this->organisation ? $this->nom.' ('.$this->organisation.')' : $this->nom;
    }
}
