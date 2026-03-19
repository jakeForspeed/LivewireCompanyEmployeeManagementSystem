<?php

use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Permission;

new class extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    // 🔍 Search
    public $search = '';

    // 🔃 Sorting
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    public function mount()
    {
        abort_unless(auth()->user()->can('role.view'), 403);
    }

    // 🔄 Reset page when searching
    public function updatedSearch()
    {
        $this->resetPage();
    }

    // 🔃 Sort
    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }

        $this->sortField = $field;
    }

    public function delete($id)
    {
        Permission::findOrFail($id)->delete();

        session()->flash('message', 'Permission deleted successfully.');
    }

    // ✅ Computed permissions
    public function getPermissionsProperty()
    {
        $query = Permission::query();

        // 🔍 Search
        if ($this->search) {
            $query->where('name', 'like', "%{$this->search}%");
        }

        // 🔃 Sorting
        $query->orderBy($this->sortField, $this->sortDirection);

        return $query->paginate(10);
    }
};
?>

<div class="p-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-xl font-bold">Permissions</h2>

        @role('Admin')
        <a href="{{ route('permission.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded">
            + Create
        </a>
        @endrole
    </div>

    <!-- FLASH MESSAGE -->
    @if(session('message'))
        <div class="bg-green-200 p-2 mb-3 rounded">
            {{ session('message') }}
        </div>
    @endif

    <!-- SEARCH -->
    <div class="mb-4">
        <input type="text"
               wire:model.live="search"
               placeholder="Search permission..."
               class="border rounded px-3 py-2 w-full md:w-1/3">
    </div>

    <!-- TABLE -->
    <table class="w-full border">

        <thead>
            <tr class="bg-gray-100">
                <th class="p-2 border">#</th>

                <!-- SORT NAME -->
                <th class="p-2 border cursor-pointer"
                    wire:click="sortBy('name')">
                    Name
                    @if($sortField === 'name')
                        {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                    @endif
                </th>

                <!-- SORT DATE -->
                <th class="p-2 border cursor-pointer"
                    wire:click="sortBy('created_at')">
                    Date
                    @if($sortField === 'created_at')
                        {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                    @endif
                </th>

                <th class="p-2 border">Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($this->permissions as $permission)
            <tr>
                <td class="p-2 border">
                    {{ $loop->iteration }}
                </td>

                <td class="p-2 border">
                    {{ $permission->name }}
                </td>

                <td class="p-2 border">
                    {{ $permission->created_at->format('Y-m-d') }}
                </td>

                <td class="p-2 border flex gap-2">

                    @can('role.edit')
                    <a href="{{ route('permission.edit', $permission->id) }}"
                       class="bg-yellow-500 text-white px-2 py-1 rounded">
                        Edit
                    </a>
                    @endcan

                    @can('role.delete')
                    <button wire:click="delete({{ $permission->id }})"
                        class="bg-red-600 text-white px-2 py-1 rounded">
                        Delete
                    </button>
                    @endcan

                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center p-4 text-gray-500">
                    No permissions found.
                </td>
            </tr>
            @endforelse

        </tbody>

    </table>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $this->permissions->links() }}
    </div>

</div>
