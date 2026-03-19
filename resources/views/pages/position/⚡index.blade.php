<?php

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Position;
use App\Models\Department;

new class extends Component
{
    use WithPagination;

    protected $paginationTheme = 'tailwind';

    // 🔍 Filters
    public $search = '';
    public $department = '';

    // 🔃 Sorting
    public $sortField = 'created_at';
    public $sortDirection = 'desc';

    // 🏢 Departments
    public $departments = [];

    public function mount()
    {
        $this->departments = Department::all();
    }

    // 🔄 Reset pagination on filter
    public function updatedSearch() { $this->resetPage(); }
    public function updatedDepartment() { $this->resetPage(); }

    // 🔃 Sort logic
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
        Position::findOrFail($id)->delete();
    }

    // ✅ Computed Positions
    public function getPositionsProperty()
    {
        $query = Position::with('department');

        // 🔍 Search (position name)
        if ($this->search) {
            $query->where('name', 'like', "%{$this->search}%");
        }

        // 🏢 Filter by department
        if ($this->department) {
            $query->where('department_id', $this->department);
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
        <h2 class="text-xl font-bold">Positions</h2>

        @role('Admin')
            <a href="/position/create"
               class="bg-blue-600 text-white px-4 py-2 rounded">
                Create Position
            </a>
        @endrole
    </div>

    <!-- FILTERS -->
    <div class="flex flex-col md:flex-row gap-3 mb-4">

        <!-- 🔍 Search -->
        <input type="text"
               wire:model.live="search"
               placeholder="Search position..."
               class="border rounded px-3 py-2 w-full md:w-1/3">

        <!-- 🏢 Department -->
        <select wire:model.live="department"
                class="border rounded px-3 py-2 w-full md:w-1/4">
            <option value="">All Departments</option>
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}">
                    {{ $dept->name }}
                </option>
            @endforeach
        </select>

    </div>

    <!-- TABLE -->
    <table class="w-full border">

        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">ID</th>

                <!-- SORT NAME -->
                <th class="p-2 border cursor-pointer"
                    wire:click="sortBy('name')">
                    Name
                    @if($sortField === 'name')
                        {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                    @endif
                </th>

                <th class="p-2 border">Department</th>

                <!-- SORT SALARY -->
                <th class="p-2 border cursor-pointer"
                    wire:click="sortBy('base_salary')">
                    Base Salary
                    @if($sortField === 'base_salary')
                        {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                    @endif
                </th>

                <th class="p-2 border">Actions</th>
            </tr>
        </thead>

        <tbody>

        @forelse($this->positions as $position)

            <tr>
                <td class="p-2 border">{{ $position->id }}</td>

                <td class="p-2 border">
                    {{ $position->name }}
                </td>

                <td class="p-2 border">
                    {{ $position->department?->name ?? '-' }}
                </td>

                <td class="p-2 border">
                    {{ $position->base_salary
                        ? number_format($position->base_salary, 2)
                        : '-' }}
                </td>

                <td class="p-2 border space-x-2">

                    @can('position.edit')
                        <a href="#"
                           class="text-blue-600">
                           Edit
                        </a>
                    @endcan

                    @can('position.delete')
                        <button
                            wire:click="delete({{ $position->id }})"
                            class="text-red-600">
                            Delete
                        </button>
                    @endcan

                </td>
            </tr>

        @empty
            <tr>
                <td colspan="5" class="text-center p-4 text-gray-500">
                    No positions found.
                </td>
            </tr>
        @endforelse

        </tbody>

    </table>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $this->positions->links() }}
    </div>

</div>
