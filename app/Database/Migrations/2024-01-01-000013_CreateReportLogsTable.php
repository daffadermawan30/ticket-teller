<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateReportLogsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'SERIAL',
                'auto_increment' => true,
            ],
            'report_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'filters' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'generated_by' => [
                'type' => 'INT',
                'null' => true,
            ],
            'file_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
            ],
            'generated_at' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('report_type');
        $this->forge->createTable('report_logs');
    }

    public function down()
    {
        $this->forge->dropTable('report_logs');
    }
}
