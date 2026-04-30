<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddJenisArsipToArsip extends Migration
{
    public function up()
    {
        $this->forge->addColumn('arsip', [
            'jenis_arsip' => [
                'type' => 'ENUM',
                'constraint' => ['statis', 'dinamis'],
                'null' => true,
                'after' => 'status_arsip'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('arsip', 'jenis_arsip');
    }
}