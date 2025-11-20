<?php

namespace App\Services;

use App\Repositories\Contracts\TicketRepositoryInterface;
use Illuminate\Support\Facades\Validator;

class TicketService
{
    protected $ticketRepository;

    public function __construct(TicketRepositoryInterface $ticketRepository)
    {
        $this->ticketRepository = $ticketRepository;
    }

    public function getAllTickets()
    {
        return $this->ticketRepository->paginate(15, ['*'], ['customer', 'createdBy', 'assignedTo']);
    }

    public function getTicketById($id)
    {
        return $this->ticketRepository->find($id, ['*'], ['customer', 'createdBy', 'assignedTo', 'timelines.user']);
    }

    public function getTicketByNumber(string $ticketNumber)
    {
        return $this->ticketRepository->findByTicketNumber($ticketNumber);
    }

    public function createTicket(array $data)
    {
        $validator = $this->validateTicketData($data);
        
        if ($validator->fails()) {
            throw new \InvalidArgumentException($validator->errors()->first());
        }

        $data['created_by'] = auth()->id();
        $data['status'] = 'open';
        
        $ticket = $this->ticketRepository->create($data);
        
        // Create initial timeline
        $this->ticketRepository->addTimeline($ticket->id, [
            'user_id' => auth()->id(),
            'status_from' => null,
            'status_to' => 'open',
            'notes' => 'Ticket created'
        ]);

        return $ticket;
    }

    public function updateTicket($id, array $data)
    {
        $validator = $this->validateTicketData($data, true);
        
        if ($validator->fails()) {
            throw new \InvalidArgumentException($validator->errors()->first());
        }

        return $this->ticketRepository->update($id, $data);
    }

    public function updateTicketStatus($id, string $status, string $notes = null)
    {
        if (!in_array($status, ['open', 'in_progress', 'resolved', 'closed'])) {
            throw new \InvalidArgumentException('Invalid status');
        }

        return $this->ticketRepository->updateStatus($id, $status, $notes);
    }

    public function deleteTicket($id)
    {
        return $this->ticketRepository->delete($id);
    }

    public function getTicketTimeline($id)
    {
        return $this->ticketRepository->getTimeline($id);
    }

    private function validateTicketData(array $data, bool $isUpdate = false)
    {
        $rules = [
            'customer_id' => ($isUpdate ? 'sometimes|' : 'required|') . 'exists:customers,id',
            'title' => ($isUpdate ? 'sometimes|' : 'required|') . 'string|max:255',
            'description' => ($isUpdate ? 'sometimes|' : 'required|') . 'string',
            'priority' => 'sometimes|in:low,medium,high,critical',
            'assigned_to' => 'nullable|exists:users,id',
            'resolution_notes' => 'nullable|string'
        ];

        return Validator::make($data, $rules);
    }
}