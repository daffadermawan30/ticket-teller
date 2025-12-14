<?php

namespace App\Controllers;

use App\Repositories\ProductRepository;
use App\Repositories\TransactionRepository;
use App\Models\TicketOrderModel;
use App\Models\TrainModel;
use App\Models\RouteModel;

class SearchController extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Search',
            'user' => $this->getCurrentUser(),
        ];

        return view('search/index', $data);
    }

    public function globalSearch()
    {
        $query = $this->request->getGet('q');
        $type = $this->request->getGet('type') ?? 'all';

        $results = [];

        if ($type === 'all' || $type === 'products') {
            $productRepo = new ProductRepository();
            $results['products'] = $productRepo->searchProducts($query);
        }

        if ($type === 'all' || $type === 'transactions') {
            $transactionRepo = new TransactionRepository();
            $results['transactions'] = $transactionRepo->getWithFilters(['customer_name' => $query]);
        }

        if ($type === 'all' || $type === 'tickets') {
            $ticketModel = new TicketOrderModel();
            $results['tickets'] = $ticketModel->like('passenger_name', $query)
                                              ->orLike('booking_code', $query)
                                              ->findAll();
        }

        if ($type === 'all' || $type === 'trains') {
            $trainModel = new TrainModel();
            $results['trains'] = $trainModel->like('train_name', $query)
                                           ->orLike('train_number', $query)
                                           ->findAll();
        }

        if ($type === 'all' || $type === 'routes') {
            $routeModel = new RouteModel();
            $results['routes'] = $routeModel->like('route_name', $query)
                                           ->orLike('origin', $query)
                                           ->orLike('destination', $query)
                                           ->findAll();
        }

        return $this->jsonResponse(['results' => $results, 'query' => $query]);
    }
}
