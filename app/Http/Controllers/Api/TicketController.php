<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\TicketService;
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
            $tickets = $this->ticketService->getAllTickets();
            return response()->json($tickets);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $ticket = $this->ticketService->createTicket($request->all());
            return response()->json($ticket, 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        try {
            $ticket = $this->ticketService->getTicketById($id);
            
            if (!$ticket) {
                return response()->json(['error' => 'Ticket not found'], 404);
            }

            return response()->json($ticket);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $ticket = $this->ticketService->updateTicket($id, $request->all());
            
            if (!$ticket) {
                return response()->json(['error' => 'Ticket not found'], 404);
            }

            return response()->json($ticket);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:open,in_progress,resolved,closed',
                'notes' => 'nullable|string'
            ]);

            $ticket = $this->ticketService->updateTicketStatus(
                $id, 
                $request->status, 
                $request->notes
            );

            return response()->json($ticket);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $deleted = $this->ticketService->deleteTicket($id);
            
            if (!$deleted) {
                return response()->json(['error' => 'Ticket not found'], 404);
            }

            return response()->json(['message' => 'Ticket deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function timeline($id)
    {
        try {
            $timeline = $this->ticketService->getTicketTimeline($id);
            return response()->json($timeline);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
