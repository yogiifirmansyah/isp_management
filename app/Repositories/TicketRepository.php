<?php

namespace App\Repositories;

use App\Models\Ticket;
use App\Models\TicketTimeline;
use App\Repositories\Contracts\TicketRepositoryInterface;
use Illuminate\Support\Facades\DB;

class TicketRepository extends BaseRepository implements TicketRepositoryInterface
{
    protected $timelineModel;

    public function __construct(Ticket $model, TicketTimeline $timelineModel)
    {
        parent::__construct($model);
        $this->timelineModel = $timelineModel;
    }

    public function findByTicketNumber(string $ticketNumber)
    {
        return $this->model
            ->with(['customer', 'createdBy', 'assignedTo', 'timelines.user'])
            ->where('ticket_number', $ticketNumber)
            ->first();
    }

    public function getByStatus(string $status)
    {
        return $this->model
            ->with(['customer', 'createdBy', 'assignedTo'])
            ->where('status', $status)
            ->paginate(15);
    }

    public function getByCustomer($customerId)
    {
        return $this->model
            ->with(['createdBy', 'assignedTo'])
            ->where('customer_id', $customerId)
            ->orderBy('created_at', 'desc')
            ->paginate(15);
    }

    public function updateStatus($id, string $status, string $notes = null)
    {
        return DB::transaction(function () use ($id, $status, $notes) {
            $ticket = $this->find($id);
            
            if (!$ticket) {
                throw new \Exception('Ticket not found');
            }

            // Validate status transition
            if ($status === 'closed' && $ticket->status !== 'resolved') {
                throw new \Exception('Ticket must be resolved before closing');
            }

            $oldStatus = $ticket->status;
            
            // Update ticket
            $updateData = ['status' => $status];
            if ($status === 'resolved') {
                $updateData['resolved_at'] = now();
            } elseif ($status === 'closed') {
                $updateData['closed_at'] = now();
            }
            
            $ticket->update($updateData);

            // Create timeline entry
            $this->addTimeline($id, [
                'user_id' => auth()->id(),
                'status_from' => $oldStatus,
                'status_to' => $status,
                'notes' => $notes
            ]);

            return $ticket->fresh();
        });
    }

    public function addTimeline($ticketId, array $data)
    {
        $data['ticket_id'] = $ticketId;
        return $this->timelineModel->create($data);
    }

    public function getTimeline($ticketId)
    {
        return $this->timelineModel
            ->with('user')
            ->where('ticket_id', $ticketId)
            ->orderBy('created_at', 'asc')
            ->get();
    }
}