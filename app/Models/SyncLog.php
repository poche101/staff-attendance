<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SyncLog extends Model
{
    protected $fillable = ['month', 'ok', 'records', 'message', 'user_id'];

    protected $casts = ['ok' => 'boolean'];
}
