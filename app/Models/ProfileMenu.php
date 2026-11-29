<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProfileMenu extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    public function items()
    {
        return $this->hasMany(ProfileMenuItem::class)->orderBy('order_num', 'asc')->orderBy('id', 'asc');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
