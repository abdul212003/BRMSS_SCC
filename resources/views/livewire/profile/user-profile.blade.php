<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white py-3">
                    <h4 class="mb-0"><i class="bi bi-person-gear me-2"></i>Profile Settings</h4>
                </div>

                <div class="card-body p-4">
                    <!-- Success/Error Messages -->
                    @if (session('status') == 'profile-information-updated')
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>Profile information updated successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('status') == 'password-updated')
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>Password updated successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if (session('status') == 'profile-photo-deleted')
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle me-2"></i>Profile photo removed successfully!
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="row">
                        <!-- Profile Information Section -->
                        <div class="col-12 col-lg-6 mb-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-header bg-light py-3">
                                    <h5 class="mb-0"><i class="bi bi-person me-2"></i>Profile Information</h5>
                                </div>
                                <div class="card-body">
                                    <form wire:submit="updateProfile">
                                        <!-- Profile Picture -->
                                        <div class="text-center mb-4">
                                            <div class="position-relative d-inline-block">
                                                @if (Auth::user()->profile_photo_path)
                                                    <img src="{{ Auth::user()->profile_photo_url }}"
                                                        alt="{{ Auth::user()->name }}" class="rounded-circle shadow-sm"
                                                        style="width: 120px; height: 120px; object-fit: cover;">
                                                @else
                                                    <div class="rounded-circle bg-primary d-flex align-items-center justify-content-center text-white shadow-sm"
                                                        style="width: 120px; height: 120px;">
                                                        <i class="bi bi-person-fill" style="font-size: 3rem;"></i>
                                                    </div>
                                                @endif

                                                <label for="photo"
                                                    class="btn btn-sm btn-primary rounded-circle position-absolute"
                                                    style="bottom: 5px; right: 5px; width: 35px; height: 35px; cursor: pointer;">
                                                    <i class="bi bi-camera"></i>
                                                </label>
                                                <input type="file" id="photo" wire:model="photo" class="d-none"
                                                    accept="image/*">

                                                @if (Auth::user()->profile_photo_path)
                                                    <button type="button" wire:click="deleteProfilePhoto"
                                                        wire:confirm="Are you sure you want to delete your profile photo?"
                                                        class="btn btn-sm btn-danger rounded-circle position-absolute"
                                                        style="bottom: 5px; left: 5px; width: 35px; height: 35px;">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                @endif
                                            </div>

                                            @error('photo')
                                                <div class="text-danger small mt-2">{{ $message }}</div>
                                            @enderror

                                            @if ($photo && is_object($photo) && method_exists($photo, 'temporaryUrl'))
                                                <div class="mt-2">
                                                    <p class="small text-muted mb-1">Photo Preview:</p>
                                                    <img src="{{ $photo->temporaryUrl() }}" class="rounded shadow-sm"
                                                        style="width: 80px; height: 80px; object-fit: cover;">
                                                    <p class="small text-muted mt-1">
                                                        {{ $photo->getClientOriginalName() }}</p>
                                                </div>
                                            @elseif ($photo && is_array($photo) && count($photo) > 0)
                                                <div class="mt-2">
                                                    <p class="small text-muted mb-1">Photo Selected:</p>
                                                    <p class="small text-muted">{{ $photo[0]->getClientOriginalName() }}
                                                    </p>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Name -->
                                        <div class="mb-3">
                                            <label for="name" class="form-label fw-semibold">Full Name</label>
                                            <input type="text"
                                                class="form-control @error('state.name') is-invalid @enderror"
                                                id="name" wire:model="state.name" required>
                                            @error('state.name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Email -->
                                        <div class="mb-3">
                                            <label for="email" class="form-label fw-semibold">Email Address</label>
                                            <input type="email"
                                                class="form-control @error('state.email') is-invalid @enderror"
                                                id="email" wire:model="state.email" required>
                                            @error('state.email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Department (Read-only) -->
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Department</label>
                                            <input type="text" class="form-control bg-light"
                                                value="{{ Auth::user()->department }}" readonly>
                                        </div>

                                        <!-- Role (Read-only) -->
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Role</label>
                                            <input type="text" class="form-control bg-light"
                                                value="{{ ucfirst(Auth::user()->role) }}" readonly>
                                        </div>

                                        <button type="submit" class="btn btn-primary w-100"
                                            wire:loading.attr="disabled">
                                            <span wire:loading.remove wire:target="updateProfile">
                                                <i class="bi bi-check-circle me-2"></i>Update Profile
                                            </span>
                                            <span wire:loading wire:target="updateProfile">
                                                <i class="bi bi-arrow-repeat spinner me-2"></i>Updating...
                                            </span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Change Password Section -->
                        <div class="col-12 col-lg-6 mb-4">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-header bg-light py-3">
                                    <h5 class="mb-0"><i class="bi bi-shield-lock me-2"></i>Change Password</h5>
                                </div>
                                <div class="card-body">
                                    <form wire:submit="updatePassword">
                                        <!-- Current Password -->
                                        <div class="mb-3">
                                            <label for="current_password" class="form-label fw-semibold">Current
                                                Password</label>
                                            <input type="password"
                                                class="form-control @error('passwordState.current_password') is-invalid @enderror"
                                                id="current_password" wire:model="passwordState.current_password"
                                                required>
                                            @error('passwordState.current_password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- New Password -->
                                        <div class="mb-3">
                                            <label for="password" class="form-label fw-semibold">New Password</label>
                                            <input type="password"
                                                class="form-control @error('passwordState.password') is-invalid @enderror"
                                                id="password" wire:model="passwordState.password" required>
                                            @error('passwordState.password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <!-- Confirm Password -->
                                        <div class="mb-4">
                                            <label for="password_confirmation" class="form-label fw-semibold">Confirm
                                                New Password</label>
                                            <input type="password"
                                                class="form-control @error('passwordState.password_confirmation') is-invalid @enderror"
                                                id="password_confirmation"
                                                wire:model="passwordState.password_confirmation" required>
                                            @error('passwordState.password_confirmation')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <button type="submit" class="btn btn-success w-100"
                                            wire:loading.attr="disabled">
                                            <span wire:loading.remove wire:target="updatePassword">
                                                <i class="bi bi-key me-2"></i>Change Password
                                            </span>
                                            <span wire:loading wire:target="updatePassword">
                                                <i class="bi bi-arrow-repeat spinner me-2"></i>Updating...
                                            </span>
                                        </button>
                                    </form>

                                    <!-- Additional Security Info -->
                                    <div class="mt-4 pt-3 border-top">
                                        <h6 class="fw-semibold mb-3">Security Information</h6>
                                        <div class="d-flex justify-content-between text-sm text-muted">
                                            <span>Account Created:</span>
                                            <span>{{ Auth::user()->created_at->format('M d, Y') }}</span>
                                        </div>
                                        <div class="d-flex justify-content-between text-sm text-muted mt-1">
                                            <span>Last Updated:</span>
                                            <span>{{ Auth::user()->updated_at->format('M d, Y') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@script
    <script>
        // Handle file input change
        document.addEventListener('livewire:initialized', () => {
            const photoInput = document.getElementById('photo');
            if (photoInput) {
                photoInput.addEventListener('change', function(e) {
                    if (e.target.files.length > 0) {
                        // Livewire will handle the file upload automatically via wire:model
                        console.log('File selected:', e.target.files[0].name);
                    }
                });
            }

            // Listen for successful updates
            Livewire.on('saved', () => {
                // Clear any file inputs after successful save
                const fileInput = document.getElementById('photo');
                if (fileInput) {
                    fileInput.value = '';
                }
            });

            // Listen for photo deletion
            Livewire.on('photo-deleted', () => {
                // Refresh the page to show updated profile photo
                setTimeout(() => {
                    window.location.reload();
                }, 1000);
            });
        });
    </script>
@endscript
