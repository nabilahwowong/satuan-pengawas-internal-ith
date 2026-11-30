<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Throwable;

class ActivityLog extends Model
{
    protected $guarded = ['id'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Helper statis agar mudah dipanggil dari controller manapun
     */
    public static function record(string $action, string $module, string $description): void
    {
        try {
            $ipAddress = null;
            if (app()->bound('request') && request()) {
                $ipAddress = request()->ip();
            }

            self::create([
                'user_id' => Auth::id(),
                'action' => strtoupper(trim($action)),
                'module' => trim($module),
                'description' => trim($description),
                'ip_address' => $ipAddress,
            ]);
        } catch (Throwable $e) {
            report($e);
        }
    }
}
