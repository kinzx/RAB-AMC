<?php

namespace App\Controllers\Auth;

use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\Shield\Controllers\LoginController as ShieldLoginController;
use CodeIgniter\Shield\Validation\ValidationRules;

class LoginController extends ShieldLoginController
{
    protected function getValidationRules(): array
    {
        return [
            'login'    => ['label' => 'Username atau email', 'rules' => 'required'],
            'password' => (new ValidationRules())->getPasswordRules(),
        ];
    }

    /**
     * Map single `login` field (username or email) to Shield's `email` / `username`.
     */
    public function loginAction(): RedirectResponse
    {
        $post  = $this->request->getPost();
        $login = trim((string) ($post['login'] ?? ''));

        if ($login !== '') {
            $field        = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
            $post[$field] = $login;
            $this->request->setGlobal('post', $post);
        }

        return parent::loginAction();
    }
}
