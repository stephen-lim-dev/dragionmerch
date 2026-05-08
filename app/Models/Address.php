<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['uid', 'address', 'zip_code'])]
class Address extends Model
{
    use HasFactory;
    public function user()
    {
        $this->belongsTo(User::class, 'uid', 'id');
    }
}
