<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Client;

class Achate extends Model
{
    use HasFactory;
    protected $primaryKey = 'Nligne';
    protected $fillable = ['Nligne', 'datachat', 'client'];
    public function client(){
        return $this->belongsTo(Client::class, 'foreign_key' );
    }
}
