<?php
namespace App\Repositories\Interfaces;

interface UserRepositoryInterface
{
    public function all();
    public function find($id);
    // public function updateRoles($id, array $roles);
    public function assignRoles($id, array $roles): bool;
    public function assignPermissions($id, array $permissions): bool;

}
