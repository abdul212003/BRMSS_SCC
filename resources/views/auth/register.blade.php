<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <img src="{{ asset('img/SCC-LOGO.png') }}" alt="SCC Logo" class="w-45 h-48 mx-auto">
        </x-slot>

        <div style="text-align: center; margin-bottom: 20px;">
            <h5 style="font-size: 20px; font-family: Arial, sans-serif; font-weight: bold;">
                BUDGET REQUEST SYSTEM
            </h5>
        </div>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div>
                <x-label for="name" value="{{ __('Name') }}" />
                <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')"
                    required autofocus autocomplete="name" />
            </div>

            <div class="mt-4">
                <x-label for="email" value="{{ __('Email') }}" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                    required autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="department" value="{{ __('Department') }}" />
                <select id="department" name="department"
                    class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                    required>
                    <option value="">-- Select Department --</option>
                    <option value="BFSU" {{ old('department') == 'bfsu' ? 'selected' : '' }}>BFSU</option>
                    <option value="BOOKSTORE" {{ old('department') == 'bookstore' ? 'selected' : '' }}>BOOKSTORE
                    </option>
                    <option value="CAS" {{ old('department') == 'cas' ? 'selected' : '' }}>CAS</option>
                    <option value="CBA" {{ old('department') == 'cba' ? 'selected' : '' }}>CBA</option>
                    <option value="CCIS" {{ old('department') == 'ccis' ? 'selected' : '' }}>CCIS</option>
                    <option value="CECD" {{ old('department') == 'cecd' ? 'selected' : '' }}>CECD</option>
                    <option value="CMAHS" {{ old('department') == 'cmash' ? 'selected' : '' }}>CMAHS</option>
                    <option value="COA" {{ old('department') == 'coa' ? 'selected' : '' }}>COA</option>
                    <option value="CTE" {{ old('department') == 'cte' ? 'selected' : '' }}>CTE</option>
                    <option value="CTHEO" {{ old('department') == 'ctheo' ? 'selected' : '' }}>CTHEO</option>
                    <option value="ETD" {{ old('department') == 'etd' ? 'selected' : '' }}>ETD</option>
                    <option value="EXTENSION" {{ old('department') == 'extension' ? 'selected' : '' }}>EXTENSION
                    </option>
                    <option value="GSU" {{ old('department') == 'gsu' ? 'selected' : '' }}>GSU</option>
                    <option value="GTSU" {{ old('department') == 'gtus' ? 'selected' : '' }}>GTSU</option>
                    <option value="H-COURIER" {{ old('department') == 'h-courier' ? 'selected' : '' }}>H COURIER
                    </option>
                    <option value="HOUSING" {{ old('department') == 'housing' ? 'selected' : '' }}>HOUSING</option>
                    <option value="HRDO" {{ old('department') == 'hrdo' ? 'selected' : '' }}>HRDO</option>
                    <option value="HSU" {{ old('department') == 'hsu' ? 'selected' : '' }}>HSU</option>
                    <option value="ITSU" {{ old('department') == 'itsu' ? 'selected' : '' }}>ITSU</option>
                    <option value="JHS" {{ old('department') == 'jhs' ? 'selected' : '' }}>JHS</option>
                    <option value="NSTP" {{ old('department') == 'nstp' ? 'selected' : '' }}>NSTP</option>
                    <option value="OSAS" {{ old('department') == 'osas' ? 'selected' : '' }}>OSAS</option>
                    <option value="PRES.OFFICE" {{ old('department') == 'pres.office' ? 'selected' : '' }}>PRES.OFFICE
                    </option>
                    <option value="RESEARCH" {{ old('department') == 'research' ? 'selected' : '' }}>RESEARCH</option>
                    <option value="S COLLEGIAN" {{ old('department') == 's-collegian' ? 'selected' : '' }}>S COLLEGIAN
                    </option>
                    <option value="SHS" {{ old('department') == 'shs' ? 'selected' : '' }}>SHS</option>
                    <option value="SRSU" {{ old('department') == 'srsu' ? 'selected' : '' }}>SRSU</option>
                    <option value="TOURCH" {{ old('department') == 'tourch' ? 'selected' : '' }}>TOURCH</option>
                    <option value="TSU" {{ old('department') == 'tsu' ? 'selected' : '' }}>TSU</option>
                    <option value="VPAA" {{ old('department') == 'vpaa' ? 'selected' : '' }}>VPAA</option>


                </select>
            </div>



            <div class="mt-4">
                <x-label for="password" value="{{ __('Password') }}" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required
                    autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                <x-input id="password_confirmation" class="block mt-1 w-full" type="password"
                    name="password_confirmation" required autocomplete="new-password" />
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mt-4">
                    <x-label for="terms">
                        <div class="flex items-center">
                            <x-checkbox name="terms" id="terms" required />

                            <div class="ms-2">
                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                    'terms_of_service' =>
                                        '<a target="_blank" href="' .
                                        route('terms.show') .
                                        '" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">' .
                                        __('Terms of Service') .
                                        '</a>',
                                    'privacy_policy' =>
                                        '<a target="_blank" href="' .
                                        route('policy.show') .
                                        '" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">' .
                                        __('Privacy Policy') .
                                        '</a>',
                                ]) !!}
                            </div>
                        </div>
                    </x-label>
                </div>
            @endif

            <div class="flex items-center justify-end mt-4">
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>

                <x-button class="ms-4">
                    {{ __('Register') }}
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>
