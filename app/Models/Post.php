<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Post extends Model
{
    use HasFactory;
     protected $fillable=[
   'title',  'user_id','image','body'
];
   public function user(){
  return  $this->belongsTo(User::class);
   }

// public function setPostImage($value){
//     $this->attributes['post_image'] = asset($value); //accessor

// }

// public function getPostImage($value){

// return asset( $value);//mutator
// }

}

