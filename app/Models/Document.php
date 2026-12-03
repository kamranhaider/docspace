<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'content',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function shares()
    {
        return $this->hasMany(DocumentShare::class);
    }
    
}
