<?php

namespace App\Http\Controllers;

use App\Services\TicketService;
use App\Services\DiscordService;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    protected $ticketService;

    public function __construct(TicketService $ticketService)
    {
        $this->ticketService = $ticketService;
    }

    public function index()
    {
        try {
            $tickets = $this->ticketService->getAll();
            return response()->json(['success' => true, 'data' => $tickets]);
        } catch (\Exception $e) {
            DiscordService::sendError('/api/tickets', 'GET', $e->getMessage(), request()->ip());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $ticket = $this->ticketService->getById($id);
            return response()->json(['success' => true, 'data' => $ticket]);
        } catch (\Exception $e) {
            DiscordService::sendError('/api/tickets/'.$id, 'GET', $e->getMessage(), request()->ip());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        }
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'title'       => 'required|string',
                'description' => 'required|string',
                'priority'    => 'in:low,medium,high,critical',
            ]);

            $ticket = $this->ticketService->create($data, $request->user()->id);
            return response()->json(['success' => true, 'data' => $ticket, 'message' => 'Ticket creado'], 201);
        } catch (\Exception $e) {
            DiscordService::sendError('/api/tickets', 'POST', $e->getMessage(), request()->ip());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'title'       => 'sometimes|string',
                'description' => 'sometimes|string',
                'status'      => 'sometimes|in:open,in_progress,resolved,closed',
                'priority'    => 'sometimes|in:low,medium,high,critical',
            ]);

            $ticket = $this->ticketService->update($id, $data, $request->user()->id);
            return response()->json(['success' => true, 'data' => $ticket, 'message' => 'Ticket actualizado']);
        } catch (\Exception $e) {
            DiscordService::sendError('/api/tickets/'.$id, 'PUT', $e->getMessage(), request()->ip());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function destroy(Request $request, $id)
    {
        try {
            $this->ticketService->delete($id, $request->user()->id);
            return response()->json(['success' => true, 'message' => 'Ticket eliminado']);
        } catch (\Exception $e) {
            DiscordService::sendError('/api/tickets/'.$id, 'DELETE', $e->getMessage(), request()->ip());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}
