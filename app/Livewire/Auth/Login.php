<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

class Login extends Component
{
  public $email;
  public $password;
  public $rememberMe;

  #[Layout('layouts.auth', ['title' => 'Login'])]
  public function render()
  {
    return view('livewire.auth.login');
  }

  public function login()
  {
    $validated = $this->validate([
      'email' => 'required|email|exists:users',
      'password' => 'required',
    ], [
      'email.exists' => 'The provided credentials are incorrect.',
    ]);

    if (!Auth::attempt($validated, $this->rememberMe)) {
      throw ValidationException::withMessages([
        'email' => ['The provided credentials are incorrect.'],
      ]);
    }

    session()->regenerate();

    return redirect()->intended('/');
  }
}
