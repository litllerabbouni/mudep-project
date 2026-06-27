<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MemberCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'annual_fee',
    ];

    public function members(): HasMany
    {
        return $this->hasMany(Member::class, 'category_id');
    }
}
