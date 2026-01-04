<?php

namespace App\Models;

use App\Models\Post;
use App\Models\Member;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Funding extends Model
{
    use HasFactory;
    protected $fillable = ['post_id', 'lender_id','amount'];

    public function post(){
        return $this->belongsTo(Post::class, 'post_id');
    }    

    public function member(){
        return $this->belongsTo(Member::class, 'lender_id');
    }    

}
