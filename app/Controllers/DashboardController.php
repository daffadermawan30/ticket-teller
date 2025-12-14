<?php

namespace App\Controllers;

use App\Models\TicketOrderModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $ticketModel = new TicketOrderModel();
        $db = \Config\Database::connect();

        $today = date('Y-m-d');

        // 1. Hitung Pendapatan Hari Ini (Tiket Lunas)
        $revenue = $ticketModel->selectSum('total_price')
            ->where('booking_status', 'confirmed')
            ->like('created_at', $today)
            ->first()['total_price'] ?? 0;

        // 2. Hitung Jumlah Penumpang Check-in Hari Ini
        $checkedIn = $ticketModel->where('check_in_status', 'checked_in')
            ->like('check_in_time', $today)
            ->countAllResults();

        $data = [
            'title' => 'Station Dashboard',
            'user' => $this->getCurrentUser(),
            'stats' => [
                'revenue'        => $revenue,
                'tickets_sold'   => $ticketModel->where('booking_status', 'confirmed')->like('created_at', $today)->countAllResults(),
                'pending_orders' => $ticketModel->where('booking_status', 'pending')->countAllResults(),
                'checked_in'     => $checkedIn,
            ],
            // Ambil 5 pesanan tiket terakhir
            'recent_orders' => $ticketModel->orderBy('created_at', 'DESC')->findAll(5),
        ];

        return view('dashboard/index', $data);
    }
}