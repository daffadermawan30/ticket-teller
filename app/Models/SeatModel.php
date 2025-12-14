<?php

namespace App\Models;

use CodeIgniter\Model;

class SeatModel extends Model
{
    protected $table            = 'seats';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'schedule_id', 'seat_number', 'seat_class',
        'price_modifier', 'status', 'created_at', 'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getAvailableSeats(int $scheduleId)
    {
        return $this->where('schedule_id', $scheduleId)
                    ->where('status', 'available')
                    ->findAll();
    }

    public function bookSeats(array $seatIds)
    {
        return $this->whereIn('id', $seatIds)
                    ->set(['status' => 'booked', 'updated_at' => date('Y-m-d H:i:s')])
                    ->update();
    }

    public function releaseSeats(array $seatIds)
    {
        return $this->whereIn('id', $seatIds)
                    ->set(['status' => 'available', 'updated_at' => date('Y-m-d H:i:s')])
                    ->update();
    }
}
