<div>
    <!-- HEADER -->
    <x-mary-header title="Manage Servers" subtitle="Configure and monitor your aaPanel instances." separator
        progress-indicator>
        <x-slot:actions>
            <x-mary-input placeholder="Search..." wire:model.live="search" icon="o-magnifying-glass" clearable />
            <x-mary-button label="Add Server" icon="o-plus" class="btn-primary" wire:click="create" />
        </x-slot:actions>
    </x-mary-header>

    <!-- TABLE -->
    <x-mary-card shadow class="bg-base-100">
        <x-mary-table :headers="$headers" :rows="$servers" with-pagination>
            @scope('cell_is_active', $server)
            <x-mary-badge :value="$server?->is_active ? 'Active' : 'Inactive'" :class="$server?->is_active ? 'badge-success' : 'badge-error'" />
            @endscope

            @scope('actions', $server)
            <div class="flex gap-2">
                <x-mary-button icon="o-check-badge" class="btn-ghost btn-sm text-info" tooltip="Check Connection"
                    wire:click="checkConnection({{ $server?->id }})" spinner />
                <x-mary-button icon="o-pencil" class="btn-ghost btn-sm" wire:click="edit({{ $server?->id }})" />
                <x-mary-button icon="o-trash" class="btn-ghost btn-sm text-error" wire:click="delete({{ $server?->id }})"
                    wire:confirm="Are you sure?" />
            </div>
            @endscope
        </x-mary-table>
    </x-mary-card>

    <!-- MODAL -->
    <x-mary-modal wire:model="showModal" title="{{ $id ? 'Edit Server' : 'Add New Server' }}" separator>
        <div class="grid gap-5">
            <x-mary-input label="Server Name" wire:model="name" placeholder="My Main Server" />
            <x-mary-input label="Panel URL" wire:model="panel_url" placeholder="http://1.2.3.4:8888" />
            <x-mary-input label="API Key" wire:model="api_key" placeholder="Get this from aaPanel settings"
                type="password" />
            <x-mary-checkbox label="Active" wire:model="is_active" />
        </div>

        <x-slot:actions>
            <x-mary-button label="Cancel" @click="$wire.showModal = false" />
            <x-mary-button label="Save" class="btn-primary" wire:click="save" spinner="save" />
        </x-slot:actions>
    </x-mary-modal>
</div>