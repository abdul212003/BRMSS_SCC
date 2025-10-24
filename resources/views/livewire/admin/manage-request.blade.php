<div class="container mt-4">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Manage Requests</h5>
        </div>

        <div class="card-body p-0">
            <!-- Flash Messages -->
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Add Error Message Display -->
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0 align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Request No.</th>
                            <th>Date</th>
                            <th>Request Party</th>
                            <th>Department</th>
                            <th>Quantity</th>
                            <th>Particulars</th>
                            <th>Source of Fund</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @foreach ($requests as $request)
                            <tr>
                                <td>{{ $request->request_id }}</td>
                                <td>{{ \Carbon\Carbon::parse($request->date)->format('M d, Y') }}</td>
                                <td>{{ $request->requested_by }}</td>
                                <td>{{ $request->department }}</td>
                                <td>{{ $request->quantity }}</td>
                                <td>{{ $request->particulars }}</td>
                                <td>{{ $request->source_of_fund }}</td>
                                <td>₱ {{ number_format($request->total, 2) }}</td>
                                <td>
                                    <span
                                        class="badge 
                                        @if ($request->status == 'approved') bg-success
                                        @elseif($request->status == 'rejected') bg-danger
                                        @else bg-warning @endif">
                                        {{ $request->status ?? 'Pending' }}
                                    </span>
                                    @if ($request->status != 'pending')
                                        <br>
                                        <small class="text-muted">
                                            {{ $request->updated_at->format('M d, Y') }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <button wire:click="viewRequest({{ $request->request_id }})"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i> View
                                        </button>

                                        @if (!$request->status || $request->status == 'pending')
                                            <button wire:click="approveRequest({{ $request->request_id }})"
                                                class="btn btn-sm btn-outline-success">
                                                <i class="fas fa-check me-1"></i> Approve
                                            </button>
                                            <button wire:click="rejectRequest({{ $request->request_id }})"
                                                class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-times me-1"></i> Reject
                                            </button>
                                        @else
                                            <button class="btn btn-sm btn-outline-success" disabled>
                                                <i class="fas fa-check me-1"></i> Approve
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" disabled>
                                                <i class="fas fa-times me-1"></i> Reject
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $requests->links() }}
            </div>
        </div>
    </div>

    <!-- View Modal -->
    @if ($showViewModal && $selectedRequest)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5)">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title">Budget Request Details</h5>
                        <button type="button" wire:click="closeModals" class="btn-close btn-close-white"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Request ID:</strong> {{ $selectedRequest->request_id }}</p>
                                <p><strong>Date:</strong>
                                    {{ \Carbon\Carbon::parse($selectedRequest->date)->format('M d, Y') }}</p>
                                <p><strong>Requested By:</strong> {{ $selectedRequest->requested_by }}</p>
                                <p><strong>Department:</strong> {{ $selectedRequest->department }}</p>
                                <p><strong>Source of Fund:</strong> {{ $selectedRequest->source_of_fund }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Quantity:</strong> {{ $selectedRequest->quantity }}</p>
                                <p><strong>Amount:</strong> ₱ {{ number_format($selectedRequest->total, 2) }}</p>
                                <p><strong>Remaining Budget:</strong>
                                    ₱
                                    {{ number_format($this->getRemainingBudget($selectedRequest->department, $selectedRequest->source_of_fund), 2) }}
                                </p>
                                <p><strong>Status:</strong>
                                    <span
                                        class="badge 
                                        @if ($selectedRequest->status == 'approved') bg-success
                                        @elseif($selectedRequest->status == 'rejected') bg-danger
                                        @else bg-warning @endif">
                                        {{ $selectedRequest->status ?? 'Pending' }}
                                    </span>
                                </p>
                                @if ($selectedRequest->status != 'pending')
                                    <p><strong>Last Updated:</strong>
                                        {{ $selectedRequest->updated_at->format('M d, Y h:i A') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <p><strong>Particulars:</strong></p>
                                <p>{{ $selectedRequest->particulars }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" wire:click="closeModals" class="btn btn-secondary">Close</button>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Action Confirmation Modal -->
    @if ($showActionModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5)">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div
                        class="modal-header 
                        @if ($actionType == 'approve') bg-success text-white
                        @else bg-danger text-white @endif">
                        <h5 class="modal-title">
                            @if ($actionType == 'approve')
                                <i class="fas fa-check-circle me-2"></i>Approve Request
                            @else
                                <i class="fas fa-times-circle me-2"></i>Reject Request
                            @endif
                        </h5>
                        <button type="button" wire:click="closeModals" class="btn-close btn-close-white"></button>
                    </div>
                    <div class="modal-body">
                        @php
                            $request = \App\Models\BudgetRequestModel::find($processingId);
                            $remainingBudget = $request
                                ? $this->getRemainingBudget($request->department, $request->source_of_fund)
                                : 0;
                        @endphp

                        <p>Are you sure you want to
                            <strong>{{ $actionType == 'approve' ? 'APPROVE' : 'REJECT' }}</strong>
                            this budget request?
                        </p>

                        @if ($actionType == 'approve' && $request)
                            <div
                                class="alert 
                                @if ($remainingBudget >= $request->total) alert-info
                                @else alert-danger @endif">
                                <strong>Budget Impact:</strong><br>
                                Amount: ₱ {{ number_format($request->total, 2) }}<br>
                                Source: {{ $request->source_of_fund }}<br>
                                Remaining Budget: ₱ {{ number_format($remainingBudget, 2) }}<br>
                                After Approval: ₱ {{ number_format($remainingBudget - $request->total, 2) }}

                                @if ($remainingBudget < $request->total)
                                    <br><br>
                                    <strong class="text-danger">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        Warning: Insufficient budget!
                                    </strong>
                                @endif
                            </div>
                        @endif

                        <p class="text-muted">An email notification will be sent to the requester.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" wire:click="closeModals" class="btn btn-secondary">Cancel</button>
                        <button type="button" wire:click="confirmAction"
                            class="btn 
                                @if ($actionType == 'approve') btn-success
                                @else btn-danger @endif"
                            @if ($actionType == 'approve' && $request && $remainingBudget < $request->total) disabled @endif>
                            @if ($actionType == 'approve')
                                <i class="fas fa-check me-1"></i> Confirm Approval
                            @else
                                <i class="fas fa-times me-1"></i> Confirm Rejection
                            @endif
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
