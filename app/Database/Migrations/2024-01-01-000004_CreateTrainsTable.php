<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTrainsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'SERIAL',
                'auto_increment' => true,
            ],
            'train_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'train_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'capacity' => [
                'type'    => 'INT',
                'default' => 0,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->addUniqueKey('train_number');
        $this->forge->createTable('trains');
    }

    public function down()
    {
        $this->forge->dropTable('trains');
    }
}
