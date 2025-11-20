<?php

namespace App\Repositories\Contracts;

interface TicketRepositoryInterface extends BaseRepositoryInterface
{
    public function findByTicketNumber(string $ticketNumber);
    public function getByStatus(string $status);
    public function getByCustomer($customerId);
    public function updateStatus($id, string $status, string $notes = null);
    public function addTimeline($ticketId, array $data);
    public function getTimeline($ticketId);
}