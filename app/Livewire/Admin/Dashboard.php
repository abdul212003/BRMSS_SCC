<?php

namespace App\Livewire\Admin;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use App\Models\User;
use App\Models\BudgetRequestModel;

class Dashboard extends Component
{
    public function render()
    {
        if(Auth::user()->role == 'admin')
        {
            $getUser = User::where('role','user')->count();
            $getBudgetRequest = BudgetRequestModel::where('status','pending')->count();
        
             return view('livewire.admin.dashboard',compact('getUser','getBudgetRequest'))->layout('layouts.admin');
        }
        else
        {
            abort(403);
        }

    }
}


 