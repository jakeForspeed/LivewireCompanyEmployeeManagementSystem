<?php

use Livewire\Component;
use App\Models\Attendance;

new class extends Component
{
    public $attendance;
    public $employee;
    public $serverTime; // ✅ new

    public function mount()
    {
        $this->employee = auth()->user()->employee;

        $this->attendance = Attendance::firstOrCreate(
            [
                'employee_id' => $this->employee->id,
                'date' => today()
            ]
        );

        // ✅ Get server time (ISO format for JS)
        $this->serverTime = now()->toISOString();
    }

    public function refreshServerTime()
    {
        // ✅ re-sync time
        $this->serverTime = now()->toISOString();
    }

    public function timeIn()
    {
        if ($this->attendance->time_in) {
            session()->flash('error', 'Already timed in.');
            return;
        }

        $this->attendance->update([
            'time_in' => now()->format('H:i:s')
        ]);

        $this->refreshServerTime(); // optional sync

        session()->flash('message', 'Time In successful!');
    }

    public function timeOut()
    {
        if (!$this->attendance->time_in) {
            session()->flash('error', 'You must time in first.');
            return;
        }

        if ($this->attendance->time_out) {
            session()->flash('error', 'Already timed out.');
            return;
        }

        $this->attendance->update([
            'time_out' => now()->format('H:i:s')
        ]);

        $this->refreshServerTime(); // optional sync

        session()->flash('message', 'Time Out successful!');
    }
};
?>



<div class="p-6 max-w-xl mx-auto">

    <h2 class="text-2xl font-bold mb-4">Attendance Today</h2>

    @if(session('message'))
        <div class="bg-green-200 p-2 mb-3 rounded">
            {{ session('message') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-200 p-2 mb-3 rounded">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-xl p-6 text-center">

        <!-- ✅ SERVER-SYNCED CLOCK -->
        <div
            x-data="{
                time: new Date(@js($serverTime)),
                formatted: '',

                start() {
                    this.update();

                    // tick every second
                    setInterval(() => {
                        this.time.setSeconds(this.time.getSeconds() + 1);
                        this.update();
                    }, 1000);

                    // ✅ re-sync with server every 60 seconds
                    setInterval(() => {
                        $wire.refreshServerTime().then(() => {
                            this.time = new Date(@js($serverTime));
                        });
                    }, 60000);
                },

                update() {
                    const d = this.time;

                    const month = d.toLocaleString('en-US', { month: 'long' });
                    const day = String(d.getDate()).padStart(2, '0');
                    const year = d.getFullYear();

                    const hours = String(d.getHours()).padStart(2, '0');
                    const minutes = String(d.getMinutes()).padStart(2, '0');
                    const seconds = String(d.getSeconds()).padStart(2, '0');

                    this.formatted = `${month} ${day}, ${year} ${hours}:${minutes}:${seconds}`;
                }
            }"
            x-init="start()"
            class="text-4xl mb-4 font-semibold text-blue-600"
        >
            <span x-text="formatted"></span>
        </div>

        <!-- Attendance -->
        <div class="space-y-2 text-sm mb-4">
            <p><strong>Time In:</strong> {{ $attendance->time_in ?? '-' }}</p>
            <p><strong>Time Out:</strong> {{ $attendance->time_out ?? '-' }}</p>
        </div>

        <!-- Buttons -->
        <div class="flex gap-3 justify-center">

            <button wire:click="timeIn"
                class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                Time In
            </button>

            <button wire:click="timeOut"
                class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Time Out
            </button>

        </div>

    </div>

</div>
