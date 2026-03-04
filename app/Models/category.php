<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\post;

class category extends Model
{
    use HasFactory;

    protected $fillable = ['name','slug','status'];

     public function user(){
    return $this->belongsTo(User::class,'created_by','id');
    }


    public function posts()
    {
        return $this->hasMany(Post::class, 'category_slug');
}




}
