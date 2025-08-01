<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index()
    {
        $users = $this->userService->getAll();
        return view('admin.users.index', compact('users'));
    }

    public function edit($id)
    {
        $user = $this->userService->getById($id);
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'roles' => 'required|array',
        ]);

        $this->userService->assignRoles($id, $request->roles);
        return redirect()->route('admin.users.index')->with('success', 'تم تحديث صلاحيات المستخدم');
    }

public function editPermissions($id)
{
    $user = $this->userService->getById($id);
    $permissions = Permission::all();
    return view('admin.users.permissions', compact('user', 'permissions'));
}

public function updatePermissions(Request $request, $id)
{
    $request->validate([
        'permissions' => 'array',
    ]);

    $this->userService->assignPermissions($id, $request->permissions ?? []);
    return redirect()->route('admin.users.index')->with('success', 'تم تحديث صلاحيات المستخدم');
}

}
