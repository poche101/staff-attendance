<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A staff member copied from iPerform (iperform_user_id links them back). */
class Member extends Model
{
    protected $fillable = ['iperform_user_id', 'name', 'username', 'department', 'designation', 'active'];

    protected $casts = ['active' => 'boolean'];

    public function scopeActive($q)
    {
        return $q->where('active', true);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
