<div class="gap-2 grid">
    <div class="flex">
        <input wire:model.live="sheets_id" type="text" placeholder="Sheets id:" class="w-full h-10 p-1 border border-border rounded-md bg-content-1">
        <button wire:click="fetch_sheets" class="p-2 border border-success rounded-md ml-2 bg-success-content font-semibold">Fetch</button>
    </div>
    <div class="">
        <button wire:click="sendTestEmail" class="p-2 bg-primary/20 border border-primary rounded-md hover:bg-primary/70">Send test email</button>
        <button wire:click="sendInfoEmail" class="p-2 bg-error/20 border border-error rounded-md hover:bg-error/70">Send info email (for real)</button>
    </div>
    <div class="mt-2">
        Total entities: {{$entities_count}}
    </div>
</div>