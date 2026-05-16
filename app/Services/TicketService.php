<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\ActivityLog;

class TicketService
{
    public function getAll()
    {
        return Ticket::with(['user', 'assignedTo'])->get();
    }

    public function getById($id)
    {
        return Ticket::with(['user', 'assignedTo'])->findOrFail($id);
    }

    public function create(array $data, $userId)
    {
        $data['user_id'] = $userId;
        $ticket = Ticket::create($data);

        ActivityLog::create([
            'user_id'    => $userId,
            'action'     => 'created_ticket',
            'model_type' => 'Ticket',
            'model_id'   => $ticket->id,
            'data'       => $data,
        ]);

        return $ticket;
    }

    public function update($id, array $data, $userId)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->update($data);

        ActivityLog::create([
            'user_id'    => $userId,
            'action'     => 'updated_ticket',
            'model_type' => 'Ticket',
            'model_id'   => $ticket->id,
            'data'       => $data,
        ]);

        return $ticket;
    }

    public function delete($id, $userId)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->delete();

        ActivityLog::create([
            'user_id'    => $userId,
            'action'     => 'deleted_ticket',
            'model_type' => 'Ticket',
            'model_id'   => $id,
            'data'       => null,
        ]);

        return true;
    }
}
