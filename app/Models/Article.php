<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Fournisseur;

class Article extends Model
{
    use HasFactory;
    protected $primaryKey = 'reference'; 
    protected $fillable = ['reference', 'description', 'prixFournisseur', 'Qtedispo', 'photo', 'fournisseur'];

    public function fournisseur(){
        return $this->belongsTo(Fournisseur::class, 'foreign_key');
    }
}
