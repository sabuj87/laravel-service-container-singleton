<?php

namespace App\Services;

use App\Services\Contracts\UserServiceInterface;

class UserService implements UserServiceInterface
{
    protected $lastUser;

    public function register(array $data)
    {
        // Simulate creating a user (replace with User::create in real app)
        $user = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];

        $this->lastUser = $user;

        return $user;
    }

    public function getLastUser()
    {
        return $this->lastUser;
    }
}
