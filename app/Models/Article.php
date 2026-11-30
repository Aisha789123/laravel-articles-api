<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    // Fields that may be filled with Article::create() and $article->update()
    protected $fillable = ['title', 'body'];
}
