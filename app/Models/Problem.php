<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//use Illuminate\Database\Eloquent\Factories\HasFactory;

class Problem extends Model
{
  // use HasFactory;
    protected $fillable = ['user_id', 'title', 'description', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
   public function itMember()
{
   return $this->belongsTo(\App\Models\User::class, 'it_member_id'); 
}


   
}



