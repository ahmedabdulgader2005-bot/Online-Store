<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['category_id', 'name', 'description', 'price', 'wholesale_price', 'image'];
    protected $casts = ['price' => 'float', 'wholesale_price' => 'float'];

    public function category() { return $this->belongsTo(Category::class); }

    // هنا الفرق الوحيد بين الزبون والمسوّق: السعر اللي يدفعه
    public function priceFor($user): float
    {
        return ($user && $user->isMarketer()) ? $this->wholesale_price : $this->price;
    }
}
