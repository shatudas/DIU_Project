<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\category;


class post extends Model
{
 use HasFactory;
  protected $guarded = ['id'];

  public function user(){
   return $this->belongsTo(User::class,'created_by','id');
  }

   public function category(){
   return $this->belongsTo(category::class,'category_slug','slug');
  }

}
