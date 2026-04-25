<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

  protected $table = 'candidate_profiles';

  protected $fillable = [
        'user_id',
        'education',
        'skills',
        'career_goal',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}