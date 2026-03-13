<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;
use Mary\Traits\Toast;

class Users extends Component
{
    use Toast;

    /** @var \Illuminate\Support\Collection<int, \App\Models\User> */
    public $users;
    public string $search = '';
    public bool $showModal = false;

    // Form fields
    public ?int $id = null;
    public ?string $name = null;
    public ?string $email = null;
    public ?string $role = null;

    public function mount()
    {
        $this->loadUsers();
    }

    public function loadUsers()
    {
        $this->users = User::where('name', 'like', '%' . $this->search . '%')
            ->orWhere('email', 'like', '%' . $this->search . '%')
            ->get();
    }

    public function updatedSearch()
    {
        $this->loadUsers();
    }

    public function edit(User $user)
    {
        $this->id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->showModal = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $this->id,
            'role' => 'required|in:admin,member',
        ]);

        $user = User::find($this->id);
        $user->update([
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ]);

        $this->success('User updated successfully.');
        $this->showModal = false;
        $this->loadUsers();
    }

    public function render()
    {
        $headers = [
            ['key' => 'id', 'label' => '#', 'class' => 'w-1'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'role', 'label' => 'Role'],
        ];

        return view('livewire.admin.users', [
            'headers' => $headers,
            'roles' => [
                ['id' => 'admin', 'name' => 'Admin'],
                ['id' => 'member', 'name' => 'Member'],
            ]
        ]);
    }
}
