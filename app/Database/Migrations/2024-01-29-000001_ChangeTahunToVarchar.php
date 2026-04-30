<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ChangeTahunToVarchar extends Migration
{
    public function up()
    {
        // Change tahun column from INT to VARCHAR(50) to support ranges like "2009 s.d 2017"
        $this->forge->modifyColumn('arsip', [
            'tahun' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => false,
            ],
        ]);
    }

    public function down()
    {
        // Revert back to INT
        $this->forge->modifyColumn('arsip', [
            'tahun' => [
                'type' => 'INT',
                'constraint' => 4,
                'null' => false,
            ],
        ]);
    }
}
