<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionController extends Controller
{
    public function index(Request $request)
    {
        $query = Permission::query()
            ->with('roles')
            ->where('guard_name', 'web');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('name', 'like', "%{$s}%");
        }

        $selectedRole = $request->get('role');
        if ($selectedRole) {
            $query->whereHas('roles', function ($q) use ($selectedRole) {
                $q->where('name', $selectedRole);
            });
        }

        $permissions = $query->orderBy('name')->paginate(30)->withQueryString();
        $roles = Role::where('guard_name', 'web')->orderBy('name')->get();

        return view('admin.permissions.index', compact('permissions', 'roles', 'selectedRole'));
    }
}

