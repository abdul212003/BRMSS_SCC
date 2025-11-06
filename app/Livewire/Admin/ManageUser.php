<?php

namespace App\Livewire\Admin;
use DB;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;


class ManageUser extends Component
{

    public $department;
    public $user_id;
    public $role;
    public $name;

    public function render()
    {
        if (Auth::user()->role == 'admin')
        {
             $getUser = User::all();
             return view('livewire.admin.manage-user', compact('getUser')) ->layout('layouts.admin');
        }
        else
        {
            abort(403);
        }
    }

    public function edit($user_id)
    {
        $getEdit = User::find($user_id);
        $this->user_id = $getEdit->id;
        $this->name = $getEdit->name;
        $this->department = $getEdit->department;
        $this->role = $getEdit->role;

    }

    public function save()
    {
        User::updateorcreate(['id'=>$this->user_id],['role'=>$this->role]);
        
    }

    public function delete($id)
    {
       User::findOrFail($id)->delete(); 
    }

    public function clear()
    {
        $this->user_id = '';
        $this->name = '';
        $this->department = '';
        $this->role = '';
    }

    // public function confirmDelete($user_id)
    // {
    //     $user = User::find($user_id);
        
    //     if ($user) {
    //         $this->deleteUserId = $user->id;
    //         $this->deleteUserName = $user->name;
    //         $this->showDeleteModal = true;
    //     }
    // }

    // public function deleteUser()
    // {
    //     if ($this->deleteUserId) {
    //         $user = User::find($this->deleteUserId);
            
    //         // Prevent admin from deleting themselves
    //         if ($user && $user->id !== Auth::id()) {
    //             $user->delete();
    //             session()->flash('message', 'User deleted successfully.');
    //         } else {
    //             session()->flash('error', 'You cannot delete your own account.');
    //         }
            
    //         $this->closeDeleteModal();
    //         $this->emit('refreshUsers');
    //     }
    // }

    // public function closeDeleteModal()
    // {
    //     $this->showDeleteModal = false;
    //     $this->deleteUserId = null;
    //     $this->deleteUserName = null;
    // }
 
}


