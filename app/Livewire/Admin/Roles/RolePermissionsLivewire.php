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
    public $showCreateRoleModal = false;
    public $newRoleName = '';
    public $newRoleDescription = '';
    public $showCreatePermissionModal = false;
    public $newPermissionName = '';
    public $newPermissionTitle = '';
    public $newPermissionDescription = '';
    public $newPermissionCategory = '';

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

    public function openCreateRoleModal()
    {
        $this->resetCreateRoleForm();
        $this->showCreateRoleModal = true;
    }

    public function closeCreateRoleModal()
    {
        $this->showCreateRoleModal = false;
        $this->resetCreateRoleForm();
    }

    public function resetCreateRoleForm()
    {
        $this->newRoleName = '';
        $this->newRoleDescription = '';
    }

    public function createNewRole()
    {
        // Validar que el nombre del rol no esté vacío
        if (empty(trim($this->newRoleName))) {
            $this->showMessage('El nombre del rol es requerido');
            return;
        }

        // Validar que el rol no exista
        if (Role::where('name', strtolower(str_replace(' ', '_', $this->newRoleName)))->exists()) {
            $this->showMessage('Este rol ya existe en el sistema');
            return;
        }

        try {
            // Crear el nuevo rol
            $role = Role::create([
                'name' => strtolower(str_replace(' ', '_', $this->newRoleName)),
                'title' => $this->newRoleName,
                'description' => $this->newRoleDescription,
            ]);

            // Seleccionar el nuevo rol automáticamente
            $this->selectRole($role->uuid);
            $this->closeCreateRoleModal();
            $this->showMessage("Rol '{$this->newRoleName}' creado exitosamente");
        } catch (\Exception $e) {
            $this->showMessage('Error al crear el rol: ' . $e->getMessage());
        }
    }

    public function openCreatePermissionModal()
    {
        $this->resetCreatePermissionForm();
        $this->showCreatePermissionModal = true;
    }

    public function closeCreatePermissionModal()
    {
        $this->showCreatePermissionModal = false;
        $this->resetCreatePermissionForm();
    }

    public function resetCreatePermissionForm()
    {
        $this->newPermissionName = '';
        $this->newPermissionTitle = '';
        $this->newPermissionDescription = '';
        $this->newPermissionCategory = '';
    }

    public function createNewPermission()
    {
        // Validar que el nombre del permiso no esté vacío
        if (empty(trim($this->newPermissionName))) {
            $this->showMessage('El nombre del permiso es requerido');
            return;
        }

        // Validar que el título no esté vacío
        if (empty(trim($this->newPermissionTitle))) {
            $this->showMessage('El título del permiso es requerido');
            return;
        }

        // Validar que el permiso no exista
        if (Permission::where('name', strtolower(str_replace(' ', '.', $this->newPermissionName)))->exists()) {
            $this->showMessage('Este permiso ya existe en el sistema');
            return;
        }

        try {
            // Crear el nuevo permiso
            $permission = Permission::create([
                'name' => strtolower(str_replace(' ', '.', $this->newPermissionName)),
                'title' => $this->newPermissionTitle,
                'description' => $this->newPermissionDescription,
                'category' => $this->newPermissionCategory,
            ]);

            // Actualizar categorías
            $this->categories = Permission::select('category')
                ->distinct()
                ->whereNotNull('category')
                ->orderBy('category')
                ->pluck('category')
                ->toArray();

            $this->closeCreatePermissionModal();
            $this->showMessage("Permiso '{$this->newPermissionTitle}' creado exitosamente");
        } catch (\Exception $e) {
            $this->showMessage('Error al crear el permiso: ' . $e->getMessage());
        }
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
