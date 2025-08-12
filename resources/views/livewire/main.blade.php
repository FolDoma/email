<div>
    <div class="flex">
        <input wire:model.live="sheets_id" type="text" placeholder="Sheets id:" class="w-full h-10 p-1 border border-border rounded-md bg-content-1">
        <button wire:click="fetch_sheets" class="p-2 border border-success rounded-md ml-2 bg-success-content font-semibold">Fetch</button>
    </div>
</div>