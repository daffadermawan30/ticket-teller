<?php

namespace App\Controllers;

use App\Services\TicketService;
use App\Services\UploadService;

class TicketController extends BaseController
{
    protected TicketService $ticketService;
    protected UploadService $uploadService;

    public function __construct()
    {
        $this->ticketService = new TicketService();
        $this->uploadService = new UploadService();
    }

    public function index()
    {
        $data = [
            'title' => 'Ticket Orders',
            'user' => $this->getCurrentUser(),
            'orders' => $this->ticketService->getOrders(),
        ];

        return view('tickets/index', $data);
    }

    public function order()
    {
        $data = [
            'title' => 'New Ticket Order',
            'user' => $this->getCurrentUser(),
            'schedules' => $this->ticketService->getAvailableSchedules(),
        ];

        return view('tickets/order', $data);
    }

    public function processOrder()
    {
        $seatIds = $this->request->getPost('seat_ids');
        
        if (empty($seatIds)) {
            return redirect()->back()->with('error', 'Please select at least one seat');
        }

        $orderData = [
            'user_id' => $this->session->get('user_id'),
            'schedule_id' => $this->request->getPost('schedule_id'),
            'passenger_name' => $this->request->getPost('passenger_name'),
            'passenger_id_number' => $this->request->getPost('passenger_id_number'),
            'passenger_phone' => $this->request->getPost('passenger_phone'),
            'passenger_email' => $this->request->getPost('passenger_email'),
            'payment_method' => $this->request->getPost('payment_method'),
        ];

        $result = $this->ticketService->createTicketOrder($orderData, $seatIds);

        if ($result['success']) {
            // JIKA CASH: Langsung ke Boarding Pass (Tiket)
            if ($result['is_cash']) {
                return redirect()->to('tickets/view/' . $result['ticket_id'])
                    ->with('success', 'Booking Confirmed (Cash). Here is the Boarding Pass.');
            }
            
            // JIKA NON-CASH: Ke list tiket (Pending)
            return redirect()->to('/tickets')->with('success', 'Booking Saved. Please complete payment.');
        }

        return redirect()->back()->with('error', $result['message']);
    }

    public function payment($orderId)
    {
        $order = $this->ticketService->getOrder($orderId);

        if (!$order) {
            return redirect()->to('/tickets')->with('error', 'Order not found');
        }

        $data = [
            'title' => 'Confirm Payment',
            'user' => $this->getCurrentUser(),
            'order' => $order,
        ];

        return view('tickets/payment', $data);
    }

    public function confirmPayment($orderId)
    {
        $paymentData = [
            'user_id' => $this->session->get('user_id'),
            'payment_method' => $this->request->getPost('payment_method'),
        ];

        // Upload Bukti Pembayaran (Jika ada)
        $file = $this->request->getFile('payment_proof');
        if ($file && $file->isValid()) {
            $result = $this->uploadService->uploadFile($file, 'payment_proof', $orderId, $this->session->get('user_id'));
            if ($result['success']) {
                $paymentData['payment_proof_path'] = $result['file_path'];
            }
        }

        // Proses Konfirmasi ke Service
        $result = $this->ticketService->confirmPayment($orderId, $paymentData);

        if ($result['success']) {
            // --- PERUBAHAN DI SINI ---
            // Arahkan ke View (Tiket), bukan ke Index (Tabel)
            // Gunakan $orderId karena itu nama variabel di fungsi kamu
            return redirect()->to('tickets/view/' . $orderId)
                ->with('success', 'Payment Successful! Here is your Boarding Pass.');
        }

        return redirect()->back()->with('error', $result['message']);
    }

    public function cancel($orderId)
    {
        $result = $this->ticketService->cancelOrder($orderId);

        if ($result['success']) {
            return redirect()->to('/tickets')->with('success', $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }

    public function view($id)
    {
        $order = $this->ticketService->getOrder($id);

        if (!$order) {
            return redirect()->to('/tickets')->with('error', 'Order not found');
        }

        $data = [
            'title' => 'Order Details',
            'user' => $this->getCurrentUser(),
            'order' => $order,
        ];

        return view('tickets/view', $data);
    }

    public function getSeats($scheduleId)
    {
        $seats = $this->ticketService->getAvailableSeats($scheduleId);
        
        // PERBAIKAN: Ganti jsonResponse menjadi response->setJSON
        return $this->response->setJSON(['seats' => $seats]);
    }

    public function refund($orderId)
    {
        // Panggil service refund yang baru kita buat
        $result = $this->ticketService->refundTicket($orderId);

        if ($result['success']) {
            return redirect()->back()->with('success', $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }
}
