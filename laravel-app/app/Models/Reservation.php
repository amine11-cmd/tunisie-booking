<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    protected $fillable = [
        'nom', 'email', 'telephone', 'hotel_id',
        'date_arrivee', 'date_depart', 'nb_personnes', 'message',
    ];

    protected function casts(): array
    {
        return [
            'date_arrivee' => 'date',
            'date_depart'  => 'date',
        ];
    }

    public function hotel(): BelongsTo
    {
        return $this->belongsTo(Hotel::class);
    }

    /** Nombre de nuits du séjour */
    public function nbNuits(): int
    {
        return (int) $this->date_arrivee->diffInDays($this->date_depart);
    }

    /** Prix total estimé (null si pas d'hôtel lié) */
    public function prixTotal(): ?float
    {
        return $this->hotel ? (float) $this->hotel->prix_nuit * $this->nbNuits() : null;
    }
}
