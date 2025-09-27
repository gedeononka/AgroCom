<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

   protected $fillable = [
    'name',
    'email',
    'password',
    'phone',
    'address',
    'user_type',
    'is_active',
    'blocked', // Ajouter cette ligne
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Un producteur a plusieurs produits
    public function produits()
    {
        return $this->hasMany(Produit::class);
    }

    // Un utilisateur (acheteur) a plusieurs commandes
    public function commandes()
    {
        return $this->hasMany(Commande::class);
    }
    // Dans le modèle User
public function block()
{
    return $this->update(['is_active' => false]);
}

public function unblock()
{
    return $this->update(['is_active' => true]);
}

public function isBlocked()
{
    return !$this->is_active;
}
}
