<?php
namespace App\Repositories;

use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
class UserRepository implements UserRepositoryInterface
{
    public function all()
    {
        return User::with('roles')->get();
    }

    public function find($id)
    {
        return User::with('roles')->findOrFail($id);
    }

    // public function updateRoles($id, array $roles)
    // {
    //     $user = User::findOrFail($id);
    //     $user->syncRoles($roles);
    //     return $user;
    // }
    public function assignRoles($id, array $roles): bool
    {
        $user = User::findOrFail($id);
        $user->syncRoles($roles);
        return true;
    }

    public function assignPermissions($id, array $permissions): bool
    {
        $user = User::findOrFail($id);
        $user->syncPermissions($permissions);
        return true;
    }
}
