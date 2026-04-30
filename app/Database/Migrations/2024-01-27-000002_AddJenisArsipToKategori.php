<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddJenisArsipToKategori extends Migration
{
    public function up()
    {
        $this->forge->addColumn('kategori', [
            'jenis_arsip' => [
                'type' => 'ENUM',
                'constraint' => ['statis', 'dinamis', 'semua'],
                'default' => 'semua',
                'null' => false,
                'after' => 'deskripsi'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('kategori', 'jenis_arsip');
    }
}