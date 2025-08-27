<div wire:poll.1000ms class="p-4 bg-white shadow rounded-lg text-center">
    <h1 class="text-lg font-bold">🕒 Livewire Clock (running in server)</h1>
    <div class="text-2xl mt-2">
        {{ now()->format('H:i:s') }}
    </div>
</div>
