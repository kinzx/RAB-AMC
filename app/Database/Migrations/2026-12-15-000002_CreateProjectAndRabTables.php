<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProjectAndRabTables extends Migration
{
    public function up(): void
    {
        // projects
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'code'        => ['type' => 'VARCHAR', 'constraint' => 50],
            'name'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'unit_id'     => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'fiscal_year' => ['type' => 'INT', 'constraint' => 4],
            'type'        => ['type' => 'ENUM', 'constraint' => ['konstruksi', 'alkes', 'operasional', 'mix']],
            'status'      => ['type' => 'ENUM', 'constraint' => ['draft', 'active', 'closed'], 'default' => 'draft'],
            'created_by'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addForeignKey('unit_id', 'units', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('projects', true);

        // rab_headers
        $this->forge->addField([
            'id'              => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'project_id'      => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'version'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 1],
            'status'          => ['type' => 'ENUM', 'constraint' => ['DRAFT', 'SUBMITTED', 'REVIEW_L1', 'REVIEW_L2', 'REVIEW_L3', 'APPROVED', 'REJECTED', 'LOCKED'], 'default' => 'DRAFT'],
            'subtotal'        => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'overhead_pct'    => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'overhead_amt'    => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'contingency_pct' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'contingency_amt' => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'tax_pct'         => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 11],
            'tax_amt'         => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'grand_total'     => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'notes'           => ['type' => 'TEXT', 'null' => true],
            'created_by'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'submitted_at'    => ['type' => 'DATETIME', 'null' => true],
            'approved_at'     => ['type' => 'DATETIME', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['project_id', 'version']);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('rab_headers', true);

        // rab_items (unit_price is snapshot)
        $this->forge->addField([
            'id'               => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'rab_header_id'    => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'category_id'      => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'price_item_id'    => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'null' => true],
            'ahsp_template_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'null' => true],
            'description'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'volume'           => ['type' => 'DECIMAL', 'constraint' => '14,4', 'default' => 0],
            'unit'             => ['type' => 'VARCHAR', 'constraint' => 30],
            'unit_price'       => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'subtotal'         => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'sort_order'       => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
            'created_at'       => ['type' => 'DATETIME', 'null' => true],
            'updated_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('rab_header_id', 'rab_headers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('price_item_id', 'price_items', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('ahsp_template_id', 'ahsp_templates', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('rab_items', true);

        // rab_item_details
        $this->forge->addField([
            'id'             => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'rab_item_id'    => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'component_name' => ['type' => 'VARCHAR', 'constraint' => 200],
            'coefficient'    => ['type' => 'DECIMAL', 'constraint' => '12,4'],
            'unit_price'     => ['type' => 'DECIMAL', 'constraint' => '18,2'],
            'amount'         => ['type' => 'DECIMAL', 'constraint' => '18,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('rab_item_id', 'rab_items', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('rab_item_details', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('rab_item_details', true);
        $this->forge->dropTable('rab_items', true);
        $this->forge->dropTable('rab_headers', true);
        $this->forge->dropTable('projects', true);
    }
}
