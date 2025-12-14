<?php

namespace App\Services;

use App\Models\TransactionModel;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ReportService
{
    protected $transactionModel;

    public function __construct()
    {
        $this->transactionModel = new TransactionModel();
    }

    public function generateTransactionReport($filters, $format = 'pdf')
    {
        // 1. QUERY YANG LEBIH LENGKAP (REAL WORLD TRAIN DATA)
        $builder = $this->transactionModel->builder();
        $builder->select('
            transactions.*, 
            users.username as cashier_name,
            ticket_orders.booking_code,
            ticket_orders.passenger_name,
            ticket_orders.total_seats,
            trains.train_name,
            trains.train_number,
            routes.origin,
            routes.destination,
            schedules.departure_time
        ');

        // Join ke tabel-tabel terkait agar detail kereta muncul
        $builder->join('users', 'users.id = transactions.user_id', 'left');
        $builder->join('ticket_orders', 'ticket_orders.transaction_id = transactions.id', 'left');
        $builder->join('schedules', 'schedules.id = ticket_orders.schedule_id', 'left');
        $builder->join('trains', 'trains.id = schedules.train_id', 'left');
        $builder->join('routes', 'routes.id = schedules.route_id', 'left');

        // Filter Waktu
        if (!empty($filters['start_date'])) {
            $builder->where('date(transactions.transaction_date) >=', $filters['start_date']);
        }
        if (!empty($filters['end_date'])) {
            $builder->where('date(transactions.transaction_date) <=', $filters['end_date']);
        }
        
        // Filter Status
        if (!empty($filters['status'])) {
            $builder->where('transactions.status', $filters['status']);
        }

        // Filter Tipe (Default Ticket & Refund)
        if (!empty($filters['transaction_type'])) {
            $builder->where('transactions.transaction_type', $filters['transaction_type']);
        } else {
            $builder->groupStart()
                    ->where('transactions.transaction_type', 'ticket_order')
                    ->orWhere('transactions.transaction_type', 'refund')
                    ->groupEnd();
        }

        // Urutkan dari yang terbaru
        $builder->orderBy('transactions.transaction_date', 'DESC');

        $transactions = $builder->get()->getResultArray();

        if (empty($transactions)) {
            return ['success' => false, 'message' => 'No data found for the selected filters'];
        }

        // --- Generate Format ---
        if ($format === 'pdf') {
            return $this->generatePDF($transactions, $filters);
        } elseif ($format === 'excel') {
            return $this->generateExcel($transactions, $filters);
        }

        return ['success' => false, 'message' => 'Format not supported'];
    }

    // --- GENERATE PDF ---
    protected function generatePDF($transactions, $filters)
    {
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        
        // Load View PDF Template
        $html = view('reports/pdf_template', [
            'transactions' => $transactions,
            'filters' => $filters,
            'generated_at' => date('d M Y, H:i')
        ]);

        $dompdf->loadHtml($html);
        // Ubah jadi Landscape agar muat banyak kolom
        $dompdf->setPaper('A4', 'landscape'); 
        $dompdf->render();

        $fileName = 'Train_Report_' . date('YmdHis') . '.pdf';
        $filePath = WRITEPATH . 'reports/' . $fileName;

        if (!is_dir(WRITEPATH . 'reports')) mkdir(WRITEPATH . 'reports', 0777, true);
        file_put_contents($filePath, $dompdf->output());

        return ['success' => true, 'file_path' => $filePath];
    }

    // --- GENERATE EXCEL (LENGKAP) ---
    protected function generateExcel($transactions, $filters)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header Judul
        $sheet->setCellValue('A1', 'TRAIN TICKETING SALES REPORT');
        $sheet->mergeCells('A1:J1'); // Merge sampai kolom J
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A2', 'Period: ' . ($filters['start_date'] ?? '-') . ' to ' . ($filters['end_date'] ?? '-'));
        $sheet->mergeCells('A2:J2');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header Kolom (Lebih Detail)
        $headers = [
            'No', 'Date', 'Booking Code', 'Passenger Name', 
            'Train', 'Route', 'Departure', 'Seats', 
            'Status', 'Total Price'
        ];
        
        $col = 'A';
        foreach ($headers as $header) {
            $sheet->setCellValue($col . '4', $header);
            $sheet->getStyle($col . '4')->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_WHITE));
            $sheet->getStyle($col . '4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF2d5a87'); // Warna Biru KAI
            $sheet->getStyle($col . '4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $col++;
        }

        // Isi Data
        $row = 5;
        $no = 1;
        $totalRevenue = 0;

        foreach ($transactions as $t) {
            $sheet->setCellValue('A' . $row, $no++);
            $sheet->setCellValue('B' . $row, date('d/m/Y H:i', strtotime($t['transaction_date'])));
            $sheet->setCellValue('C' . $row, $t['booking_code'] ?? '-');
            $sheet->setCellValue('D' . $row, $t['passenger_name'] ?? $t['customer_name']);
            
            // Kolom Kereta
            $trainInfo = ($t['train_name'] ?? '-') . ' (' . ($t['train_number'] ?? '') . ')';
            $sheet->setCellValue('E' . $row, $trainInfo);

            // Kolom Rute
            $routeInfo = ($t['origin'] ?? '?') . ' - ' . ($t['destination'] ?? '?');
            $sheet->setCellValue('F' . $row, $routeInfo);

            // Kolom Berangkat
            $depTime = isset($t['departure_time']) ? date('d/m H:i', strtotime($t['departure_time'])) : '-';
            $sheet->setCellValue('G' . $row, $depTime);

            $sheet->setCellValue('H' . $row, $t['total_seats'] ?? 0);
            $sheet->setCellValue('I' . $row, ucfirst($t['status']));
            $sheet->setCellValue('J' . $row, $t['total_amount']);
            
            // Format Currency
            $sheet->getStyle('J' . $row)->getNumberFormat()->setFormatCode('#,##0');
            
            // Warna Status (Merah jika Cancel)
            if($t['status'] === 'cancelled' || $t['transaction_type'] === 'refund') {
                $sheet->getStyle('I' . $row)->getFont()->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color(\PhpOffice\PhpSpreadsheet\Style\Color::COLOR_RED));
            }

            if ($t['status'] === 'completed') {
                $totalRevenue += $t['total_amount'];
            }
            $row++;
        }

        // Footer Total
        $sheet->setCellValue('I' . $row, 'NET REVENUE');
        $sheet->setCellValue('J' . $row, $totalRevenue);
        $sheet->getStyle('I' . $row . ':J' . $row)->getFont()->setBold(true)->setSize(12);
        $sheet->getStyle('J' . $row)->getNumberFormat()->setFormatCode('"Rp "#,##0');
        $sheet->getStyle('I' . $row . ':J' . $row)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FFFFFF00'); // Kuning

        // Auto Width
        foreach (range('A', 'J') as $columnID) {
            $sheet->getColumnDimension($columnID)->setAutoSize(true);
        }

        // Simpan File
        $fileName = 'Train_Report_' . date('YmdHis') . '.xlsx';
        $filePath = WRITEPATH . 'reports/' . $fileName;

        if (!is_dir(WRITEPATH . 'reports')) mkdir(WRITEPATH . 'reports', 0777, true);
        $writer = new Xlsx($spreadsheet);
        $writer->save($filePath);

        return ['success' => true, 'file_path' => $filePath];
    }

    public function downloadReport($filePath)
    {
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);

        if ($extension === 'pdf') {
            header('Content-Type: application/pdf');
            header('Content-Disposition: inline; filename="' . basename($filePath) . '"');
        } elseif ($extension === 'xlsx') {
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
        }

        header('Content-Length: ' . filesize($filePath));
        if (ob_get_length()) ob_clean();
        flush();
        readfile($filePath);
        exit;
    }
}