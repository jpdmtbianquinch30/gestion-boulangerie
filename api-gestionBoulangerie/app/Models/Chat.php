<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    protected $table = 'chats';

    protected $fillable = [
        'user_id', // ID de l'utilisateur (client ou employé)
        'message', // Contenu du message
        'type', // Type de message (client, employé, system)
        'lu_le', // Date de lecture du message
    ];

    /**
     * Relation avec l'utilisateur.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
