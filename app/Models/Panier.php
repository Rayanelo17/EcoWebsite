<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Article;
use App\Models\Achate;

class Panier extends Model
{
    use HasFactory;
    protected $fillable = ['article', 'Qte', 'prix', 'achat'];
    
    public function article(){
        return $this->belongsTo(Article::class, 'foreign_key');
    }
 
    public function achat(){
        return $this->belongsTo(Achat::class, 'foreign_key');
    }
}
