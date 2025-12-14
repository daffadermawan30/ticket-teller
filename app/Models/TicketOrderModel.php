<?php

namespace App\Models;

use CodeIgniter\Model;

class TicketOrderModel extends Model
{
    protected $table            = 'ticket_orders';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    
    // PERBAIKAN: SAYA SUDAH MENAMBAHKAN KOLOM BARU DI SINI
    protected $allowedFields    = [
        'transaction_id', 'schedule_id', 'booking_code',
        'passenger_name', 'passenger_id_number', 'passenger_phone',
        'passenger_email', 'total_seats', 'total_price',
        'booking_status', 
        'check_in_status', 'check_in_time', 'payment_deadline', 'boarding_pass_code', // <--- INI WAJIB ADA
        'created_at', 'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function generateBookingCode(): string
    {
        $date = date('Ymd');
        $random = strtoupper(substr(uniqid(), -6));
        return "TKT-{$date}-{$random}";
    }

    public function getWithDetails()
    {
        return $this->select('ticket_orders.*, schedules.departure_time, schedules.arrival_time, trains.train_name, routes.origin, routes.destination')
                    ->join('schedules', 'schedules.id = ticket_orders.schedule_id', 'left')
                    ->join('trains', 'trains.id = schedules.train_id', 'left')
                    ->join('routes', 'routes.id = schedules.route_id', 'left')
                    ->orderBy('ticket_orders.created_at', 'DESC')
                    ->findAll();
    }
}