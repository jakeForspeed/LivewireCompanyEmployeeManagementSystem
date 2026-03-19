<?php

use Livewire\Component;
use Spatie\Permission\Models\Permission;

new class extends Component
{
    public $permission;
    public $name;

    public function mount($id)
    {
        abort_unless(auth()->user()->can('role.edit'), 403);

        $this->permission = Permission::findOrFail($id);
        $this->name = $this->permission->name;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|unique:permissions,name,' . $this->permission->id
        ]);

        $this->permission->update([
            'name' => $this->name
        ]);

        return redirect()->route('permission.index');
    }
};
?>

<div class="p-6 max-w-xl">

    <h2 class="text-xl font-bold mb-4">Edit Permission</h2>

    <form wire:submit.prevent="update">

        <div class="mb-3">
            <label>Name</label>
            <input type="text" wire:model="name"
                class="w-full border p-2 rounded">
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Update
        </button>

    </form>

</div>
