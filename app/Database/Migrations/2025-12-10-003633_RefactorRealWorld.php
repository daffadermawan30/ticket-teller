<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RefactorRealWorld extends Migration
{
    public function up()
    {
        // 1. HAPUS TABEL FITUR TOKO (RETAIL)
        // Kita hapus karena stasiun murni tidak butuh stok gudang
        $this->forge->dropTable('transaction_items', true);
        $this->forge->dropTable('products', true);
        $this->forge->dropTable('categories', true);
        $this->forge->dropTable('inventory_logs', true); 

        // 2. UPDATE TABEL USERS (ROLE BARU)
        // Mengubah kolom role agar bisa menampung 'ticketing' dan 'conductor'
        // Kita ubah jadi VARCHAR agar fleksibel
        $fields = [
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'default'    => 'ticketing',
                'comment'    => 'admin, ticketing, conductor'
            ],
        ];
        $this->forge->modifyColumn('users', $fields);

        // 3. UPDATE TABEL SEATS (SUBCLASS)
        // Menambah Subclass (Contoh: Eksekutif A, Eksekutif J - Harga beda)
        $this->forge->addColumn('seats', [
            'subclass' => [
                'type'       => 'VARCHAR',
                'constraint' => 5,
                'default'    => 'A',
                'after'      => 'seat_class' 
            ]
        ]);

        // 4. UPDATE TABEL SCHEDULES (BOARDING)
        $this->forge->addColumn('schedules', [
            'boarding_status' => [
                'type'       => 'ENUM',
                'constraint' => ['not_started', 'boarding', 'closed'],
                'default'    => 'not_started',
                'after'      => 'status'
            ]
        ]);

        // 5. UPDATE TABEL TICKET_ORDERS (FITUR INTI)
        $this->forge->addColumn('ticket_orders', [
            'check_in_status' => [
                'type'       => 'ENUM',
                'constraint' => ['pending', 'checked_in'],
                'default'    => 'pending',
                'after'      => 'booking_status'
            ],
            'check_in_time' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'check_in_status'
            ],
            'payment_deadline' => [ // Untuk aturan 3 hari
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'updated_at'
            ],
            'boarding_pass_code' => [ // Kode unik untuk scan QR
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
                'after' => 'booking_code'
            ]
        ]);

        // 6. BUAT TABEL REFUND/CANCEL
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'constraint'     => 20,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'ticket_order_id' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'reason' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'refund_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0.00
            ],
            'fee_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'default'    => 0.00
            ],
            'cancelled_by' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('cancellations');
    }

    public function down()
    {
        // Tidak perlu rollback untuk kasus ini karena kita mau maju terus
    }
}