<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MasterSeeder extends Seeder
{
    public function run(): void
    {
        $db = $this->db;

        if ($db->table('hospitals')->countAllResults() === 0) {
            $db->table('hospitals')->insert([
                'name'       => 'RS AMC Muhammadiyah',
                'address'    => 'Yogyakarta',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
        $hospitalId = $db->table('hospitals')->select('id')->get()->getRow()->id;

        if ($db->table('units')->countAllResults() === 0) {
            $db->table('units')->insert([
                'hospital_id' => $hospitalId,
                'parent_id'   => null,
                'code'        => 'GD-A',
                'name'        => 'Gedung Utama A',
                'type'        => 'gedung',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ]);
            $gedungId = $db->insertID();

            $db->table('units')->insert([
                'hospital_id' => $hospitalId,
                'parent_id'   => $gedungId,
                'code'        => 'IGD-01',
                'name'        => 'Instalasi Gawat Darurat',
                'type'        => 'ruang',
                'created_at'  => date('Y-m-d H:i:s'),
                'updated_at'  => date('Y-m-d H:i:s'),
            ]);
        }

        if ($db->table('categories')->countAllResults() === 0) {
            $db->table('categories')->insertBatch([
                ['code' => 'CAT-SIP', 'name' => 'Pekerjaan Sipil', 'group' => 'sipil', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
                ['code' => 'CAT-MEP', 'name' => 'Mekanikal Elektrikal Plumbing', 'group' => 'mep', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
                ['code' => 'CAT-ALK', 'name' => 'Alat Kesehatan', 'group' => 'alkes', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ]);
        }

        if ($db->table('vendors')->countAllResults() === 0) {
            $db->table('vendors')->insertBatch([
                ['name' => 'PT Karya Medika', 'type' => 'supplier', 'contact' => '081200000001', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
                ['name' => 'CV Bangun Sejahtera', 'type' => 'kontraktor', 'contact' => '081200000002', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ]);
        }
    }
}
