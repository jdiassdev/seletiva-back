<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaseModel extends Model
{
    use HasFactory;

    protected $table = 'cases';
    public    $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = ['id', 'title', 'description', 'status', 'category_id', 'active'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
