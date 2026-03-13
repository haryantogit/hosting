<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Mary\Traits\Toast;
use Livewire\Attributes\Layout;

#[Layout('components.layouts.empty')]
class Login extends Component
{
    use Toast;

    public $email = '';
    public $password = '';
    public $remember = false;

    public function login()
    {
        $credentials = $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $this->remember)) {
            request()->session()->regenerate();

            $this->success('Welcome back!');

            if (Auth::user()->role === 'admin') {
                return redirect()->intended('/dashboard');
            }

            return redirect()->intended('/dashboard');
        }

        $this->error('The provided credentials do not match our records.');
    }

    public function render()
    {
        return view('livewire.login');
    }
}
