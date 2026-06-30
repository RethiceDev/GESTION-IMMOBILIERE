<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'message',
        'url',
        'lu',
        'bien_id',
        'user_id'
    ];

    // Relation avec le bien
    public function bien()
    {
        return $this->belongsTo(Bien::class);
    }
   

        public function user() {
            return $this->belongsTo(User::class);
        }
            
}