<?php

namespace App\Services;

use App\DTO\ProfileData;
use App\Models\User;

class UserService
{
    public function updateProfile(
        User $user,
        ProfileData $data
    ): User {

        $user->first_name = $data->firstName;
        $user->last_name = $data->lastName;
        $user->email = $data->email;
        $user->phone = $data->phone;

        if (!empty($data->password)) {
            $user->password = $data->password;
        }

        $user->save();

        return $user->fresh();
    }
}