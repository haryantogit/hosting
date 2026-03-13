<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use Livewire\Component;
use Mary\Traits\Toast;

class Products extends Component
{
    use Toast;

    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Product> */
    public $products;
    public string $search = '';
    public bool $showModal = false;

    // Form fields
    public ?int $id = null;
    public ?string $name = null;
    public ?string $slug = null;
    public $price;
    public ?string $description = null;
    public array $features = []; // This should be a list of strings
    public bool $is_active = true;

    public function mount()
    {
        $this->loadProducts();
    }

    public function loadProducts()
    {
        $this->products = Product::where('name', 'like', '%' . $this->search . '%')->get();
    }

    public function updatedSearch()
    {
        $this->loadProducts();
    }

    public function create()
    {
        $this->reset(['id', 'name', 'slug', 'price', 'description', 'features', 'is_active']);
        $this->features = [];
        $this->showModal = true;
    }

    public function edit(Product $product)
    {
        $this->id = $product->id;
        $this->name = $product->name;
        $this->slug = $product->slug;
        $this->price = $product->price;
        $this->description = $product->description;
        $this->features = is_array($product->features) ? $product->features : json_decode($product->features, true) ?? [];
        $this->is_active = $product->is_active;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required',
            'slug' => 'required|unique:products,slug,' . $this->id,
            'price' => 'required|numeric',
            'description' => 'required',
            'is_active' => 'boolean',
        ]);

        Product::updateOrCreate(['id' => $this->id], [
            'name' => $this->name,
            'slug' => $this->slug,
            'price' => $this->price,
            'description' => $this->description,
            'features' => $this->features,
            'is_active' => $this->is_active,
        ]);

        $this->success('Product saved.');
        $this->showModal = false;
        $this->loadProducts();
    }

    public function delete(Product $product)
    {
        $product->delete();
        $this->success('Product deleted.');
        $this->loadProducts();
    }

    public function addFeature()
    {
        $this->features[] = '';
    }

    public function removeFeature($index)
    {
        unset($this->features[$index]);
        $this->features = array_values($this->features);
    }

    public function render()
    {
        $headers = [
            ['key' => 'id', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'price', 'label' => 'Price'],
            ['key' => 'is_active', 'label' => 'Status'],
        ];

        return view('livewire.admin.products', [
            'headers' => $headers
        ]);
    }
}
