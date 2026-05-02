<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeds the default admin account.
 * Credentials: admin@jongohub.com / admin123
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            'name'       => 'Super Admin',
            'email'      => 'admin@jongohub.com',
            'password'   => password_hash('admin123', PASSWORD_BCRYPT),
            'role'       => 'admin',
            'phone'      => null,
            'department' => 'IT',
            'is_active'  => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Avoid duplicate on re-run
        $exists = $this->db->table('users')
                           ->where('email', $data['email'])
                           ->countAllResults();

        if (! $exists) {
            $this->db->table('users')->insert($data);
            echo "Admin user created: admin@jongohub.com / admin123\n";
        } else {
            echo "Admin user already exists. Skipped.\n";
        }
    }
}
