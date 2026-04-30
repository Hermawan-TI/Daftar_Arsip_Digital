<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MakeFileFieldsNullable extends Migration
{
    public function up()
    {
        // Make file-related fields nullable for 'musnah' archives
        $fields = [
            'nama_file' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'file_path' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'tipe_file' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'ukuran_file' => [
                'type' => 'INT',
                'null' => true,
            ],
        ];

        $this->forge->modifyColumn('arsip', $fields);
    }

    public function down()
    {
        // Revert to NOT NULL (be careful with existing data)
        $fields = [
            'nama_file' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
            ],
            'file_path' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false,
            ],
            'tipe_file' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false,
            ],
            'ukuran_file' => [
                'type' => 'INT',
                'null' => false,
            ],
        ];

        $this->forge->modifyColumn('arsip', $fields);
    }
}
