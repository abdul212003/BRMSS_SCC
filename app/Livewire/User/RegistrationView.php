<?php

namespace App\Livewire\User;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;


class RegistrationView extends Component
{
    public function render()
    {
        $user = Auth::user();

        return match ($user->role) {
            'user' => view('livewire.user.registration-view')->layout('layouts.new-user-reg'),
            default => abort(403),
        };
    }
}
