<x-form-section submit="updateProfileInformation">
    <x-slot name="title">
        <h2 class="text-xl font-semibold text-gray-800">
            {{ __('Profile Information') }}
        </h2>
    </x-slot>


    

    <x-slot name="form">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Profile Photo -->
            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                <div x-data="{photoName: null, photoPreview: null}" class="flex flex-col items-center bg-white p-6 rounded-2xl shadow">
                    
                    <!-- Current / Preview Photo -->
                    <div class="relative">
                        <template x-if="! photoPreview">
                            <img src="{{ $this->user->profile_photo_url }}" 
                                 alt="{{ $this->user->name }}" 
                                 class="rounded-full w-28 h-28 object-cover shadow" />
                        </template>

                        <template x-if="photoPreview">
                            <span class="block rounded-full w-28 h-28 bg-cover bg-center"
                                  x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                            </span>
                        </template>
                    </div>

                    <!-- Hidden Input -->
                    <input type="file" id="photo" class="hidden"
                           wire:model.live="photo"
                           x-ref="photo"
                           x-on:change="
                                photoName = $refs.photo.files[0].name;
                                const reader = new FileReader();
                                reader.onload = (e) => { photoPreview = e.target.result };
                                reader.readAsDataURL($refs.photo.files[0]);
                           " />

                    <!-- Buttons -->
                    <div class="mt-4 flex gap-3">
                        <x-secondary-button type="button" x-on:click.prevent="$refs.photo.click()">
                            {{ __('Change') }}
                        </x-secondary-button>

                        @if ($this->user->profile_photo_path)
                            <x-secondary-button type="button" wire:click="deleteProfilePhoto">
                                {{ __('Remove') }}
                            </x-secondary-button>
                        @endif
                    </div>

                    <x-input-error for="photo" class="mt-2" />
                </div>
            @endif

            <!-- Form Fields -->
            <div class="space-y-5 bg-white p-6 rounded-2xl shadow">
                <!-- Name -->
                <div>
                    <x-label for="name" value="{{ __('Full Name') }}" />
                    <x-input id="name" type="text" class="mt-1 block w-full rounded-lg" 
                             wire:model="state.name" required autocomplete="name" />
                    <x-input-error for="name" class="mt-2" />
                </div>

                <!-- Email -->
                <div>
                    <x-label for="email" value="{{ __('Email Address') }}" />
                    <x-input id="email" type="email" class="mt-1 block w-full rounded-lg" 
                             wire:model="state.email" required autocomplete="username" />
                    <x-input-error for="email" class="mt-2" />

                    @if (Laravel\Fortify\Features::enabled(Laravel\Fortify\Features::emailVerification()) && ! $this->user->hasVerifiedEmail())
                        <p class="text-sm mt-2 text-red-500">
                            {{ __('Your email is not verified.') }}
                            <button type="button" 
                                    class="underline text-indigo-600 hover:text-indigo-800 font-medium"
                                    wire:click.prevent="sendEmailVerification">
                                {{ __('Resend verification email') }}
                            </button>
                        </p>

                        @if ($this->verificationLinkSent)
                            <p class="mt-2 text-sm text-green-600 font-medium">
                                {{ __('A new verification link has been sent!') }}
                            </p>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-action-message class="me-3 text-green-600" on="saved">
            {{ __('Changes saved successfully!') }}
        </x-action-message>

        <x-button class="rounded-lg shadow-md px-6 py-2">
            {{ __('Save Changes') }}
        </x-button>
    </x-slot>
</x-form-section>
