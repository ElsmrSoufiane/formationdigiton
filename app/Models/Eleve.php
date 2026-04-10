<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Eleve extends Model
{
    use HasFactory;

    protected $fillable = ['nom', 'age', 'note', 'image', 'email'];

    public function absences()
    {
        return $this->hasMany(Absence::class);
    }
}