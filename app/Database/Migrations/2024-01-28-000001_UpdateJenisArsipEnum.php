<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateJenisArsipEnum extends Migration
{
    public function up()
    {
        // Update arsip table - add 'musnah' to jenis_arsip enum
        $this->db->query("ALTER TABLE `arsip` MODIFY COLUMN `jenis_arsip` ENUM('statis', 'dinamis', 'musnah') DEFAULT 'statis'");
        
        // Update kategori table - add 'musnah' to jenis_arsip enum
        $this->db->query("ALTER TABLE `kategori` MODIFY COLUMN `jenis_arsip` ENUM('statis', 'dinamis', 'musnah', 'semua') DEFAULT 'semua'");
    }

    public function down()
    {
        // Revert arsip table
        $this->db->query("ALTER TABLE `arsip` MODIFY COLUMN `jenis_arsip` ENUM('statis', 'dinamis') DEFAULT 'statis'");
        
        // Revert kategori table
        $this->db->query("ALTER TABLE `kategori` MODIFY COLUMN `jenis_arsip` ENUM('statis', 'dinamis', 'semua') DEFAULT 'semua'");
    }
}
