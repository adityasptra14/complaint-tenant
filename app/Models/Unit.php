<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = ['unit_code', 'block', 'floor', 'tenant_id', 'status'];

    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
}
