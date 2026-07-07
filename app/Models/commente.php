<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\post;
class commente extends Model
{
    protected $fillable = [
        'post_id',
        'body',
    ];
    public function post(){
        return $this->belongsTo(post::class);
    }
}
