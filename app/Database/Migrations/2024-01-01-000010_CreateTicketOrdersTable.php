<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTicketOrdersTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'SERIAL',
                'auto_increment' => true,
            ],
            'transaction_id' => [
                'type' => 'INT',
            ],
            'schedule_id' => [
                'type' => 'INT',
            ],
            'booking_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'passenger_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'passenger_id_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'passenger_phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
            ],
            'passenger_email' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'total_seats' => [
                'type'    => 'INT',
                'default' => 1,
            ],
            'total_price' => [
                'type'    => 'DECIMAL',
                'constraint' => '12,2',
                'default' => 0,
            ],
            'booking_status' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'pending',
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
        $this->forge->addUniqueKey('booking_code');
        $this->forge->addKey('transaction_id');
        $this->forge->addKey('schedule_id');
        $this->forge->addKey('booking_status');
        $this->forge->createTable('ticket_orders');
    }

    public function down()
    {
        $this->forge->dropTable('ticket_orders');
    }
}
