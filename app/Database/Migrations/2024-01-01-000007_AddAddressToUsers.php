<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAddressToUsers extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('users', [
            'address' => [
                'type'    => 'TEXT',
                'null'    => true,
                'after'   => 'phone',
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('users', 'address');
    }
}
