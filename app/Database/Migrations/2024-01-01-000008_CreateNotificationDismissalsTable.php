<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateNotificationDismissalsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'notification_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['user_id', 'notification_id']);
        $this->forge->addForeignKey('user_id',         'users',         'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('notification_id', 'notifications', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('notification_dismissals', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('notification_dismissals', true);
    }
}
