<?php

namespace App\Models;

use CodeIgniter\Model;

class ScheduleModel extends Model
{
    protected $table            = 'schedules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'train_id', 'route_id', 'departure_time', 'arrival_time',
        'base_price', 'available_seats', 'status', 'created_at', 'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getWithDetails()
    {
        return $this->select('schedules.*, trains.train_name, trains.train_number, routes.route_name, routes.origin, routes.destination')
                    ->join('trains', 'trains.id = schedules.train_id', 'left')
                    ->join('routes', 'routes.id = schedules.route_id', 'left')
                    ->findAll();
    }

    public function getAvailableSchedules()
    {
        return $this->select('schedules.*, trains.train_name, trains.train_number, routes.route_name, routes.origin, routes.destination')
                    ->join('trains', 'trains.id = schedules.train_id', 'left')
                    ->join('routes', 'routes.id = schedules.route_id', 'left')
                    ->where('schedules.status', 'active')
                    ->where('schedules.available_seats >', 0)
                    ->where('schedules.departure_time >', date('Y-m-d H:i:s'))
                    ->findAll();
    }
}
