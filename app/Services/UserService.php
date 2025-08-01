<?php

namespace App\Services;

use App\Repositories\Interfaces\UserRepositoryInterface;

class UserService
{
    protected $userRepo;

    public function __construct(UserRepositoryInterface $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    public function getAll()
    {
        return $this->userRepo->all();
    }

    public function getById($id)
    {
        return $this->userRepo->find($id);
    }

    // public function assignRoles($id, array $roles)
    // {
    //     return $this->userRepo->updateRoles($id, $roles);
    // }
    public function assignRoles($id, array $roles)
    {
        return $this->userRepo->assignRoles($id, $roles);
    }

    public function assignPermissions($id, array $permissions)
    {
        return $this->userRepo->assignPermissions($id, $permissions);
    }

    // public function assignPermissions($userId, array $permissions)
    // {
    //     $user = User::findOrFail($userId);
    //     $user->syncPermissions($permissions);
    // }
    

}
