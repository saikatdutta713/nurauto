<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    /**
     * Display a listing of roles.
     */
    public function index()
    {
        $roles = Role::with('permissions')->get();
        $permissions = \Spatie\Permission\Models\Permission::all();
        
        // Group permissions by category
        $groupedPermissions = $permissions->groupBy(function($perm) {
            $name = $perm->name;
            if (str_contains($name, 'view-card') || str_contains($name, 'view-chart') || str_contains($name, 'view-lead-report')) return 'Dashboard Permissions';
            if (str_contains($name, 'broker')) return 'Broker Management';
            if (str_contains($name, 'lead')) return 'Lead Management';
            if (str_contains($name, 'user') || str_contains($name, 'role') || str_contains($name, 'customer')) return 'User Management';
            if (str_contains($name, 'task')) return 'Task Management';
            if (str_contains($name, 'followup')) return 'Followups';
            if (str_contains($name, 'vehicle')) return 'Vehicle';
            if (str_contains($name, 'service')) return 'Service Requests';
            if (str_contains($name, 'financier')) return 'Financier';
            if (str_contains($name, 'dealer')) return 'Dealer Management';
            return 'Other';
        })->sortBy(function($items, $key) {
            return $key === 'Other' ? 'ZZZZ' : $key;
        });

        return view('roles.index', compact('roles', 'groupedPermissions'));
    }

    /**
     * Store a newly created role.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                Rule::unique('roles')->where(function ($query) use ($request) {
                    return $query->where('guard_name', $request->guard_name);
                }),
            ],
            'guard_name' => 'required|string',
            'color' => 'nullable|string|max:7', // Hex color
            'permissions' => 'array', // Validate permissions array
        ]);

        $role = Role::create([
            'name' => $request->name,
            'guard_name' => $request->guard_name,
            'color' => $request->color ?? '#0d6efd',
        ]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('roles.index')->with('success', 'Role added successfully.');
    }

    /**
     * Update an existing role.
     */
    public function update(Request $request, $id)
    {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => [
                'required',
                'string',
                Rule::unique('roles')->where(function ($query) use ($role) {
                    return $query->where('guard_name', $role->guard_name);
                })->ignore($role->id),
            ],
            'color' => 'nullable|string|max:7',
            'permissions' => 'array',
        ]);

        $role->update([
            'name' => $request->name,
            'color' => $request->color ?? $role->color ?? '#0d6efd',
            // guard_name is usually immutable or handled carefully
        ]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        } else {
            // If no permissions sent (and it's an update), it might mean uncheck all
            // But usually checkboxes send nothing if empty. Standard behavior is up to logic.
            // Spatie syncPermissions with empty array clears them.
             $role->syncPermissions([]);
        }

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    /**
     * Remove a role.
     */
    /**
     * Check users associated with a role.
     */
    public function checkUsers($id)
    {
        $role = Role::findOrFail($id);
        $userCount = \App\Models\User::role($role->name)->count();
        $otherRoles = Role::where('id', '!=', $id)->get(['id', 'name']);

        return response()->json([
            'count' => $userCount,
            'other_roles' => $otherRoles
        ]);
    }

    /**
     * Remove a role.
     */
    public function destroy(Request $request, $id)
    {
        $role = Role::findOrFail($id);
        
        // Handle users associated with the role
        $users = \App\Models\User::role($role->name)->get();
        
        if ($users->count() > 0) {
            $action = $request->input('action');
            
            if (!$action) {
                return back()->with('error', 'This role has users attached. Please confirm how to handle them.');
            }

            if ($action === 'transfer') {
                $transferToId = $request->input('transfer_to');
                $newRole = Role::find($transferToId);
                
                if (!$newRole) {
                    return back()->with('error', 'Invalid transfer role selected.');
                }
                
                foreach ($users as $user) {
                    $user->removeRole($role->name);
                    $user->assignRole($newRole->name);
                }
            } elseif ($action === 'delete_users') {
                foreach ($users as $user) {
                    $user->delete();
                }
            }
        }

        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }
}
