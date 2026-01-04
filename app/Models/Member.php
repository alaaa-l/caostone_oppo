<?php

namespace App\Models;

use App\Models\Post;
use App\Models\User;
use App\Models\Funding;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Member extends Model
{
    use HasFactory;
    protected $fillable = ['gender', 'date_of_birth','phone','location','occupation'];

    public function user(){
        return $this->belongsTo(User::class, 'id');
    }    
    public function posts(){
        return $this->hasMany(Post::class, 'user_id');
    }
    public function fundings(){
        return $this->hasMany(Funding::class, 'lender_id');
    }
}
