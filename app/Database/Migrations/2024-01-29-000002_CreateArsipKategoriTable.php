<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateArsipKategoriTable extends Migration
{
    public function up()
    {
        // Create pivot table for many-to-many relationship
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'arsip_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'kategori_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('arsip_id', 'arsip', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('kategori_id', 'kategori', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('arsip_kategori');
    }

    public function down()
    {
        $this->forge->dropTable('arsip_kategori');
    }
}
