<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\TicketOrderModel;
use App\Models\SeatModel;

class AutoCancel extends BaseCommand
{
    protected $group       = 'Ticket System';
    protected $name        = 'ticket:cleanup';
    protected $description = 'Batalkan tiket pending yang sudah lewat 3 hari.';

    public function run(array $params)
    {
        $ticketModel = new TicketOrderModel();
        $seatModel = new SeatModel();
        $db = \Config\Database::connect();

        CLI::write('Mencari tiket kadaluarsa...', 'yellow');

        // 1. Cari tiket pending yang payment_deadline-nya sudah lewat dari SEKARANG
        $expiredOrders = $ticketModel->where('booking_status', 'pending')
                                     ->where('payment_deadline <', date('Y-m-d H:i:s'))
                                     ->findAll();

        $count = 0;
        foreach ($expiredOrders as $order) {
            // Update status jadi Cancelled
            $ticketModel->update($order['id'], ['booking_status' => 'cancelled']);

            // Kembalikan kursi jadi Available
            // Cari kursi yang dipakai tiket ini
            $bookedSeats = $db->table('ticket_order_seats')->where('ticket_order_id', $order['id'])->get()->getResultArray();
            
            foreach($bookedSeats as $bs) {
                $seatModel->update($bs['seat_id'], ['status' => 'available']);
            }

            CLI::write("Tiket {$order['booking_code']} dibatalkan (Expired).", 'red');
            $count++;
        }

        CLI::write("Selesai! Total {$count} tiket dibatalkan.", 'green');
    }
}