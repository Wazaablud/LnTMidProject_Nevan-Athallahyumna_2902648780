<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone_number'];

    public function user()
    {
        return $this->hasMany(Order::class);
    }
}
