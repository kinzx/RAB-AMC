<?php

declare(strict_types=1);

/**
 * This file is part of CodeIgniter Shield.
 *
 * (c) CodeIgniter Foundation <admin@codeigniter.com>
 *
 * For the full copyright and license information, please view
 * the LICENSE file that was distributed with this source code.
 */

namespace Config;

use CodeIgniter\Shield\Config\AuthGroups as ShieldAuthGroups;

class AuthGroups extends ShieldAuthGroups
{
    /**
     * --------------------------------------------------------------------
     * Default Group
     * --------------------------------------------------------------------
     * The group that a newly registered user is added to.
     */
    public string $defaultGroup = 'auditor';

    /**
     * --------------------------------------------------------------------
     * Groups
     * --------------------------------------------------------------------
     * An associative array of the available groups in the system, where the keys
     * are the group names and the values are arrays of the group info.
     *
     * Whatever value you assign as the key will be used to refer to the group
     * when using functions such as:
     *      $user->addGroup('superadmin');
     *
     * @var array<string, array<string, string>>
     *
     * @see https://codeigniter4.github.io/shield/quick_start_guide/using_authorization/#change-available-groups for more info
     */
    public array $groups = [
        'admin' => [
            'title'       => 'Admin',
            'description' => 'Kelola user, role, master data, dan konfigurasi.',
        ],
        'estimator' => [
            'title'       => 'Estimator',
            'description' => 'Buat & susun proyek RAB serta ajukan approval.',
        ],
        'manajer' => [
            'title'       => 'Manajer Unit',
            'description' => 'Review dan approval RAB tahap 1.',
        ],
        'keuangan' => [
            'title'       => 'Keuangan',
            'description' => 'Review dan approval RAB tahap 2.',
        ],
        'direktur' => [
            'title'       => 'Direktur',
            'description' => 'Approval final RAB.',
        ],
        'auditor' => [
            'title'       => 'Auditor',
            'description' => 'Akses read-only dan audit log.',
        ],
    ];

    /**
     * --------------------------------------------------------------------
     * Permissions
     * --------------------------------------------------------------------
     * The available permissions in the system.
     *
     * If a permission is not listed here it cannot be used.
     */
    public array $permissions = [
        'users.manage'    => 'Kelola user dan role',
        'master.manage'   => 'Kelola master data',
        'master.view'     => 'Lihat master data',
        'projects.manage' => 'Buat dan kelola proyek',
        'projects.view'   => 'Lihat proyek',
        'rab.edit'        => 'Edit RAB berstatus DRAFT',
        'rab.submit'      => 'Ajukan approval RAB',
        'rab.view'        => 'Lihat RAB',
        'approval.l1'     => 'Approval level 1 (Manajer Unit)',
        'approval.l2'     => 'Approval level 2 (Keuangan)',
        'approval.l3'     => 'Approval level 3 (Direktur)',
        'report.export'   => 'Export laporan RAB',
        'audit.view'      => 'Lihat audit log',
    ];

    /**
     * --------------------------------------------------------------------
     * Permissions Matrix
     * --------------------------------------------------------------------
     * Maps permissions to groups.
     *
     * This defines group-level permissions.
     */
    public array $matrix = [
        'admin' => [
            'users.manage',
            'master.*',
            'projects.*',
            'rab.*',
            'report.export',
            'audit.view',
        ],
        'estimator' => [
            'master.*',
            'projects.*',
            'rab.*',
            'report.export',
        ],
        'manajer' => [
            'rab.view',
            'approval.l1',
            'report.export',
        ],
        'keuangan' => [
            'rab.view',
            'approval.l2',
            'report.export',
        ],
        'direktur' => [
            'rab.view',
            'approval.l3',
            'report.export',
        ],
        'auditor' => [
            'master.view',
            'projects.view',
            'rab.view',
            'report.export',
            'audit.view',
        ],
    ];
}
