<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\TicketOrderModel;
use App\Models\ScheduleModel;
use App\Models\TicketOrderSeatModel;

class GateController extends BaseController
{
    protected $ticketOrderModel;
    protected $scheduleModel;
    protected $ticketSeatModel;

    public function __construct()
    {
        $this->ticketOrderModel = new TicketOrderModel();
        $this->scheduleModel = new ScheduleModel();
        $this->ticketSeatModel = new TicketOrderSeatModel();
    }

    // HALAMAN 1: Pilih Jadwal Kereta (Hari Ini)
    public function index()
    {
        $today = date('Y-m-d');
        
        // Ambil jadwal HANYA untuk hari ini agar kondektur tidak bingung
        $schedules = $this->scheduleModel
            ->select('schedules.*, trains.train_name, routes.origin, routes.destination')
            ->join('trains', 'trains.id = schedules.train_id')
            ->join('routes', 'routes.id = schedules.route_id')
            ->where('date(departure_time)', $today) 
            ->orderBy('departure_time', 'ASC')
            ->findAll();

        $data = [
            'title' => 'Gate Control - Select Train',
            'schedules' => $schedules
        ];

        return view('gate/index', $data);
    }

    // HALAMAN 2: Manifest Penumpang
    public function manifest($scheduleId)
    {
        // 1. Ambil Detail Jadwal
        $schedule = $this->scheduleModel
            ->select('schedules.*, trains.train_name, trains.train_number, routes.origin, routes.destination')
            ->join('trains', 'trains.id = schedules.train_id')
            ->join('routes', 'routes.id = schedules.route_id')
            ->find($scheduleId);

        if (!$schedule) {
            return redirect()->to('/gate')->with('error', 'Schedule not found');
        }

        // 2. Ambil Semua Tiket CONFIRMED pada jadwal ini
        $orders = $this->ticketOrderModel
            ->where('schedule_id', $scheduleId)
            ->where('booking_status', 'confirmed') // Hanya yang sudah bayar
            ->orderBy('passenger_name', 'ASC')
            ->findAll();

        // 3. Ambil Detail Kursi untuk setiap tiket
        foreach ($orders as &$order) {
            $seats = $this->ticketSeatModel
                ->select('seats.seat_number')
                ->join('seats', 'seats.id = ticket_order_seats.seat_id')
                ->where('ticket_order_seats.ticket_order_id', $order['id'])
                ->findAll();
            
            // Gabungkan nomor kursi jadi string (Contoh: "E1-1, E1-2")
            $seatNumbers = array_column($seats, 'seat_number');
            $order['seat_list'] = implode(', ', $seatNumbers);
        }

        // 4. Hitung Statistik Real-time
        $totalPax = count($orders);
        $checkedIn = 0;
        foreach ($orders as $o) {
            if ($o['check_in_status'] === 'checked_in') {
                $checkedIn++;
            }
        }

        $data = [
            'title' => 'Passenger Manifest',
            'schedule' => $schedule,
            'orders' => $orders,
            'stats' => [
                'total' => $totalPax,
                'in' => $checkedIn,
                'not_in' => $totalPax - $checkedIn
            ]
        ];

        return view('gate/manifest', $data);
    }

    // Proses Scan QR (Sama seperti sebelumnya, ditambahkan redirect)
    public function processCheckin()
    {
        $bookingCode = $this->request->getPost('booking_code');
        
        // Cari data tiket berdasarkan Kode Booking
        $order = $this->ticketOrderModel->where('booking_code', $bookingCode)->first();

        // 1. Validasi: Tiket Tidak Ditemukan
        if (!$order) {
            return redirect()->back()->with('error', '❌ Invalid Ticket! Code not found.');
        }

        // 2. VALIDASI PEMBAYARAN (INI YANG KURANG SEBELUMNYA)
        // Jika status BUKAN 'confirmed', tolak check-in!
        if ($order['booking_status'] !== 'confirmed') {
            return redirect()->back()->with('error', '⚠️ PAYMENT PENDING! Ticket has not been paid yet.');
        }

        // 3. Validasi: Sudah Check-in Duluan (Double Scan)
        if ($order['check_in_status'] === 'checked_in') {
             return redirect()->back()->with('warning', '✋ Passenger ALREADY checked in at ' . date('H:i', strtotime($order['check_in_time'])));
        }

        // 4. Proses Check-in Sukses
        $this->ticketOrderModel->update($order['id'], [
            'check_in_status' => 'checked_in',
            'check_in_time' => date('Y-m-d H:i:s')
        ]);

        return redirect()->back()->with('success', '✅ Welcome aboard, ' . esc($order['passenger_name']));
    }
}