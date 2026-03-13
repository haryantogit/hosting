<?php

namespace App\Livewire\Admin;

use App\Models\Server;
use App\Services\PanelService;
use Livewire\Component;
use Mary\Traits\Toast;

class Servers extends Component
{
    use Toast;

    /** @var \Illuminate\Database\Eloquent\Collection<int, \App\Models\Server> */
    public $servers;
    public string $search = '';
    public bool $showModal = false;

    // Form fields
    public ?int $id = null;
    public ?string $name = null;
    public ?string $panel_url = null;
    public ?string $api_key = null;
    public bool $is_active = true;

    public function mount()
    {
        $this->loadServers();
    }

    public function loadServers()
    {
        $this->servers = Server::where('name', 'like', '%' . $this->search . '%')->get();
    }

    public function updatedSearch()
    {
        $this->loadServers();
    }

    public function create()
    {
        $this->reset(['id', 'name', 'panel_url', 'api_key', 'is_active']);
        $this->showModal = true;
    }

    public function edit(Server $server)
    {
        $this->id = $server->id;
        $this->name = $server->name;
        $this->panel_url = $server->panel_url;
        $this->api_key = $server->api_key;
        $this->is_active = $server->is_active;
        $this->showModal = true;
    }

    public function save()
    {
        $data = $this->validate([
            'name' => 'required',
            'panel_url' => 'required|url',
            'api_key' => 'required',
            'is_active' => 'boolean',
        ]);

        Server::updateOrCreate(['id' => $this->id], $data);

        $this->success('Server saved successfully.');
        $this->showModal = false;
        $this->loadServers();
    }

    public function delete(Server $server)
    {
        $server->delete();
        $this->success('Server deleted.');
        $this->loadServers();
    }

    public function checkConnection(Server $server)
    {
        $service = new PanelService($server);
        $result = $service->getStatus();

        if (is_array($result) && isset($result['status']) && $result['status'] === true) {
            $this->success('Successfully connected to aaPanel!');
        } else {
            $this->error('Connection failed. Check URL and API Key.');
        }
    }

    public function render()
    {
        $headers = [
            ['key' => 'id', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'panel_url', 'label' => 'Panel URL'],
            ['key' => 'is_active', 'label' => 'Status'],
        ];

        return view('livewire.admin.servers', [
            'headers' => $headers
        ]);
    }
}
