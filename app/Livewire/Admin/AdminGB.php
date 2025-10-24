<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use DB;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AdminGB extends Component
{
    public $role;
    public function render()
    {
        if (Auth::user()->role === 'admin')
        {  
            return view('livewire.admin.admin-g-b')->layout('layouts.admin');
        }
        else
         {
            abort(403);
        }
    }
}

