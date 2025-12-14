<?php

namespace App\Services;

use App\Models\TicketOrderModel;
use App\Models\TicketOrderSeatModel;
use App\Models\TransactionModel;
use App\Models\SeatModel;
use App\Models\ScheduleModel;

class TicketService
{
    protected $ticketOrderModel;
    protected $ticketOrderSeatModel;
    protected $transactionModel;
    protected $seatModel;
    protected $scheduleModel;
    protected $db;

    public function __construct()
    {
        $this->ticketOrderModel = new TicketOrderModel();
        $this->ticketOrderSeatModel = new TicketOrderSeatModel();
        $this->transactionModel = new TransactionModel();
        $this->seatModel = new SeatModel();
        $this->scheduleModel = new ScheduleModel();
        $this->db = \Config\Database::connect();
    }

    public function getAvailableSchedules()
    {
        $now = date('Y-m-d H:i:s');

        return $this->scheduleModel
            // PERBAIKAN: Tambahkan 'trains.train_number' di baris select ini
            ->select('schedules.*, trains.train_name, trains.train_number, routes.origin, routes.destination') 
            ->join('trains', 'trains.id = schedules.train_id')
            ->join('routes', 'routes.id = schedules.route_id')
            ->where('schedules.departure_time >', $now)
            ->orderBy('schedules.departure_time', 'ASC')
            ->findAll();
    }

    public function getAvailableSeats($scheduleId)
    {
        return $this->seatModel->getAvailableSeats($scheduleId);
    }

    public function getOrders()
    {
        // PERBAIKAN: Join ke tabel transactions untuk ambil payment_method
        return $this->ticketOrderModel
            ->select('ticket_orders.*, schedules.departure_time, trains.train_name, routes.origin, routes.destination, transactions.payment_method') 
            ->join('schedules', 'schedules.id = ticket_orders.schedule_id', 'left')
            ->join('trains', 'trains.id = schedules.train_id', 'left')
            ->join('routes', 'routes.id = schedules.route_id', 'left')
            ->join('transactions', 'transactions.id = ticket_orders.transaction_id', 'left') // <--- INI TAMBAHANNYA
            ->orderBy('ticket_orders.created_at', 'DESC')
            ->findAll();
    }

    public function getOrder($id)
    {
        // PERBAIKAN: Tambahkan 'transactions.payment_proof_path' di baris select ini
        $order = $this->ticketOrderModel->select('ticket_orders.*, schedules.departure_time, schedules.arrival_time, trains.train_name, trains.train_number, routes.origin, routes.destination, transactions.payment_method as saved_payment_method, transactions.payment_proof_path') // <--- TAMBAHKAN INI
            ->join('schedules', 'schedules.id = ticket_orders.schedule_id')
            ->join('trains', 'trains.id = schedules.train_id')
            ->join('routes', 'routes.id = schedules.route_id')
            ->join('transactions', 'transactions.id = ticket_orders.transaction_id')
            ->find($id);

        if ($order) {
            $order['seats'] = $this->ticketOrderSeatModel->getByTicketOrder($id);
        }

        return $order;
    }

    public function createTicketOrder($data, $seatIds)
    {
        $this->db->transStart();

        try {
            // 1. Validasi Kursi Lagi
            $availableSeats = $this->seatModel->whereIn('id', $seatIds)
                ->where('status', 'available')
                ->countAllResults();

            if ($availableSeats != count($seatIds)) {
                throw new \Exception('One or more selected seats are no longer available.');
            }

            // 2. Hitung Harga Total
            $schedule = $this->scheduleModel->find($data['schedule_id']);
            $seats = $this->seatModel->whereIn('id', $seatIds)->findAll();
            
            $totalPrice = 0;
            foreach ($seats as $seat) {
                $totalPrice += $schedule['base_price'] * $seat['price_modifier'];
            }

            // PERUBAHAN 2: Cek Metode Pembayaran (Cash = Langsung Lunas)
            $isCash = ($data['payment_method'] === 'cash');
            $statusTransaksi = $isCash ? 'completed' : 'pending';
            $statusBooking   = $isCash ? 'confirmed' : 'pending';

            // 3. Buat Transaksi (Status Dinamis)
            $transactionId = $this->transactionModel->insert([
                'transaction_code' => $this->transactionModel->generateTransactionCode('TKT'),
                'transaction_type' => 'ticket_order',
                'user_id' => $data['user_id'],
                'customer_name' => $data['passenger_name'],
                'customer_email' => $data['passenger_email'],
                'customer_phone' => $data['passenger_phone'],
                'total_amount' => $totalPrice,
                'payment_method' => $data['payment_method'],
                'status' => $statusTransaksi, // <-- Pakai variabel statusTransaksi
                'transaction_date' => date('Y-m-d H:i:s')
            ]);

            // 4. Buat Order Tiket (Status Dinamis)
            $ticketOrderId = $this->ticketOrderModel->insert([
                'transaction_id' => $transactionId,
                'schedule_id' => $data['schedule_id'],
                'booking_code' => $this->ticketOrderModel->generateBookingCode(),
                'passenger_name' => $data['passenger_name'],
                'passenger_id_number' => $data['passenger_id_number'],
                'passenger_phone' => $data['passenger_phone'],
                'passenger_email' => $data['passenger_email'],
                'total_seats' => count($seatIds),
                'total_price' => $totalPrice,
                'booking_status' => $statusBooking, // <-- Pakai variabel statusBooking
                'payment_deadline' => date('Y-m-d H:i:s', strtotime('+3 days'))
            ]);

            // 5. Simpan Detail Kursi
            foreach ($seats as $seat) {
                $this->ticketOrderSeatModel->insert([
                    'ticket_order_id' => $ticketOrderId,
                    'seat_id' => $seat['id'],
                    'passenger_name' => $data['passenger_name']
                ]);
            }
            
            $this->seatModel->bookSeats($seatIds);

            // 6. Update Sisa Kursi
            $this->scheduleModel->where('id', $data['schedule_id'])
                ->set('available_seats', 'available_seats - ' . count($seatIds), false)
                ->update();

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return ['success' => false, 'message' => 'Database transaction failed'];
            }

            // PERUBAHAN 3: Kembalikan ID Tiket dan info Cash
            return [
                'success' => true, 
                'message' => 'Booking processed successfully.',
                'ticket_id' => $ticketOrderId, // <-- Agar Controller bisa redirect
                'is_cash' => $isCash           // <-- Agar Controller tahu harus redirect kemana
            ];

        } catch (\Exception $e) {
            $this->db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function confirmPayment($orderId, $data)
    {
        $this->db->transStart();

        try {
            $order = $this->ticketOrderModel->find($orderId);
            
            // Update Ticket Status
            $this->ticketOrderModel->update($orderId, ['booking_status' => 'confirmed']);

            // Update Transaction Status
            $this->transactionModel->update($order['transaction_id'], [
                'status' => 'completed',
                'payment_method' => $data['payment_method'],
                'payment_proof_path' => $data['payment_proof_path'] ?? null
            ]);

            $this->db->transComplete();
            return ['success' => true, 'message' => 'Payment confirmed successfully'];

        } catch (\Exception $e) {
            $this->db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function cancelOrder($orderId)
    {
        $this->db->transStart();

        try {
            $order = $this->ticketOrderModel->find($orderId);
            
            // Kembalikan Kursi
            $orderSeats = $this->ticketOrderSeatModel->where('ticket_order_id', $orderId)->findAll();
            $seatIds = array_column($orderSeats, 'seat_id');
            
            $this->seatModel->releaseSeats($seatIds);

            // Update Schedule Count
            $this->scheduleModel->where('id', $order['schedule_id'])
                ->set('available_seats', 'available_seats + ' . count($seatIds), false)
                ->update();

            // Update Status
            $this->ticketOrderModel->update($orderId, ['booking_status' => 'cancelled']);
            $this->transactionModel->update($order['transaction_id'], ['status' => 'cancelled']);

            $this->db->transComplete();
            return ['success' => true, 'message' => 'Order cancelled successfully'];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    // --- FITUR REFUND (PENGEMBALIAN DANA) ---
    public function refundTicket($orderId)
    {
        $this->db->transStart();

        try {
            $order = $this->ticketOrderModel->find($orderId);

            // 1. Validasi: Hanya tiket Confirmed yang bisa di-refund
            if ($order['booking_status'] !== 'confirmed') {
                throw new \Exception('Only confirmed tickets can be refunded.');
            }

            // 2. Validasi: Tiket yang sudah Check-in TIDAK BISA di-refund
            if ($order['check_in_status'] === 'checked_in') {
                throw new \Exception('Passenger already checked-in. Cannot refund.');
            }

            // 3. Kembalikan Kursi agar bisa dijual lagi
            $orderSeats = $this->ticketOrderSeatModel->where('ticket_order_id', $orderId)->findAll();
            $seatIds = array_column($orderSeats, 'seat_id');
            $this->seatModel->releaseSeats($seatIds);

            // 4. Update Stok Kursi di Jadwal
            $this->scheduleModel->where('id', $order['schedule_id'])
                ->set('available_seats', 'available_seats + ' . count($seatIds), false)
                ->update();

            // 5. Update Status Tiket Menjadi 'Refunded'
            $this->ticketOrderModel->update($orderId, ['booking_status' => 'refunded']);

            // 6. Catat Transaksi REFUND (Uang Keluar)
            // Nilai minus (-) agar laporan keuangan seimbang
            $this->transactionModel->insert([
                'transaction_code' => $this->transactionModel->generateTransactionCode('RFD'),
                'transaction_type' => 'refund', // Tipe baru
                'user_id' => $order['user_id'] ?? null, // Opsional jika user dihapus
                'customer_name' => $order['passenger_name'],
                'total_amount' => -1 * abs($order['total_price']), // Nominal Negatif
                'payment_method' => 'cash', // Biasanya refund via transfer/cash
                'status' => 'completed',
                'transaction_date' => date('Y-m-d H:i:s')
            ]);

            $this->db->transComplete();
            return ['success' => true, 'message' => 'Ticket refunded successfully. Seats released.'];

        } catch (\Exception $e) {
            $this->db->transRollback();
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}