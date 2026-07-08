<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\commente;


class post extends Model
{
    //
    use HasFactory , SoftDeletes;
    // protected $dates = ["trachedfiles"];

    protected $table = "posts";
    protected $fillable = [
        "name","description"
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function comments(){
        return $this->hasMany(Commente::class);
    }
    
}
