<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Category;

class Post extends Model
{
    protected $fillable = ['title', 'content', 'slug', 'user_id', 'category_id', 'image', 'meta_description', 'published_at'];

    protected $casts = [
        'published_at' => 'datetime', // Cast ke Carbon
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
