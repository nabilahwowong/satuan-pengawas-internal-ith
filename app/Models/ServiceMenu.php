<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceMenu extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'sync_work_programs' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(ServiceMenuItem::class)->orderBy('order_num', 'asc')->orderBy('id', 'asc');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
