<?php

namespace App\Http\Controllers;

use App\Services\DeviceService;
use App\Services\DiscordService;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    protected $deviceService;

    public function __construct(DeviceService $deviceService)
    {
        $this->deviceService = $deviceService;
    }

    public function index()
    {
        try {
            $devices = $this->deviceService->getAll();
            return response()->json(['success' => true, 'data' => $devices]);
        } catch (\Exception $e) {
            DiscordService::sendError('/api/devices', 'GET', $e->getMessage(), request()->ip());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function assign(Request $request)
    {
        try {
            $data = $request->validate([
                'device_id' => 'required|exists:devices,id',
                'user_id'   => 'required|exists:users,id',
                'notes'     => 'nullable|string',
            ]);

            $assignment = $this->deviceService->assign($data, $request->user()->id);
            return response()->json(['success' => true, 'data' => $assignment, 'message' => 'Dispositivo asignado'], 201);
        } catch (\Exception $e) {
            DiscordService::sendError('/api/devices/assign', 'POST', $e->getMessage(), request()->ip());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
