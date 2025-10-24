<div>
    <div class="container mt-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Transaction History</h3>
                @if (Auth::user()->role == 'admin')
                    <span class="badge bg-light text-dark">All Departments</span>
                @else
                    <span class="badge bg-light text-dark">{{ Auth::user()->department }} Department</span>
                @endif
            </div>

            <!-- Search and Filter Section -->
            <div class="card-body border-bottom">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" wire:model.live="search" class="form-control"
                            placeholder="Search by particulars, payee, or requester...">
                    </div>
                    <div class="col-md-4">
                        <select wire:model.live="statusFilter" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                            <option value="completed">Completed</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button wire:click="clearFilters" class="btn btn-outline-secondary w-100">
                            Clear
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Request No.</th>
                                <th>Date</th>
                                <th>Department</th>
                                <th>Requested By</th>
                                <th>Payee</th>
                                <th>Particulars</th>
                                <th>Amount</th>
                                <th>Total</th>
                                <th>Transaction Type</th>
                                <th class="text-center">Status</th>
                                <th>Last Updated</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr>
                                    <td class="ps-3 fw-bold">#{{ $transaction->request_id }}</td>
                                    <td>{{ \Carbon\Carbon::parse($transaction->date)->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $transaction->department }}</span>
                                    </td>
                                    <td>{{ $transaction->requested_by }}</td>
                                    <td>{{ $transaction->payee }}</td>
                                    <td>
                                        <span class="d-inline-block text-truncate" style="max-width: 200px;"
                                            title="{{ $transaction->particulars }}">
                                            {{ $transaction->particulars }}
                                        </span>
                                    </td>
                                    <td class="fw-bold">₱{{ number_format($transaction->amount, 2) }}</td>
                                    <td class="fw-bold text-primary">₱{{ number_format($transaction->total, 2) }}</td>
                                    <td>
                                        <small class="text-muted">{{ $transaction->transaction_type }}</small>
                                    </td>
                                    <td class="text-center">
                                        @if ($transaction->status == 'pending')
                                            <span class="badge bg-warning text-dark">Pending</span>
                                        @elseif($transaction->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($transaction->status == 'rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                        @elseif($transaction->status == 'completed')
                                            <span class="badge bg-info">Completed</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $transaction->status }}</span>
                                        @endif
                                    </td>
                                    <td class="text-muted small">
                                        {{ $transaction->updated_at->format('M d, Y h:i A') }}
                                    </td>
                                    <td>
                                        <button wire:click="printTransaction({{ $transaction->history_id }})"
                                            class="btn btn-primary btn-sm" title="Print Transaction">
                                            <i class="fa-solid fa-print"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="12" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fa-2x mb-3"></i>
                                            <p>No transactions found.</p>
                                            @if ($search || $statusFilter)
                                                <small>Try adjusting your search or filters</small>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="card-footer">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Print Modal -->
    @if ($showPrintModal && $selectedTransaction)
        <div class="modal fade show d-block" tabindex="-1" style="background-color: rgba(0,0,0,0.5);">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Transaction Receipt</h5>
                        <button type="button" class="btn-close" wire:click="closePrintModal"></button>
                    </div>
                    <div class="modal-body" id="printableArea">
                        <div class="text-center mb-4">
                            <h4>Transaction Receipt</h4>
                            <p class="text-muted">Request #{{ $selectedTransaction->request_id }}</p>
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <strong>Date:</strong>
                                {{ \Carbon\Carbon::parse($selectedTransaction->date)->format('M d, Y') }}
                            </div>
                            <div class="col-6">
                                <strong>Status:</strong>
                                <span
                                    class="badge bg-{{ $selectedTransaction->status == 'approved' ? 'success' : ($selectedTransaction->status == 'pending' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($selectedTransaction->status) }}
                                </span>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <strong>Department:</strong> {{ $selectedTransaction->department }}
                            </div>
                            <div class="col-6">
                                <strong>Transaction Type:</strong> {{ $selectedTransaction->transaction_type }}
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <strong>Requested By:</strong> {{ $selectedTransaction->requested_by }}
                            </div>
                            <div class="col-6">
                                <strong>Payee:</strong> {{ $selectedTransaction->payee }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <strong>Particulars:</strong>
                            <p>{{ $selectedTransaction->particulars }}</p>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-6">
                                <strong>Amount:</strong> ₱{{ number_format($selectedTransaction->amount, 2) }}
                            </div>
                            <div class="col-6">
                                <strong>Total:</strong> <span
                                    class="text-primary fw-bold">₱{{ number_format($selectedTransaction->total, 2) }}</span>
                            </div>
                        </div>

                        <div class="mt-4 text-muted small">
                            <p>Last Updated: {{ $selectedTransaction->updated_at->format('M d, Y h:i A') }}</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" wire:click="closePrintModal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="printReceipt()">
                            <i class="fa-solid fa-print"></i> Print
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
    <script>
        function printReceipt() {
            var printContents = document.getElementById('printableArea').innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            window.location.reload();
        }
    </script>
@endpush
