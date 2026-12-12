<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    /** @use HasFactory<\Database\Factories\PostFactory> */
    use HasFactory;
    protected $table = "posty";
    protected $fillable = [
        'tytul',
        //'autor',
        //'email',
        'tresc',
        'user_id'
    ];
    public function user() {
        return $this->belongsTo(User::class);
    }
}
