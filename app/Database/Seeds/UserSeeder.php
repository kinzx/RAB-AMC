<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Entities\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = auth()->getProvider();

        $seeds = [
            ['username' => 'admin',     'email' => 'admin@rab-amc.local',     'group' => 'admin'],
            ['username' => 'estimator', 'email' => 'estimator@rab-amc.local', 'group' => 'estimator'],
            ['username' => 'manajer',   'email' => 'manajer@rab-amc.local',   'group' => 'manajer'],
            ['username' => 'keuangan',  'email' => 'keuangan@rab-amc.local',  'group' => 'keuangan'],
            ['username' => 'direktur',  'email' => 'direktur@rab-amc.local',  'group' => 'direktur'],
            ['username' => 'auditor',   'email' => 'auditor@rab-amc.local',   'group' => 'auditor'],
        ];

        foreach ($seeds as $row) {
            if ($users->findByCredentials(['email' => $row['email']]) !== null) {
                continue;
            }

            $user = new User([
                'username' => $row['username'],
                'email'    => $row['email'],
                'password' => 'Password123!',
                'active'   => 1,
            ]);
            $users->save($user);

            $saved = $users->findById($users->getInsertID());
            $saved->addGroup($row['group']);
        }
    }
}
