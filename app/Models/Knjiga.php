<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Knjiga extends Model
{
    use HasFactory;
    protected $table = 'knjige';
    protected $fillable = ['autor_id', 'naslov', 'godina', 'zanr', 'opis'];

    public function autor()
    {
        return $this->belongsTo(Autor::class);
    }
}