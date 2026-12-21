<?php

namespace App\Livewire\Auth;

use App\Enums\UserRole;
use App\Enums\UserRoleEnum;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Register extends Component
{
    public string $name = '';
    public string $email = '';
    public string $whatsapp_number = '';
    public string $password = '';
    public string $password_confirmation = '';

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'whatsapp_number' => ['required', 'regex:/^(07\d{8}|947\d{8})$/'],
            'password' => 'required|min:6|confirmed',
        ];
    }

    protected array $messages = [
        'whatsapp_number.regex' => 'Enter a valid Sri Lankan WhatsApp number (e.g. 0771234567).',
    ];

    public function register()
    {
        $this->validate();

        $user = User::create([
            'first_name' => $this->name,
            'last_name' => $this->name,
            'email' => $this->email,
            'whatsapp_number' => $this->whatsapp_number,
            'password' => Hash::make($this->password),
            'role' => UserRoleEnum::USER->value,
            'credits' => (int) Setting::get('welcome_free_credits', 0),
            'is_banned' => false,
        ]);

        Auth::login($user);
        session()->flash('success', 'Your account has been created.');

        return redirect()->route('login');
    }

    public function render()
    {
        return view('livewire.auth.register');
    }
}
