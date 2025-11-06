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

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Search and Filter Section -->
            <div class="p-3 border-bottom">
                <div class="row g-3">
                    <!-- Search Input -->
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" wire:model.live="search" class="form-control border-start-0"
                                placeholder="Search requests, particulars, department...">
                            @if ($search)
                                <button wire:click="clearSearch" class="btn btn-outline-secondary" type="button">
                                    <i class="fas fa-times"></i>
                                </button>
                            @endif
                        </div>
                    </div>

                    <!-- Status Filter -->
                    <div class="col-md-2">
                        <select wire:model.live="statusFilter" class="form-select">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>

                    <!-- Department Filter -->
                    <div class="col-md-3">
                        <select wire:model.live="departmentFilter" class="form-select">
                            <option value="">All Departments</option>
                            @foreach ($this->departments as $dept)
                                <option value="{{ $dept }}">{{ $dept }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Date Range Filter -->
                    <div class="col-md-3">
                        <select wire:model.live="dateRangeFilter" class="form-select">
                            <option value="">All Dates</option>
                            <option value="today">Today</option>
                            <option value="yesterday">Yesterday</option>
                            <option value="this_week">This Week</option>
                            <option value="last_week">Last Week</option>
                            <option value="this_month">This Month</option>
                            <option value="last_month">Last Month</option>
                            <option value="custom">Custom Range</option>
                        </select>
                    </div>

                    <!-- Custom Date Range (shown only when custom is selected) -->
                    @if ($dateRangeFilter === 'custom')
                        <div class="col-md-6">
                            <div class="row g-2">
                                <div class="col-md-6">
                                    <label class="form-label small">From Date</label>
                                    <input type="date" wire:model.live="startDate" class="form-control"
                                        max="{{ now()->format('Y-m-d') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small">To Date</label>
                                    <input type="date" wire:model.live="endDate" class="form-control"
                                        max="{{ now()->format('Y-m-d') }}">
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Clear Filters Button -->
                    @if ($this->hasActiveFilters)
                        <div class="col-md-12">
                            <button wire:click="clearAllFilters" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-times me-1"></i>Clear All Filters
                            </button>
                            <small class="text-muted ms-2">
                                Showing {{ $requests->total() }} result(s)
                            </small>
                        </div>
                    @endif
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0 align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th wire:click="sortBy('request_id')" style="cursor: pointer;">
                                Request No.
                                @if ($sortField === 'request_id')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                @else
                                    <i class="fas fa-sort text-muted ms-1"></i>
                                @endif
                            </th>
                            <th wire:click="sortBy('date')" style="cursor: pointer;">
                                Date
                                @if ($sortField === 'date')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                @else
                                    <i class="fas fa-sort text-muted ms-1"></i>
                                @endif
                            </th>
                            <th>Request Party</th>
                            <th>Department</th>
                            <th>Quantity</th>
                            <th>Particulars</th>
                            <th>Source of Fund</th>
                            <th wire:click="sortBy('total')" style="cursor: pointer;">
                                Amount
                                @if ($sortField === 'total')
                                    <i class="fas fa-sort-{{ $sortDirection === 'asc' ? 'up' : 'down' }} ms-1"></i>
                                @else
                                    <i class="fas fa-sort text-muted ms-1"></i>
                                @endif
                            </th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @forelse ($requests as $request)
                            <tr>
                                <td class="fw-bold">{{ $request->request_id }}</td>
                                <td>{{ \Carbon\Carbon::parse($request->date)->format('M d, Y') }}</td>
                                <td>{{ $request->requested_by }}</td>
                                <td>
                                    <span class="badge bg-light text-dark">{{ $request->department }}</span>
                                </td>
                                <td>{{ $request->quantity }}</td>
                                <td>
                                    <span title="{{ $request->particulars }}">
                                        {{ Str::limit($request->particulars, 30) }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ $request->source_of_fund }}</small>
                                </td>
                                <td class="fw-bold">₱ {{ number_format($request->total, 2) }}</td>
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
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-2x mb-3"></i>
                                        <p>No requests found matching your criteria.</p>
                                        @if ($this->hasActiveFilters)
                                            <button wire:click="clearAllFilters" class="btn btn-primary btn-sm">
                                                Clear Filters
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- Pagination with Results Info -->
                <div class="d-flex justify-content-between align-items-center p-3">
                    <div class="text-muted small">
                        Showing {{ $requests->firstItem() ?? 0 }} to {{ $requests->lastItem() ?? 0 }}
                        of {{ $requests->total() }} results
                    </div>
                    {{ $requests->links() }}
                </div>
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
