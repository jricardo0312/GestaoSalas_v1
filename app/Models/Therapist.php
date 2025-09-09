<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Therapist extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'crp',
        'full_name',
        'cpf',
        'rg',
        'address',
        'education',
        'dob',
        'phone',
        'role',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    public function getDobFormattedAttribute()
    {
        if (empty($this->dob)) {
            return null;
        }

        if ($this->dob instanceof \Carbon\Carbon) {
            return $this->dob->format('d/m/Y');
        }

        if (is_string($this->dob) && preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $this->dob, $matches)) {
            return $matches[3] . '/' . $matches[2] . '/' . $matches[1];
        }

        return $this->dob;
    }
}
