<?php

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

new class extends Component
{

    public $name;
    public $permissions = [];
    public $allPermissions = [];

    public function mount()
    {
        $this->allPermissions = Permission::all();
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|unique:roles,name'
        ]);

        $role = Role::create([
            'name' => $this->name
        ]);

        $role->syncPermissions($this->permissions);

        return redirect('/role');
    }
};
?>

<div class="p-6 max-w-2xl">

    <h2 class="text-xl font-bold mb-4">Create Role</h2>

    <form wire:submit.prevent="save" class="space-y-4">

        <div>
            <label class="block mb-1">Role Name</label>
            <input type="text" wire:model="name"
                   class="w-full border p-2 rounded">
        </div>

        <div>
            <label class="block mb-2">Permissions</label>

            <div class="grid grid-cols-2 gap-2">
                @foreach($allPermissions as $permission)
                    <label class="flex items-center gap-2">
                        <input type="checkbox"
                               value="{{ $permission->name }}"
                               wire:model="permissions">
                        {{ $permission->name }}
                    </label>
                @endforeach
            </div>
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Save
        </button>

    </form>

</div>
