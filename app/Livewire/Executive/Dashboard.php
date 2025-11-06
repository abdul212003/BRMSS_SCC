<?php

namespace App\Livewire\Executive;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public function render()
    {
        if(Auth::user()->role == 'executive')
        {
            return view('livewire.executive.dashboard')->layout('layouts.admin');
        }
        else
        {
            abort(403);
        }
    }
}
