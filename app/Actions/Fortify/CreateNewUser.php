<?php

namespace App\Actions\Fortify;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users',
                // Only allow @southernchristiancollege.edu.ph emails
            'regex:/^[A-Za-z0-9._%+-]+@southernchristiancollege\.edu\.ph$/i',],
            'department' => ['required', 'string', 'max:255'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ],[
            // Custom validation message
            'email.regex' => 'Only @southernchristiancollege.edu.ph emails are allowed.',
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'department' => $input['department'],
            'password' => Hash::make($input['password']),
        ]);
    }
}
