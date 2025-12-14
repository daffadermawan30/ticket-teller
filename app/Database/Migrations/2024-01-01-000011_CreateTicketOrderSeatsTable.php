<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTicketOrderSeatsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'SERIAL',
                'auto_increment' => true,
            ],
            'ticket_order_id' => [
                'type' => 'INT',
            ],
            'seat_id' => [
                'type' => 'INT',
            ],
            'passenger_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('ticket_order_id');
        $this->forge->addKey('seat_id');
        $this->forge->createTable('ticket_order_seats');
    }

    public function down()
    {
        $this->forge->dropTable('ticket_order_seats');
    }
}
