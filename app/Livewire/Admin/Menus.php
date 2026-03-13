<?php

namespace App\Livewire\Admin;

use App\Models\Menu;
use Livewire\Component;
use Mary\Traits\Toast;

class Menus extends Component
{
    use Toast;

    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Menu> */
    public $menus;
    public string $search = '';
    public bool $showModal = false;

    // Form fields
    public ?int $id = null;
    public ?string $name = null;
    public ?string $url = null;
    public ?int $parent_id = null;
    public int $order = 0;

    public function mount()
    {
        $this->loadMenus();
    }

    public function loadMenus()
    {
        $this->menus = Menu::where('name', 'like', '%' . $this->search . '%')
            ->orderBy('order')
            ->get();
    }

    public function updatedSearch()
    {
        $this->loadMenus();
    }

    public function create()
    {
        $this->reset(['id', 'name', 'url', 'parent_id', 'order']);
        $this->showModal = true;
    }

    public function edit(Menu $menu)
    {
        $this->id = $menu->id;
        $this->name = $menu->name;
        $this->url = $menu->url;
        $this->parent_id = $menu->parent_id;
        $this->order = $menu->order;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required',
            'url' => 'required',
            'order' => 'integer',
        ]);

        Menu::updateOrCreate(['id' => $this->id], [
            'name' => $this->name,
            'url' => $this->url,
            'parent_id' => $this->parent_id ?: null,
            'order' => $this->order,
        ]);

        $this->success('Menu saved.');
        $this->showModal = false;
        $this->loadMenus();
    }

    public function delete(Menu $menu)
    {
        $menu->delete();
        $this->success('Menu deleted.');
        $this->loadMenus();
    }

    public function render()
    {
        $headers = [
            ['key' => 'order', 'label' => 'Order', 'class' => 'w-1'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'url', 'label' => 'URL'],
            ['key' => 'parent_name', 'label' => 'Parent'],
        ];

        return view('livewire.admin.menus', [
            'headers' => $headers,
            'parents' => Menu::query()
                ->when($this->id, fn($q) => $q->where('id', '!=', $this->id))
                ->whereNull('parent_id')
                ->get()
        ]);
    }
}
