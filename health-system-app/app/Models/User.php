<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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

    /**
     * Get user initials from name
     *
     * @return string
     */
    public function initials(): string
    {
        $name = trim($this->name);
        $initials = '';
        
        // Split name into words
        $words = explode(' ', $name);
        
        // Get first letter of first word
        if (count($words) > 0) {
            $initials .= strtoupper(substr($words[0], 0, 1));
        }
        
        // Get first letter of last word (if exists)
        if (count($words) > 1) {
            $initials .= strtoupper(substr($words[count($words) - 1], 0, 1));
        }
        
        return $initials;
    }
}