<?php

use Livewire\Component;
use App\Models\Leave;

new class extends Component
{
    public $type;
    public $start_date;
    public $end_date;
    public $reason;

    public function save()
    {
        $this->validate([
            'type' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        Leave::create([
            'employee_id' => auth()->user()->employee->id,
            'type' => $this->type,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'reason' => $this->reason,
        ]);

        session()->flash('message', 'Leave request submitted!');

        return redirect()->route('leave.index');
    }
};
?>

<div class="p-6 max-w-xl">

    <h2 class="text-xl font-bold mb-4">Request Leave</h2>

    <form wire:submit.prevent="save">

        <input type="text" wire:model="type"
            placeholder="Type (Sick, Vacation)"
            class="w-full border p-2 mb-3 rounded">

        <input type="date" wire:model="start_date"
            class="w-full border p-2 mb-3 rounded">

        <input type="date" wire:model="end_date"
            class="w-full border p-2 mb-3 rounded">

        <textarea wire:model="reason"
            placeholder="Reason"
            class="w-full border p-2 mb-3 rounded"></textarea>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Submit
        </button>

    </form>

</div>
