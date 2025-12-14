<?php

namespace App\Controllers;

use App\Models\RouteModel;

class RouteController extends BaseController
{
    protected RouteModel $routeModel;

    public function __construct()
    {
        $this->routeModel = new RouteModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Routes',
            'user' => $this->getCurrentUser(),
            'routes' => $this->routeModel->findAll(),
        ];

        return view('routes/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add Route',
            'user' => $this->getCurrentUser(),
        ];

        return view('routes/create', $data);
    }

    public function store()
    {
        $routeData = [
            'route_name' => $this->request->getPost('route_name'),
            'origin' => $this->request->getPost('origin'),
            'destination' => $this->request->getPost('destination'),
            'distance_km' => $this->request->getPost('distance_km'),
            'status' => 'active',
        ];

        if ($this->routeModel->insert($routeData)) {
            return redirect()->to('/routes')->with('success', 'Route added successfully');
        }

        return redirect()->back()->with('error', 'Failed to add route');
    }

    public function edit($id)
    {
        $route = $this->routeModel->find($id);

        if (!$route) {
            return redirect()->to('/routes')->with('error', 'Route not found');
        }

        $data = [
            'title' => 'Edit Route',
            'user' => $this->getCurrentUser(),
            'route' => $route,
        ];

        return view('routes/edit', $data);
    }

    public function update($id)
    {
        $routeData = [
            'route_name' => $this->request->getPost('route_name'),
            'origin' => $this->request->getPost('origin'),
            'destination' => $this->request->getPost('destination'),
            'distance_km' => $this->request->getPost('distance_km'),
            'status' => $this->request->getPost('status'),
        ];

        if ($this->routeModel->update($id, $routeData)) {
            return redirect()->to('/routes')->with('success', 'Route updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update route');
    }

    public function delete($id)
    {
        if ($this->routeModel->delete($id)) {
            return redirect()->to('/routes')->with('success', 'Route deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete route');
    }
}
