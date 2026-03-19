<?php

use Livewire\Component;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

new class extends Component
{
    public $role;
    public $name;
    public $permissions = [];
    public $allPermissions = [];

    public function mount($id)
    {
        // abort_unless(auth()->user()->hasRole('Admin'), 403);

        $this->role = Role::findOrFail($id);

        $this->name = $this->role->name;

        $this->permissions = $this->role
            ->permissions
            ->pluck('name')
            ->toArray();

        $this->allPermissions = Permission::all();
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|unique:roles,name,' . $this->role->id
        ]);

        $this->role->update([
            'name' => $this->name
        ]);

        $this->role->syncPermissions($this->permissions);

        return redirect('/role');
    }
};
?>

<div class="p-6 max-w-2xl">

    <h2 class="text-xl font-bold mb-4">Edit Role</h2>

    <form wire:submit.prevent="update" class="space-y-4">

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

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Update
        </button>

    </form>

</div>
