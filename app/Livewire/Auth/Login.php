<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Login extends Component
{
    public string $email = '';
    public string $password = '';
    public bool $remember = false;

    protected array $rules = [
        'email' => 'required|email',
        'password' => 'required',
    ];

    public function login()
    {
        $this->validate();

        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $this->addError('email', 'Invalid email or password.');
            $this->dispatch('toast', type: 'error', message: 'Invalid email or password.');
            return;
        }

        if (Auth::user()->is_banned) {
            Auth::logout();
            $this->addError('email', 'Your account has been banned.');
            $this->dispatch('toast', type: 'error', message: 'Your account has been banned.');
            return;
        }

        session()->regenerate();
        session()->flash('success', 'Welcome back!');

        return redirect()->route('home');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
