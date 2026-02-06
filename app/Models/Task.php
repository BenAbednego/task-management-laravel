<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['title', 'assigned_to', 'assigned_by', 'deadline'];

    public function picDev() {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assignerPm() {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}

