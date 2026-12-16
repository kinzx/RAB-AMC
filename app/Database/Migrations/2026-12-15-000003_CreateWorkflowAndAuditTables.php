<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWorkflowAndAuditTables extends Migration
{
    public function up(): void
    {
        // approvals
        $this->forge->addField([
            'id'            => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'rab_header_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'level'         => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true],
            'approver_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['PENDING', 'APPROVED', 'REJECTED'], 'default' => 'PENDING'],
            'note'          => ['type' => 'TEXT', 'null' => true],
            'acted_at'      => ['type' => 'DATETIME', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['rab_header_id', 'level']);
        $this->forge->addForeignKey('rab_header_id', 'rab_headers', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('approver_id', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('approvals', true);

        // attachments (polymorphic)
        $this->forge->addField([
            'id'          => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'owner_type'  => ['type' => 'VARCHAR', 'constraint' => 50],
            'owner_id'    => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'path'        => ['type' => 'VARCHAR', 'constraint' => 255],
            'mime'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'uploaded_by' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['owner_type', 'owner_id']);
        $this->forge->addForeignKey('uploaded_by', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('attachments', true);

        // realizations
        $this->forge->addField([
            'id'                    => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'project_id'            => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'period'                => ['type' => 'DATE'],
            'amount_spent'          => ['type' => 'DECIMAL', 'constraint' => '18,2', 'default' => 0],
            'physical_progress_pct' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 0],
            'notes'                 => ['type' => 'TEXT', 'null' => true],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('project_id', 'projects', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('realizations', true);

        // change_orders
        $this->forge->addField([
            'id'             => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'realization_id' => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true],
            'code'           => ['type' => 'VARCHAR', 'constraint' => 50],
            'delta_amount'   => ['type' => 'DECIMAL', 'constraint' => '18,2'],
            'reason'         => ['type' => 'TEXT', 'null' => true],
            'status'         => ['type' => 'ENUM', 'constraint' => ['draft', 'approved', 'rejected'], 'default' => 'draft'],
            'created_at'     => ['type' => 'DATETIME', 'null' => true],
            'updated_at'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addForeignKey('realization_id', 'realizations', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('change_orders', true);

        // activity_logs
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
            'user_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'action'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'entity'     => ['type' => 'VARCHAR', 'constraint' => 100],
            'entity_id'  => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'null' => true],
            'old_value'  => ['type' => 'JSON', 'null' => true],
            'new_value'  => ['type' => 'JSON', 'null' => true],
            'ip'         => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['entity', 'entity_id']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('activity_logs', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('activity_logs', true);
        $this->forge->dropTable('change_orders', true);
        $this->forge->dropTable('realizations', true);
        $this->forge->dropTable('attachments', true);
        $this->forge->dropTable('approvals', true);
    }
}
