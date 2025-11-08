<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Analytics extends Model
{
    use HasFactory;

    public $timestamps = false; // we use viewed_at
    
    protected $fillable = [
        'article_id','ip_address','country','device','viewed_at'
    ];

    protected $dates = ['viewed_at'];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
