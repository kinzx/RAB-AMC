<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMasterTables extends Migration
{
    public function up(): void
    {
        // hospitals
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'address'    => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('hospitals', true);

        // units
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'hospital_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'parent_id'   => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'null' => true],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 50],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'type'        => ['type' => 'ENUM', 'constraint' => ['gedung', 'lantai', 'ruang']],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('hospital_id', 'hospitals', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('parent_id', 'units', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('units', true);

        // categories
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'parent_id'  => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'null' => true],
            'code'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'group'      => ['type' => 'ENUM', 'constraint' => ['sipil', 'arsitektur', 'mep', 'gas_medis', 'alkes', 'it', 'lain']],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addForeignKey('parent_id', 'categories', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('categories', true);

        // vendors
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'type'       => ['type' => 'ENUM', 'constraint' => ['kontraktor', 'supplier', 'konsultan']],
            'contact'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('vendors', true);

        // price_items
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'category_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'vendor_id'   => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'null' => true],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 50],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'unit'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'base_price'  => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'valid_from'  => ['type' => 'DATE', 'null' => true],
            'valid_to'    => ['type' => 'DATE', 'null' => true],
            'source'      => ['type' => 'ENUM', 'constraint' => ['internal', 'vendor', 'ahsp'], 'default' => 'internal'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('vendor_id', 'vendors', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('price_items', true);

        // price_item_histories (FK changed_by -> Shield users.id INT UNSIGNED)
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'price_item_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'old_price'     => ['type' => 'DECIMAL', 'constraint' => '18,2'],
            'new_price'     => ['type' => 'DECIMAL', 'constraint' => '18,2'],
            'changed_at'    => ['type' => 'DATETIME'],
            'changed_by'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('price_item_id', 'price_items', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('changed_by', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('price_item_histories', true);

        // ahsp_templates
        $this->forge->addField([
            'id'              => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'category_id'     => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'code'            => ['type' => 'VARCHAR', 'constraint' => 50],
            'name'            => ['type' => 'VARCHAR', 'constraint' => 200],
            'unit'            => ['type' => 'VARCHAR', 'constraint' => 30],
            'total_unit_cost' => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('ahsp_templates', true);

        // ahsp_components
        $this->forge->addField([
            'id'               => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'ahsp_template_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'description'      => ['type' => 'VARCHAR', 'constraint' => 200],
            'coefficient'      => ['type' => 'DECIMAL', 'constraint' => '12,4'],
            'unit_price'       => ['type' => 'DECIMAL', 'constraint' => '18,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('ahsp_template_id', 'ahsp_templates', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ahsp_components', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('ahsp_components', true);
        $this->forge->dropTable('ahsp_templates', true);
        $this->forge->dropTable('price_item_histories', true);
        $this->forge->dropTable('price_items', true);
        $this->forge->dropTable('vendors', true);
        $this->forge->dropTable('categories', true);
        $this->forge->dropTable('units', true);
        $this->forge->dropTable('hospitals', true);
    }
}
