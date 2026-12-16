<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Services\AuditService;
use CodeIgniter\Shield\Entities\User;
use Config\AuthGroups;

class AdminController extends BaseController
{
    public function users(): string
    {
        $userModel = auth()->getProvider();
        $users     = $userModel->orderBy('id', 'ASC')->findAll();
        $groups    = array_keys((new AuthGroups())->groups);

        return view('admin/users', [
            'title'  => 'Manajemen User & Role',
            'users'  => $users,
            'groups' => $groups,
        ]);
    }

    public function storeUser()
    {
        if (! $this->validate([
            'username' => 'required|min_length[3]|max_length[30]|is_unique[users.username]',
            'email'    => 'required|valid_email|is_unique[auth_identities.secret]',
            'password' => 'required|min_length[8]',
            'group'    => 'required',
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $users = auth()->getProvider();
        $user  = new User([
            'username' => trim((string) $this->request->getPost('username')),
            'email'    => trim((string) $this->request->getPost('email')),
            'password' => (string) $this->request->getPost('password'),
            'active'   => 1,
        ]);
        $users->save($user);

        $saved = $users->findById($users->getInsertID());
        $group = (string) $this->request->getPost('group');
        $saved->addGroup($group);

        (new AuditService())->log('user.create', 'users', (int) $saved->id, null, ['username' => $saved->username, 'group' => $group]);

        return redirect()->to('/admin/users')->with('success', 'User ditambahkan.');
    }

    public function updateRole(int $userId)
    {
        $user  = auth()->getProvider()->findById($userId);
        $group = (string) $this->request->getPost('group');

        if (! $user) {
            return redirect()->back()->with('error', 'User tidak ditemukan.');
        }

        $oldGroups = $user->getGroups();
        $user->syncGroups($group);

        (new AuditService())->log('user.role_change', 'users', $userId, ['groups' => $oldGroups], ['groups' => [$group]]);

        return redirect()->to('/admin/users')->with('success', 'Role user diperbarui.');
    }

    public function audit(): string
    {
        return view('admin/audit', [
            'title' => 'Audit Log',
            'logs'  => (new ActivityLogModel())->recent(150),
        ]);
    }
}
