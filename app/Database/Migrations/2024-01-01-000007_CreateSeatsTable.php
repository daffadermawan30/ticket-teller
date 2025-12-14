<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSeatsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'SERIAL',
                'auto_increment' => true,
            ],
            'schedule_id' => [
                'type' => 'INT',
            ],
            'seat_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'seat_class' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'economy',
            ],
            'price_modifier' => [
                'type'    => 'DECIMAL',
                'constraint' => '5,2',
                'default' => 1.00,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'available',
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
        $this->forge->addKey('schedule_id');
        $this->forge->addKey('status');
        $this->forge->createTable('seats');
    }

    public function down()
    {
        $this->forge->dropTable('seats');
    }
}
