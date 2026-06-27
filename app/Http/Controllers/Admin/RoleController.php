<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $query = Role::withCount('users')->where('guard_name', 'web');
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('name', 'like', "%{$s}%");
        }
        $roles = $query->orderBy('name')->paginate(15)->withQueryString();
        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('admin.roles.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $name = \Illuminate\Support\Str::slug($validated['name']);
        Role::firstOrCreate(
            ['name' => $name, 'guard_name' => 'web'],
            ['name' => $name, 'guard_name' => 'web', 'description' => $validated['description'] ?? null]
        );
        return redirect()->route('admin.roles.index')->with('success', 'Rôle créé.');
    }

    public function show(Role $role)
    {
        $role->load('users.member', 'permissions');
        return view('admin.roles.show', compact('role'));
    }

    public function edit(Role $role)
    {
        return view('admin.roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $role->update([
            'name' => \Illuminate\Support\Str::slug($validated['name']),
            'description' => $validated['description'] ?? null,
        ]);
        return redirect()->route('admin.roles.index')->with('success', 'Rôle mis à jour.');
    }

    public function destroy(Role $role)
    {
        if ($role->users()->exists()) {
            return redirect()->back()->with('error', 'Impossible : des utilisateurs ont ce rôle.');
        }
        $role->delete();
        return redirect()->route('admin.roles.index')->with('success', 'Rôle supprimé.');
    }
}
