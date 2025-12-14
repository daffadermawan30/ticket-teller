<?php

namespace App\Controllers;

use App\Services\ReportService;

class ReportController extends BaseController
{
    protected ReportService $reportService;

    public function __construct()
    {
        $this->reportService = new ReportService();
    }

    public function index()
    {
        $data = [
            'title' => 'Reports',
            'user' => $this->getCurrentUser(),
        ];

        return view('reports/index', $data);
    }

    public function generate()
    {
        $filters = [
            'start_date' => $this->request->getPost('start_date'),
            'end_date' => $this->request->getPost('end_date'),
            'transaction_type' => $this->request->getPost('transaction_type'),
            'status' => $this->request->getPost('status'),
            'customer_name' => $this->request->getPost('customer_name'),
        ];

        $format = $this->request->getPost('format') ?? 'pdf';

        $result = $this->reportService->generateTransactionReport(array_filter($filters), $format);

        if ($result['success']) {
            return redirect()->to('/reports/download/' . urlencode(basename($result['file_path'])));
        }

        return redirect()->back()->with('error', $result['message']);
    }

    public function download($fileName)
    {
        $filePath = WRITEPATH . 'reports/' . $fileName;
        
        if (file_exists($filePath)) {
            $this->reportService->downloadReport($filePath);
        }

        return redirect()->to('/reports')->with('error', 'Report file not found');
    }
}
