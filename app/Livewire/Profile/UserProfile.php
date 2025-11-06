<?php

namespace App\Livewire\Profile;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
use Livewire\WithFileUploads;
use Illuminate\Http\UploadedFile;

class UserProfile extends Component
{
    use WithFileUploads;

    public $state = [];
    public $photo;
    public $passwordState = [];

    public function mount()
    {
        $this->state = Auth::user()->withoutRelations()->toArray();
        $this->passwordState = [];
    }

    public function updateProfile()
    {
        $this->resetErrorBag();

        $rules = [
            'state.name' => ['required', 'string', 'max:255'],
            'state.email' => ['required', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
            'photo' => ['nullable', 'image', 'max:5024'], // 5MB Max
        ];

        $messages = [
            'state.name.required' => 'The name field is required.',
            'state.email.required' => 'The email field is required.',
            'state.email.unique' => 'This email is already taken.',
            'photo.image' => 'The photo must be an image.',
            'photo.max' => 'The photo may not be greater than 5MB.',
        ];

        $validator = Validator::make([
            'name' => $this->state['name'],
            'email' => $this->state['email'],
            'photo' => $this->photo,
        ], [
            'name' => $rules['state.name'],
            'email' => $rules['state.email'],
            'photo' => $rules['photo'],
        ], $messages);

        if ($validator->fails()) {
            throw ValidationException::withMessages($validator->errors()->toArray());
        }

        $user = Auth::user();
        
        // Update basic info
        $user->forceFill([
            'name' => $this->state['name'],
            'email' => $this->state['email'],
        ])->save();

        // Update photo if exists
        if ($this->photo) {
            $user->updateProfilePhoto($this->photo);
        }

        session()->flash('status', 'profile-information-updated');
        
        // Clear the photo after successful upload
        $this->photo = null;
        
        $this->dispatch('saved');
    }

    public function updatePassword()
    {
        $this->resetErrorBag();

        $rules = [
            'passwordState.current_password' => ['required', 'string', 'current_password:web'],
            'passwordState.password' => ['required', 'string', 'min:8', 'confirmed'],
        ];

        $messages = [
            'passwordState.current_password.required' => 'The current password is required.',
            'passwordState.current_password.current_password' => 'The provided password does not match your current password.',
            'passwordState.password.required' => 'The new password is required.',
            'passwordState.password.min' => 'The new password must be at least 8 characters.',
            'passwordState.password.confirmed' => 'The new password confirmation does not match.',
        ];

        $validator = Validator::make($this->passwordState, $rules, $messages);

        if ($validator->fails()) {
            throw ValidationException::withMessages($validator->errors()->toArray());
        }

        Auth::user()->update([
            'password' => Hash::make($this->passwordState['password']),
        ]);

        $this->passwordState = [];
        session()->flash('status', 'password-updated');
        $this->dispatch('saved');
    }

    public function deleteProfilePhoto()
    {
        Auth::user()->deleteProfilePhoto();

        session()->flash('status', 'profile-photo-deleted');
        $this->dispatch('photo-deleted');
    }

    // Real-time validation for photo
    public function updatedPhoto()
    {
        $this->validateOnly('photo', [
            'photo' => ['image', 'max:5024'],
        ]);
    }

    // Real-time validation for name
    public function updatedStateName()
    {
        $this->validateOnly('state.name', [
            'state.name' => ['required', 'string', 'max:255'],
        ]);
    }

    // Real-time validation for email
    public function updatedStateEmail()
    {
        $this->validateOnly('state.email', [
            'state.email' => ['required', 'email', 'max:255', 'unique:users,email,' . Auth::id()],
        ]);
    }

    // Clear photo when component is refreshed
    public function hydrate()
    {
        if ($this->photo && !$this->photo->getFilename()) {
            $this->photo = null;
        }
    }

    public function render()
    {
        if(Auth::user()->role == 'staff' || Auth::user()->role == 'dean' || Auth::user()->role == 'admin' || Auth::user()->role == 'executive')
        {
                return view('livewire.profile.user-profile')->layout('layouts.admin');
        }
        else
        {
            abort(403);
        }
    }
}