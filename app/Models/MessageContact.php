<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Message laissé par un visiteur via le formulaire de contact.
 */
class MessageContact extends Model
{
    protected $table = 'messages_contact';

    protected $fillable = ['nom', 'email', 'telephone', 'organisation', 'sujet', 'message'];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['lu_le' => 'datetime'];
    }
}
