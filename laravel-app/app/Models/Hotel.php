<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Hotel extends Model
{
    protected $fillable = [
        'nom', 'ville', 'etoiles', 'prix_nuit', 'description', 'emoji', 'couleur', 'photo',
    ];

    protected function casts(): array
    {
        return ['prix_nuit' => 'decimal:2'];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /** Étoiles affichables : ★★★★☆ */
    public function etoilesAffichage(): string
    {
        return str_repeat('★', $this->etoiles) . str_repeat('☆', 5 - $this->etoiles);
    }

    /** URL publique de la photo (null si aucune photo) */
    public function photoUrl(): ?string
    {
        return $this->photo ? asset('images/hotels/' . $this->photo) : null;
    }
}
