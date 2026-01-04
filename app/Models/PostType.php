<?php

namespace App\Models;

use App\Models\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PostType extends Model
{
    use HasFactory;
    protected $fillable = ['name',
        'fee_percentage',
        'profit_share_percentage',
        'description',];

    public function posts(){
        return $this->hasMany(Post::class,'post_type_id');
    }
}
