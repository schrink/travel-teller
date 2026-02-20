<?php

namespace App\Services;

use App\Models\User;

class UserService
{
    public function createUser(array $data)
    {
        return User::create($data);
    }

    public function updateUserLocation($userId, $location)
    {
        $user = User::find($userId);
        $user->location = $location;
        $user->save();
    }

    public function getUserHistory($userId)
    {
        return User::find($userId)->history;
    }
}
