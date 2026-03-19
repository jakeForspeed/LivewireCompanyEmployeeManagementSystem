<?php

use Livewire\Component;
use Spatie\Permission\Models\Role;

new class extends Component
{
    public $roles = [];

    public function mount()
    {
        $this->roles = Role::with('permissions')->latest()->get();
    }

    public function delete($id)
    {
        Role::findOrFail($id)->delete();

        $this->roles = Role::with('permissions')->latest()->get();
    }
};
?>

<div class="p-6">

    <div class="flex justify-between mb-4">
        <h2 class="text-xl font-bold">Roles</h2>

        <a href="/role/create"
           class="bg-blue-600 text-white px-4 py-2 rounded">
           Create Role
        </a>
    </div>

    <table class="w-full border">

        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">ID</th>
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Permission</th>
                <th class="p-2 border">Actions</th>
            </tr>
        </thead>

        <tbody>

        @foreach($roles as $role)
            <tr>
                <td class="p-2 border">{{ $role->id }}</td>

                <td class="p-2 border">{{ $role->name }}</td>

                <td class="p-2 border">
                    <div class="flex flex-wrap gap-1">
                        @foreach($role->permissions as $permission)
                            <span class="bg-gray-200 text-xs px-2 py-1 rounded">
                                {{ $permission->name }}
                            </span>
                        @endforeach
                    </div>
                </td>

                <td class="p-2 border space-x-2">
                    <a href="/role/edit/{{ $role->id }}"
                       class="text-blue-600">
                       Edit
                    </a>

                    <button
                        wire:click="delete({{ $role->id }})"
                        class="text-red-600">
                        Delete
                    </button>
                </td>
            </tr>
        @endforeach

        </tbody>

    </table>

</div>
