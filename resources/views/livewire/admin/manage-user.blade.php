<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white py-3">
                    <h2 class="h4 mb-0">User Account</h2>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Name</th>
                                    <th>Department</th>
                                    <th>Role</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($getUser as $user)
                                    <tr>
                                        <td class="ps-4">{{ $user->name }}</td>
                                        <td>{{ $user->department }}</td>
                                        <td>
                                            <span
                                                class="badge 
                                                @if ($user->role == 'dean') bg-primary
                                                @elseif($user->role == 'staff') bg-success
                                                @elseif($user->role == 'admin') bg-warning
                                                @elseif($user->role == 'executive') bg-info
                                                @else bg-secondary @endif">
                                                {{ $user->role }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-primary"
                                                wire:click="edit({{ $user->id }})" data-bs-toggle="modal"
                                                data-bs-target="#staticBackdrop">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger"
                                                wire:click="delete({{ $user->id }})"
                                                wire:confirm="Are you sure do you want to delete this?">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div wire:ignore.self class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false"
        tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white rounded-top">
                    <h5 class="modal-title" id="staticBackdropLabel">Update User Role</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"
                        wire:click="clear"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Name</label>
                        <input wire:model="name" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Department</label>
                        <input wire:model="department" class="form-control bg-light" readonly>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-bold">Select Role</label>
                        <select wire:model="role" class="form-select">
                            <option value="executive">Executive</option>
                            <option value="dean">Dean</option>
                            <option value="staff">Staff</option>
                            <option value="user">User</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal" wire:click="clear">
                        Close
                    </button>
                    <button type="button" class="btn btn-primary" wire:click="save">
                        Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
