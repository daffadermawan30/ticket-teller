<?php

namespace App\Controllers;

use App\Models\ScheduleModel;
use App\Models\TrainModel;
use App\Models\RouteModel;
use App\Models\SeatModel;

class ScheduleController extends BaseController
{
    protected ScheduleModel $scheduleModel;
    protected TrainModel $trainModel;
    protected RouteModel $routeModel;
    protected SeatModel $seatModel;

    public function __construct()
    {
        $this->scheduleModel = new ScheduleModel();
        $this->trainModel = new TrainModel();
        $this->routeModel = new RouteModel();
        $this->seatModel = new SeatModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Schedules',
            'user' => $this->getCurrentUser(),
            'schedules' => $this->scheduleModel->getWithDetails(),
        ];

        return view('schedules/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add Schedule',
            'user' => $this->getCurrentUser(),
            'trains' => $this->trainModel->where('status', 'active')->findAll(),
            'routes' => $this->routeModel->where('status', 'active')->findAll(),
        ];

        return view('schedules/create', $data);
    }

    public function store()
    {
        // Ambil data kereta untuk tahu kapasitasnya
        $train = $this->trainModel->find($this->request->getPost('train_id'));

        $scheduleData = [
            'train_id' => $this->request->getPost('train_id'),
            'route_id' => $this->request->getPost('route_id'),
            'departure_time' => $this->request->getPost('departure_time'),
            'arrival_time' => $this->request->getPost('arrival_time'),
            'base_price' => $this->request->getPost('base_price'),
            'available_seats' => $train ? $train['capacity'] : 0,
            'status' => 'active',
            'boarding_status' => 'not_started'
        ];

        // Simpan Jadwal Baru
        $scheduleId = $this->scheduleModel->insert($scheduleData);

        if ($scheduleId) {
            // OTOMATIS GENERATE KURSI SETELAH JADWAL DIBUAT
            $this->generateSeatsForSchedule($scheduleId, $train['capacity']);
            
            return redirect()->to('/schedules')->with('success', 'Schedule added & seats generated successfully');
        }

        return redirect()->back()->with('error', 'Failed to add schedule');
    }

    public function edit($id)
    {
        $schedule = $this->scheduleModel->find($id);

        if (!$schedule) {
            return redirect()->to('/schedules')->with('error', 'Schedule not found');
        }

        $data = [
            'title' => 'Edit Schedule',
            'user' => $this->getCurrentUser(),
            'schedule' => $schedule,
            'trains' => $this->trainModel->where('status', 'active')->findAll(),
            'routes' => $this->routeModel->where('status', 'active')->findAll(),
        ];

        return view('schedules/edit', $data);
    }

    public function update($id)
    {
        $scheduleData = [
            'train_id' => $this->request->getPost('train_id'),
            'route_id' => $this->request->getPost('route_id'),
            'departure_time' => $this->request->getPost('departure_time'),
            'arrival_time' => $this->request->getPost('arrival_time'),
            'base_price' => $this->request->getPost('base_price'),
            'status' => $this->request->getPost('status'),
        ];

        if ($this->scheduleModel->update($id, $scheduleData)) {
            return redirect()->to('/schedules')->with('success', 'Schedule updated successfully');
        }

        return redirect()->back()->with('error', 'Failed to update schedule');
    }

    public function delete($id)
    {
        // Hapus kursi dulu agar bersih (Foreign Key)
        $this->seatModel->where('schedule_id', $id)->delete();

        if ($this->scheduleModel->delete($id)) {
            return redirect()->to('/schedules')->with('success', 'Schedule deleted successfully');
        }

        return redirect()->back()->with('error', 'Failed to delete schedule');
    }

    // --- FITUR: GENERATE KURSI MANUAL (DARI TOMBOL) ---
    public function generateSeats($id)
    {
        $schedule = $this->scheduleModel->find($id);
        $train = $this->trainModel->find($schedule['train_id']);

        if ($schedule && $train) {
            // Hapus kursi lama jika ada (Reset)
            $this->seatModel->where('schedule_id', $id)->delete();
            
            // Buat baru
            $this->generateSeatsForSchedule($id, $train['capacity']);
            
            // Update jumlah kursi tersedia di jadwal
            $this->scheduleModel->update($id, ['available_seats' => $train['capacity']]);

            return redirect()->to('/schedules')->with('success', 'Seats generated successfully');
        }

        return redirect()->back()->with('error', 'Failed to generate seats');
    }

    // --- LOGIKA CERDAS PEMBUATAN KURSI (LOGIC KAI) ---
    protected function generateSeatsForSchedule(int $scheduleId, int $capacity)
    {
        // Kita bagi kapasitas kereta menjadi 3 Kelas secara proporsional (Simulasi)
        // 20% Eksekutif, 30% Bisnis, 50% Ekonomi
        
        $gerbong = 1;
        $nomorKursi = 1;
        
        for ($i = 1; $i <= $capacity; $i++) {
            
            // 1. Tentukan Kelas & Kode
            if ($i <= ($capacity * 0.2)) {
                $class = 'executive'; // Paling Mahal
                $prefix = 'E';
                $subclasses = ['A', 'AA', 'H']; // Subclass KAI (A paling mahal, H promo)
                $baseMod = 1.5; // 150% Harga Dasar
            } elseif ($i <= ($capacity * 0.5)) {
                $class = 'business'; // Menengah
                $prefix = 'B';
                $subclasses = ['B', 'BA', 'K', 'N'];
                $baseMod = 1.2; // 120% Harga Dasar
            } else {
                $class = 'economy'; // Murah
                $prefix = 'K';
                $subclasses = ['C', 'P', 'Q', 'S']; // S paling murah (Subsidi)
                $baseMod = 1.0; // 100% Harga Dasar
            }

            // 2. Pilih Subclass Acak (Agar harga variatif seperti tiket asli)
            $subclass = $subclasses[array_rand($subclasses)];
            
            // 3. Hitung Modifier Harga (Subclass A lebih mahal dari S)
            // Logika: Semakin awal abjad subclass, semakin mahal sedikit (0.05)
            $subclassBonus = (ord('Z') - ord($subclass[0])) * 0.01; 
            $finalModifier = $baseMod + $subclassBonus;

            // 4. Buat Nomor Kursi (Misal: E1-1A, E1-1B...)
            // Kita sederhanakan jadi format: [KODE][GERBONG]-[NOMOR]
            // Contoh: E1-1, E1-2 ... K3-50
            $seatNumber = $prefix . $gerbong . '-' . $nomorKursi;

            // Simpan ke Database
            $this->seatModel->insert([
                'schedule_id'    => $scheduleId,
                'seat_number'    => $seatNumber,
                'seat_class'     => $class,
                'subclass'       => $subclass,
                'price_modifier' => round($finalModifier, 2),
                'status'         => 'available'
            ]);

            $nomorKursi++;
            
            // Ganti gerbong setiap 50 kursi (misalnya)
            if ($nomorKursi > 50) {
                $gerbong++;
                $nomorKursi = 1;
            }
        }
    }
}