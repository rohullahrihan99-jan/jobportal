<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class role extends Model
{
    protected $fillable = ['user_id,role_id'];
    public function users(){
        return $this->belongsToMany(User::class);
    }

    
}
