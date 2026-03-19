<?php

use Livewire\Component;
use Spatie\Permission\Models\Permission;

new class extends Component
{
    public $name;

    public function save()
    {
        abort_unless(auth()->user()->can('role.create'), 403);

        $this->validate([
            'name' => 'required|unique:permissions,name'
        ]);

        Permission::create([
            'name' => $this->name
        ]);

        return redirect()->route('permission.index');
    }
};
?>

<div class="p-6 max-w-xl">

    <h2 class="text-xl font-bold mb-4">Create Permission</h2>

    <form wire:submit.prevent="save">

        <div class="mb-3">
            <label>Name</label>
            <input type="text" wire:model="name"
                class="w-full border p-2 rounded">
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">
            Save
        </button>

    </form>

</div>
