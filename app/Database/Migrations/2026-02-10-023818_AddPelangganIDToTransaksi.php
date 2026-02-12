<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPelangganIDToTransaksi extends Migration
{
    public function up()
    {
        $fields = [
            'pelanggan_id' => [
                'type' => 'INT',
                'constraint' => 5,
                'unsigned' => true,
                'null' => true,
                'after' => 'karyawan_id',
            ],
        ];
        $this->forge->addColumn('transaksi', $fields);
        $this->db->query(
            'ALTER TABLE transaksi ADD CONSTRAINT transaksi_pelanggan_id_fk ' .
            'FOREIGN KEY (pelanggan_id) REFERENCES pelanggan(id) ' .
            'ON DELETE SET NULL ON UPDATE CASCADE'
        );
    }

    public function down()
    {
        $this->db->query('ALTER TABLE transaksi DROP FOREIGN KEY transaksi_pelanggan_id_fk');
        $this->forge->dropColumn('transaksi', 'pelanggan_id');
    }
}
