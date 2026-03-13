<div>
    <!-- HEADER -->
    <x-mary-header title="Manage Users" subtitle="Manage your application users and their roles." separator
        progress-indicator>
        <x-slot:actions>
            <x-mary-input placeholder="Search..." wire:model.live="search" icon="o-magnifying-glass" clearable />
        </x-slot:actions>
    </x-mary-header>

    <!-- TABLE -->
    <x-mary-card shadow class="bg-base-100">
        <x-mary-table :headers="$headers" :rows="$users" with-pagination>
            @scope('cell_role', $user)
            <x-mary-badge :value="$user?->role" :class="$user?->role === 'admin' ? 'badge-error' : 'badge-success'" />
            @endscope

            @scope('actions', $user)
            <x-mary-button icon="o-pencil" class="btn-ghost btn-sm" wire:click="edit({{ $user?->id }})" />
            @endscope
        </x-mary-table>
    </x-mary-card>

    <!-- MODAL -->
    <x-mary-modal wire:model="showModal" title="Edit User" separator>
        <div class="grid gap-5">
            <x-mary-input label="Name" wire:model="name" />
            <x-mary-input label="Email" wire:model="email" />
            <x-mary-select label="Role" wire:model="role" :options="$roles" />
        </div>

        <x-slot:actions>
            <x-mary-button label="Cancel" @click="$wire.showModal = false" />
            <x-mary-button label="Save" class="btn-primary" wire:click="save" spinner="save" />
        </x-slot:actions>
    </x-mary-modal>
</div>