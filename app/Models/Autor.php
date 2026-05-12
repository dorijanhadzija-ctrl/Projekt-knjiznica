<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Autor extends Model
{
    use HasFactory;
    protected $table = 'autori';
    protected $fillable = ['ime', 'prezime', 'drzava', 'bio'];

    public function knjige()
    {
        return $this->hasMany(Knjiga::class);
    }
}