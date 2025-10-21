<?php

namespace App\Livewire\Admin\Roles;

use Livewire\Component;
use App\Models\Role;
use App\Models\Permission;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class RolePermissionsLivewire extends Component
{
    use WithPagination;

    public $selectedRole = null;
    public $selectedRoleData = null;
    public $searchPermission = '';
    public $selectedCategory = '';
    public $categories = [];
    public $showSuccessMessage = false;
    public $successMessage = '';

    protected $paginationTheme = 'tailwind';

    public function mount()
    {
        // Obtener categorías únicas de permisos
        $this->categories = Permission::select('category')
            ->distinct()
            ->whereNotNull('category')
            ->orderBy('category')
            ->pluck('category')
            ->toArray();
    }

    public function selectRole($roleUuid)
    {
        $this->selectedRole = $roleUuid;
        $this->selectedRoleData = Role::where('uuid', $roleUuid)->first();
        $this->resetPage();
    }

    public function togglePermission($permissionUuid)
    {
        if (!$this->selectedRole) {
            return;
        }

        $role = Role::where('uuid', $this->selectedRole)->first();
        $permission = Permission::where('uuid', $permissionUuid)->first();

        if (!$role || !$permission) {
            return;
        }

        // Toggle: si el rol tiene el permiso, lo removemos; si no, lo agregamos
        if ($role->hasPermissionTo($permission->name)) {
            $role->revokePermissionTo($permission->name);
            $this->showMessage("Permiso '{$permission->title}' removido del rol '{$role->title}'");
        } else {
            $role->givePermissionTo($permission->name);
            $this->showMessage("Permiso '{$permission->title}' asignado al rol '{$role->title}'");
        }

        // Refrescar el rol seleccionado
        $this->selectedRoleData = $role->fresh();
    }

    public function assignAllPermissions()
    {
        if (!$this->selectedRole) {
            return;
        }

        $role = Role::where('uuid', $this->selectedRole)->first();
        
        if (!$role) {
            return;
        }

        // Obtener todos los permisos filtrados
        $permissions = $this->getFilteredPermissions()->get();
        
        foreach ($permissions as $permission) {
            if (!$role->hasPermissionTo($permission->name)) {
                $role->givePermissionTo($permission->name);
            }
        }

        $this->selectedRoleData = $role->fresh();
        $this->showMessage("Todos los permisos filtrados fueron asignados al rol '{$role->title}'");
    }

    public function removeAllPermissions()
    {
        if (!$this->selectedRole) {
            return;
        }

        $role = Role::where('uuid', $this->selectedRole)->first();
        
        if (!$role) {
            return;
        }

        // Obtener todos los permisos filtrados
        $permissions = $this->getFilteredPermissions()->get();
        
        foreach ($permissions as $permission) {
            if ($role->hasPermissionTo($permission->name)) {
                $role->revokePermissionTo($permission->name);
            }
        }

        $this->selectedRoleData = $role->fresh();
        $this->showMessage("Todos los permisos filtrados fueron removidos del rol '{$role->title}'");
    }

    public function updatingSearchPermission()
    {
        $this->resetPage();
    }

    public function updatingSelectedCategory()
    {
        $this->resetPage();
    }

    private function showMessage($message)
    {
        $this->successMessage = $message;
        $this->showSuccessMessage = true;

        // Despachar evento para cerrar el mensaje después de 3 segundos
        $this->dispatch('message-shown');
    }

    public function closeMessage()
    {
        $this->showSuccessMessage = false;
    }

    private function getFilteredPermissions()
    {
        $query = Permission::query();

        if ($this->searchPermission) {
            $query->where(function($q) {
                $q->where('title', 'like', '%' . $this->searchPermission . '%')
                  ->orWhere('name', 'like', '%' . $this->searchPermission . '%')
                  ->orWhere('description', 'like', '%' . $this->searchPermission . '%');
            });
        }

        if ($this->selectedCategory) {
            $query->where('category', $this->selectedCategory);
        }

        return $query->orderBy('category')->orderBy('title');
    }

    public function render()
    {
        $roles = Role::orderBy('title')->get();
        
        $permissions = $this->getFilteredPermissions()->paginate(15);

        return view('livewire.admin.roles.role-permissions-livewire', [
            'roles' => $roles,
            'permissions' => $permissions,
        ]);
    }
}
