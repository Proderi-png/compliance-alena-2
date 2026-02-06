<div>
    {{-- Mensaje de éxito --}}
    @if ($showSuccessMessage)
        <div class="alert alert-success shadow-lg mb-4" x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)">
            <div>
                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current flex-shrink-0 h-6 w-6" fill="none"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ $successMessage }}</span>
            </div>
            <div class="flex-none">
                <button wire:click="closeMessage" class="btn btn-sm btn-ghost">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Panel de Roles --}}
        <div class="lg:col-span-1">
            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <div class="flex items-center justify-between">
                        <h2 class="card-title text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            Roles Disponibles
                        </h2>
                        <button wire:click="openCreateRoleModal" class="btn btn-sm btn-primary gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Crear Rol
                        </button>
                    </div>

                    <div class="divider mt-0"></div>

                    @if ($roles->count() > 0)
                        <div class="space-y-2">
                            @foreach ($roles as $role)
                                <button wire:click="selectRole('{{ $role->uuid }}')"
                                    class="btn btn-block justify-start {{ $selectedRole === $role->uuid ? 'btn-primary' : 'btn-outline' }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    <div class="text-left flex-1">
                                        <div class="font-bold">{{ $role->title ?? $role->name }}</div>
                                        @if ($role->description)
                                            <div class="text-xs opacity-70">{{ $role->description }}</div>
                                        @endif
                                    </div>
                                    @if ($selectedRole === $role->uuid)
                                        <div class="badge badge-sm">{{ $role->permissions->count() }} permisos</div>
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    @else
                        <div class="alert alert-warning">
                            <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current flex-shrink-0 h-6 w-6"
                                fill="none" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span>No hay roles disponibles</span>
                        </div>
                    @endif
                </div>
            </div>

            @if ($selectedRoleData)
                <div class="stats shadow mt-4 w-full">
                    <div class="stat">
                        <div class="stat-title">Permisos asignados</div>
                        <div class="stat-value text-primary">{{ $selectedRoleData->permissions->count() }}</div>
                        <div class="stat-desc">al rol {{ $selectedRoleData->title ?? $selectedRoleData->name }}</div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Panel de Permisos --}}
        <div class="lg:col-span-2">
            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <div class="flex items-center justify-between">
                        <h2 class="card-title text-primary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Permisos del Sistema
                        </h2>
                        <button wire:click="openCreatePermissionModal" class="btn btn-sm btn-primary gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Crear Permiso
                        </button>
                    </div>

                    @if (!$selectedRole)
                        <div class="alert alert-info">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                class="stroke-current shrink-0 w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Selecciona un rol de la lista para gestionar sus permisos</span>
                        </div>
                    @else
                        <div class="divider mt-0"></div>

                        {{-- Filtros --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            <div class="form-control">
                                <label class="label">
                                    <span class="label-text">Buscar permiso</span>
                                </label>
                                <input type="text" wire:model.live="searchPermission" placeholder="Buscar por nombre..."
                                    class="input input-bordered w-full" />
                            </div>

                            <div class="form-control">
                                <label class="label">
                                    <span class="label-text">Filtrar por categoría</span>
                                </label>
                                <select wire:model.live="selectedCategory" class="select select-bordered w-full">
                                    <option value="">Todas las categorías</option>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category }}">{{ $category }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Acciones en lote --}}
                        @if ($permissions->count() > 0)
                            <div class="flex gap-2 mb-4">
                                <button wire:click="assignAllPermissions"
                                    class="btn btn-sm btn-success gap-2"
                                    wire:loading.attr="disabled">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    Asignar todos
                                    <span wire:loading wire:target="assignAllPermissions" class="loading loading-spinner loading-xs"></span>
                                </button>
                                <button wire:click="removeAllPermissions"
                                    class="btn btn-sm btn-error gap-2"
                                    wire:loading.attr="disabled">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Remover todos
                                    <span wire:loading wire:target="removeAllPermissions" class="loading loading-spinner loading-xs"></span>
                                </button>
                            </div>
                        @endif

                        {{-- Lista de permisos --}}
                        @if ($permissions->count() > 0)
                            <div class="overflow-x-auto">
                                <table class="table table-zebra w-full">
                                    <thead>
                                        <tr>
                                            <th class="w-12"></th>
                                            <th>Permiso</th>
                                            <th>Categoría</th>
                                            <th>Descripción</th>
                                            <th class="text-center">Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($permissions as $permission)
                                            @php
                                                $hasPermission = $selectedRoleData->hasPermissionTo($permission->name);
                                            @endphp
                                            <tr class="hover">
                                                <td>
                                                    <input type="checkbox"
                                                        wire:click="togglePermission('{{ $permission->uuid }}')"
                                                        {{ $hasPermission ? 'checked' : '' }}
                                                        class="checkbox checkbox-primary"
                                                        wire:loading.attr="disabled"
                                                        wire:target="togglePermission('{{ $permission->uuid }}')"/>
                                                </td>
                                                <td>
                                                    <div class="font-semibold">{{ $permission->title ?? $permission->name }}</div>
                                                    <div class="text-xs text-gray-500">{{ $permission->name }}</div>
                                                </td>
                                                <td>
                                                    @if ($permission->category)
                                                        <div class="badge badge-outline">{{ $permission->category }}</div>
                                                    @endif
                                                    @if ($permission->subcategory)
                                                        <div class="badge badge-ghost badge-sm">{{ $permission->subcategory }}</div>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="text-sm text-gray-600">{{ $permission->description ?? '-' }}</div>
                                                </td>
                                                <td class="text-center">
                                                    <div wire:loading wire:target="togglePermission('{{ $permission->uuid }}')">
                                                        <span class="loading loading-spinner loading-sm"></span>
                                                    </div>
                                                    <div wire:loading.remove wire:target="togglePermission('{{ $permission->uuid }}')">
                                                        @if ($hasPermission)
                                                            <div class="badge badge-success gap-2">
                                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3"
                                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2" d="M5 13l4 4L19 7" />
                                                                </svg>
                                                                Asignado
                                                            </div>
                                                        @else
                                                            <div class="badge badge-ghost gap-2">
                                                                No asignado
                                                            </div>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- Paginación --}}
                            <div class="mt-4">
                                {{ $permissions->links() }}
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <svg xmlns="http://www.w3.org/2000/svg" class="stroke-current flex-shrink-0 h-6 w-6"
                                    fill="none" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                </svg>
                                <span>No se encontraron permisos con los filtros aplicados</span>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal para crear nuevo rol --}}
    @if ($showCreateRoleModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <!-- Fondo oscuro -->
                <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" wire:click="closeCreateRoleModal"></div>

                <!-- Modal -->
                <div class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">
                                    Crear Nuevo Rol
                                </h3>
                                <div class="mt-4 space-y-4">
                                    <div class="form-control">
                                        <label class="label">
                                            <span class="label-text font-semibold">Nombre del Rol</span>
                                        </label>
                                        <input
                                            type="text"
                                            wire:model="newRoleName"
                                            placeholder="Ej: Administrador, Editor, Revisor..."
                                            wire:keydown.enter="createNewRole"
                                            class="input input-bordered w-full"
                                            required
                                        />
                                    </div>

                                    <div class="form-control">
                                        <label class="label">
                                            <span class="label-text font-semibold">Descripción (Opcional)</span>
                                        </label>
                                        <textarea
                                            wire:model="newRoleDescription"
                                            placeholder="Describe el propósito de este rol..."
                                            class="textarea textarea-bordered w-full h-24"
                                        ></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                        <button
                            wire:click="createNewRole"
                            wire:loading.attr="disabled"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
                        >
                            <span wire:loading.remove wire:target="createNewRole">Crear Rol</span>
                            <span wire:loading wire:target="createNewRole" class="flex items-center">
                                <span class="loading loading-spinner loading-xs mr-2"></span>
                                Creando...
                            </span>
                        </button>
                        <button
                            wire:click="closeCreateRoleModal"
                            wire:loading.attr="disabled"
                            class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-0 sm:w-auto sm:text-sm disabled:opacity-50"
                        >
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal para crear nuevo permiso --}}
    @if ($showCreatePermissionModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-end justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <!-- Fondo oscuro -->
                <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" wire:click="closeCreatePermissionModal"></div>

                <!-- Modal -->
                <div class="relative inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left flex-1">
                                <h3 class="text-lg leading-6 font-medium text-gray-900">
                                    Crear Nuevo Permiso
                                </h3>
                                <div class="mt-4 space-y-4">
                                    <div class="form-control">
                                        <label class="label">
                                            <span class="label-text font-semibold">Nombre del Permiso</span>
                                        </label>
                                        <input
                                            type="text"
                                            wire:model="newPermissionName"
                                            placeholder="Ej: crear usuarios, editar roles..."
                                            wire:keydown.enter="createNewPermission"
                                            class="input input-bordered w-full"
                                            required
                                        />
                                    </div>

                                    <div class="form-control">
                                        <label class="label">
                                            <span class="label-text font-semibold">Título del Permiso</span>
                                        </label>
                                        <input
                                            type="text"
                                            wire:model="newPermissionTitle"
                                            placeholder="Ej: Crear Usuarios, Editar Roles..."
                                            class="input input-bordered w-full"
                                            required
                                        />
                                    </div>

                                    <div class="form-control">
                                        <label class="label">
                                            <span class="label-text font-semibold">Categoría (Opcional)</span>
                                        </label>
                                        <input
                                            type="text"
                                            wire:model="newPermissionCategory"
                                            placeholder="Ej: Usuarios, Roles, Reportes..."
                                            class="input input-bordered w-full"
                                        />
                                    </div>

                                    <div class="form-control">
                                        <label class="label">
                                            <span class="label-text font-semibold">Descripción (Opcional)</span>
                                        </label>
                                        <textarea
                                            wire:model="newPermissionDescription"
                                            placeholder="Describe el propósito de este permiso..."
                                            class="textarea textarea-bordered w-full h-24"
                                        ></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse gap-2">
                        <button
                            wire:click="createNewPermission"
                            wire:loading.attr="disabled"
                            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
                        >
                            <span wire:loading.remove wire:target="createNewPermission">Crear Permiso</span>
                            <span wire:loading wire:target="createNewPermission" class="flex items-center">
                                <span class="loading loading-spinner loading-xs mr-2"></span>
                                Creando...
                            </span>
                        </button>
                        <button
                            wire:click="closeCreatePermissionModal"
                            wire:loading.attr="disabled"
                            class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-0 sm:w-auto sm:text-sm disabled:opacity-50"
                        >
                            Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
