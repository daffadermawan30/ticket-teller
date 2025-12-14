<?php

namespace App\Controllers;

use App\Models\TrainModel;

class TrainController extends BaseController
{
    protected TrainModel $trainModel;

    public function __construct()
    {
        $this->trainModel = new TrainModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Trains',
            'user' => $this->getCurrentUser(),
            'trains' => $this->trainModel->findAll(),
        ];

        return view('trains/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add Train',
            'user' => $this->getCurrentUser(),
        ];

        return view('trains/create', $data);
    }

    public function store()
    {
        $trainData = [
            'train_name' => $this->request->getPost('train_name'),
            'train_number' => $this->request->getPost('train_number'),
            'capacity' => $this->request->getPost('capacity'),
            'description' => $this->request->getPost('description'),
            'status' => 'active',
        ];

        if ($this->trainModel->insert($trainData)) {
            return redirect()->to('/trains')->with('success', 'Train added successfully');
        }

        return redirect()->back()->with('error', 'Failed to add train');
    }

    public function edit($id)
    {
        $train = $this->trainModel->find($id);

        if (!$train) {
            return redirect()->to('/trains')->with('error', 'Train not found');
        }

        $data = [
            'title' => 'Edit Train',
            'user' => $this->getCurrentUser(),
            'train' => $train,
        ];

        return view('trains/edit', $data);
    }

    public function update($id)
    {
        $trainData = [
            'train_name' => $this->request->getPost('train_name'),
            'train_number' => $this->request->getPost('train_number'),
            'capacity' => $this->request->getPost('capacity'),
            'description' => $this->request->getPost('description'),
            'status' => $this->request->getPost('status'),
        ];

        if ($this->trainModel->update($id, $trainData)) {
            return redirect()->to('/trains')->with('success', 'Train updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update train');
    }

    public function delete($id)
    {
        if ($this->trainModel->delete($id)) {
            return redirect()->to('/trains')->with('success', 'Train deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete train');
    }
}
