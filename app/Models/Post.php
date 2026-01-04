<?php

namespace App\Models;

use App\Models\Member;
use App\Models\Funding;
use App\Models\PostType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;
     protected $fillable = [
        'user_id',         
        'post_type_id',    
        'title',
        'description',
        'amount_requested',
        'amount_funded',
        'status',
    ];

    public function postType()
    {
        return $this->belongsTo(PostType::class, 'post_type_id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'user_id');
    }
    public function fundings()
    {
        return $this->hasMany(Funding::class, 'post_id');
    }
}
