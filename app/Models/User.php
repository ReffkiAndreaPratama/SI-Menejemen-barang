<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'foto_profil',
];

// helper (opsional tapi rapi)
public function isAdmin()
{
    return $this->role === 'admin';
}

public function isStaff()
{
    return $this->role === 'staff';
}

// Getter untuk foto profil atau avatar default
public function getFotoAttribute()
{
    if ($this->foto_profil && file_exists(public_path('foto_profil/' . $this->foto_profil))) {
        return asset('foto_profil/' . $this->foto_profil);
    }
    return $this->getAvatarDefault();
}

public function getAvatarDefault()
{
    // Generate avatar default dengan inisial nama
    $name = $this->name;
    $initials = '';
    foreach (explode(' ', $name) as $word) {
        $initials .= substr($word, 0, 1);
    }
    $initials = strtoupper(substr($initials, 0, 2));
    
    // Generate warna berdasarkan user id
    $colors = ['#3b82f6', '#ef4444', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899'];
    $color = $colors[$this->id % count($colors)];
    
    return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200' viewBox='0 0 200 200'%3E%3Crect width='200' height='200' fill='" . urlencode($color) . "'/%3E%3Ctext x='50%25' y='50%25' font-size='80' font-weight='bold' fill='white' text-anchor='middle' dy='.3em' font-family='Arial'%3E" . urlencode($initials) . "%3C/text%3E%3C/svg%3E";
}

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
