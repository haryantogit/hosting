<div>
    <!-- HEADER -->
    <x-mary-header title="Manage Menus" subtitle="Configure your website's navigation." separator progress-indicator>
        <x-slot:actions>
            <x-mary-input placeholder="Search..." wire:model.live="search" icon="o-magnifying-glass" clearable />
            <x-mary-button label="Add Menu" icon="o-plus" class="btn-primary" wire:click="create" />
        </x-slot:actions>
    </x-mary-header>

    <!-- TABLE -->
    <x-mary-card shadow class="bg-base-100">
        <x-mary-table :headers="$headers" :rows="$menus" with-pagination>
            @scope('cell_parent_name', $menu)
            {{ $menu->parent?->name ?? 'Root' }}
            @endscope

            @scope('actions', $menu)
            <div class="flex gap-2">
                <x-mary-button icon="o-pencil" class="btn-ghost btn-sm" wire:click="edit({{ $menu?->id }})" />
                <x-mary-button icon="o-trash" class="btn-ghost btn-sm text-error" wire:click="delete({{ $menu?->id }})"
                    wire:confirm="Are you sure?" />
            </div>
            @endscope
        </x-mary-table>
    </x-mary-card>

    <!-- MODAL -->
    <x-mary-modal wire:model="showModal" title="{{ $id ? 'Edit Menu' : 'Add New Menu' }}" separator>
        <div class="grid gap-5">
            <x-mary-input label="Name" wire:model="name" />
            <x-mary-input label="URL" wire:model="url" />
            <x-mary-select label="Parent Menu" wire:model="parent_id" :options="$parents" placeholder="Root" />
            <x-mary-input label="Order" wire:model="order" type="number" />
        </div>

        <x-slot:actions>
            <x-mary-button label="Cancel" @click="$wire.showModal = false" />
            <x-mary-button label="Save" class="btn-primary" wire:click="save" spinner="save" />
        </x-slot:actions>
    </x-mary-modal>
</div>