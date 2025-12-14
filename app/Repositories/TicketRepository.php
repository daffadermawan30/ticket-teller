<?php

namespace App\Repositories;

use App\Models\TicketOrderModel;
use App\Models\TicketOrderSeatModel;
use App\Models\SeatModel;
use App\Models\ScheduleModel;

class TicketRepository extends BaseRepository
{
    protected TicketOrderSeatModel $seatOrderModel;
    protected SeatModel $seatModel;
    protected ScheduleModel $scheduleModel;

    public function __construct()
    {
        parent::__construct(new TicketOrderModel());
        $this->seatOrderModel = new TicketOrderSeatModel();
        $this->seatModel = new SeatModel();
        $this->scheduleModel = new ScheduleModel();
    }

    public function createBooking(array $orderData, array $seatIds): int|bool
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $orderData['booking_code'] = $this->model->generateBookingCode();
        $orderData['total_seats'] = count($seatIds);
        $orderId = $this->model->insert($orderData);

        if ($orderId && !empty($seatIds)) {
            foreach ($seatIds as $seatId) {
                $this->seatOrderModel->insert([
                    'ticket_order_id' => $orderId,
                    'seat_id' => $seatId,
                    'passenger_name' => $orderData['passenger_name'],
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }

            $this->seatModel->bookSeats($seatIds);

            $schedule = $this->scheduleModel->find($orderData['schedule_id']);
            if ($schedule) {
                $newAvailable = $schedule['available_seats'] - count($seatIds);
                $this->scheduleModel->update($orderData['schedule_id'], [
                    'available_seats' => max(0, $newAvailable)
                ]);
            }
        }

        $db->transComplete();
        return $db->transStatus() ? $orderId : false;
    }

    public function confirmBooking(int $orderId): bool
    {
        return $this->update($orderId, ['booking_status' => 'confirmed']);
    }

    public function cancelBooking(int $orderId): bool
    {
        $db = \Config\Database::connect();
        $db->transStart();

        $order = $this->find($orderId);
        if ($order) {
            $seats = $this->seatOrderModel->where('ticket_order_id', $orderId)->findAll();
            $seatIds = array_column($seats, 'seat_id');

            if (!empty($seatIds)) {
                $this->seatModel->releaseSeats($seatIds);

                $schedule = $this->scheduleModel->find($order['schedule_id']);
                if ($schedule) {
                    $newAvailable = $schedule['available_seats'] + count($seatIds);
                    $this->scheduleModel->update($order['schedule_id'], [
                        'available_seats' => $newAvailable
                    ]);
                }
            }

            $this->update($orderId, ['booking_status' => 'cancelled']);
        }

        $db->transComplete();
        return $db->transStatus();
    }

    public function getWithDetails(): array
    {
        return $this->model->getWithDetails();
    }

    public function getOrderSeats(int $orderId): array
    {
        return $this->seatOrderModel->getByTicketOrder($orderId);
    }
}
