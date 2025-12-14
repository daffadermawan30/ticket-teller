<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketOrderSeatModel extends Model
{
    protected $table            = 'ticket_order_seats';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'ticket_order_id', 'seat_id', 'passenger_name', 'created_at'
    ];

    protected $useTimestamps = false;

    public function getByTicketOrder(int $ticketOrderId)
    {
        return $this->select('ticket_order_seats.*, seats.seat_number, seats.seat_class')
                    ->join('seats', 'seats.id = ticket_order_seats.seat_id', 'left')
                    ->where('ticket_order_id', $ticketOrderId)
                    ->findAll();
    }
}
