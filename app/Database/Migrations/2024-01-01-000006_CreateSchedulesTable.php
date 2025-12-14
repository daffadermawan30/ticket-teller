<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSchedulesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'SERIAL',
                'auto_increment' => true,
            ],
            'train_id' => [
                'type' => 'INT',
            ],
            'route_id' => [
                'type' => 'INT',
            ],
            'departure_time' => [
                'type' => 'TIMESTAMP',
            ],
            'arrival_time' => [
                'type' => 'DATETIME',
            ],
            'base_price' => [
                'type'    => 'DECIMAL',
                'constraint' => '12,2',
                'default' => 0,
            ],
            'available_seats' => [
                'type'    => 'INT',
                'default' => 0,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'active',
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('train_id');
        $this->forge->addKey('route_id');
        $this->forge->addKey('departure_time');
        $this->forge->createTable('schedules');
    }

    public function down()
    {
        $this->forge->dropTable('schedules');
    }
}
