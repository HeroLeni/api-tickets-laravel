<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Device extends Model
{
    protected $fillable = [
        'name', 'type', 'serial_number', 'status', 'description'
    ];

    public function assignments()
    {
        return $this->hasMany(DeviceAssignment::class);
    }
}
