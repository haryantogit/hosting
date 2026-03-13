<div>
    <!-- HEADER -->
    <x-mary-header title="Manage Products" subtitle="Configure hosting plans and other services." separator
        progress-indicator>
        <x-slot:actions>
            <x-mary-input placeholder="Search..." wire:model.live="search" icon="o-magnifying-glass" clearable />
            <x-mary-button label="Add Product" icon="o-plus" class="btn-primary" wire:click="create" />
        </x-slot:actions>
    </x-mary-header>

    <!-- TABLE -->
    <x-mary-card shadow class="bg-base-100">
        <x-mary-table :headers="$headers" :rows="$products" with-pagination>
            @scope('cell_price', $product)
            ${{ number_format($product?->price, 2) }}
            @endscope

            @scope('cell_is_active', $product)
            <x-mary-badge :value="$product?->is_active ? 'Active' : 'Inactive'" :class="$product?->is_active ? 'badge-success' : 'badge-error'" />
            @endscope

            @scope('actions', $product)
            <div class="flex gap-2">
                <x-mary-button icon="o-pencil" class="btn-ghost btn-sm" wire:click="edit({{ $product?->id }})" />
                <x-mary-button icon="o-trash" class="btn-ghost btn-sm text-error"
                    wire:click="delete({{ $product?->id }})" wire:confirm="Are you sure?" />
            </div>
            @endscope
        </x-mary-table>
    </x-mary-card>

    <!-- MODAL -->
    <x-mary-modal wire:model="showModal" title="{{ $id ? 'Edit Product' : 'Add New Product' }}" separator>
        <div class="grid gap-5">
            <x-mary-input label="Name" wire:model="name" />
            <x-mary-input label="Slug" wire:model="slug" />
            <x-mary-input label="Price" wire:model="price" type="number" step="0.01" />
            <x-mary-input label="Description" wire:model="description" />

            <x-mary-header title="Features" subtitle="List the features for this plan." size="text-sm" separator />
            @foreach($features as $index => $feature)
                <div class="flex gap-2 mb-2">
                    <x-mary-input wire:model="features.{{ $index }}" placeholder="Feature name" class="flex-1" />
                    <x-mary-button icon="o-trash" class="btn-ghost btn-sm text-error"
                        wire:click="removeFeature({{ $index }})" />
                </div>
            @endforeach
            <x-mary-button label="Add Feature" icon="o-plus" class="btn-sm" wire:click="addFeature" />

            <x-mary-checkbox label="Active" wire:model="is_active" />
        </div>

        <x-slot:actions>
            <x-mary-button label="Cancel" @click="$wire.showModal = false" />
            <x-mary-button label="Save" class="btn-primary" wire:click="save" spinner="save" />
        </x-slot:actions>
    </x-mary-modal>
</div>