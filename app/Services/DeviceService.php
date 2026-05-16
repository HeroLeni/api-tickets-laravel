<?php

namespace App\Services;

use App\Models\Device;
use App\Models\DeviceAssignment;
use App\Models\ActivityLog;

class DeviceService
{
    public function getAll()
    {
        return Device::with('assignments')->get();
    }

    public function assign(array $data, $userId)
    {
        $device = Device::findOrFail($data['device_id']);
        $device->update(['status' => 'assigned']);

        $assignment = DeviceAssignment::create([
            'device_id'   => $data['device_id'],
            'user_id'     => $data['user_id'],
            'assigned_at' => now(),
            'notes'       => $data['notes'] ?? null,
        ]);

        ActivityLog::create([
            'user_id'    => $userId,
            'action'     => 'assigned_device',
            'model_type' => 'Device',
            'model_id'   => $device->id,
            'data'       => $data,
        ]);

        return $assignment;
    }
}
