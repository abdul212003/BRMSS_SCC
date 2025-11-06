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
                                <th>Items</th>
                                <th>Source of Fund</th>
                                <th>Total</th>
                                <th class="text-center">Status</th>
                                <th>Last Updated</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                @php
                                    $items = $this->getFormattedItems($transaction);
                                    $hasMultipleItems = count($items) > 1;
                                @endphp
                                <tr>
                                    <td class="ps-3 fw-bold">#{{ $transaction->request_id }}</td>
                                    <td>{{ \Carbon\Carbon::parse($transaction->date)->format('M d, Y') }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ $transaction->department }}</span>
                                    </td>
                                    <td>{{ $transaction->requested_by }}</td>
                                    <td>{{ $transaction->payee }}</td>
                                    <td>
                                        @if ($hasMultipleItems)
                                            <div class="multiple-items">
                                                @foreach ($items as $index => $item)
                                                    <div class="item-row small">
                                                        <strong>{{ $index + 1 }}.</strong>
                                                        {{ $item['particulars'] ?? 'N/A' }}
                                                        ({{ $item['quantity'] ?? '0' }} {{ $item['unit'] ?? '' }})
                                                        - ₱{{ number_format($item['amount'] ?? 0, 2) }}
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="single-item">
                                                {{ $items[0]['particulars'] ?? $transaction->particulars }}
                                            </span>
                                        @endif
                                    </td>
                                    <td>{{ $transaction->source_of_fund }}</td>
                                    <td class="fw-bold text-primary">₱{{ number_format($transaction->total, 2) }}</td>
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
                                    <td colspan="11" class="text-center py-4">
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
                        <!-- Header -->
                        <div class="text-center mb-2">
                            <h6 class="mb-0">SOUTHERN CHRISTIAN COLLEGE</h6>
                            <h6 class="mb-0">UNITED CHURCH OF CHRIST IN THE PHILIPPINES</h6>
                            <p class="mb-0 small">Midsayap, Cotabato</p>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="mb-0 flex-grow-1 text-center"><strong>REQUEST FOR PAYMENT</strong></h5>
                            <div>
                                <strong>NO.</strong> {{ $selectedTransaction->request_id }}
                            </div>
                        </div>

                        <!-- Top Section -->
                        <div class="row mb-1">
                            <div class="col-6">
                                <div class="d-flex">
                                    <strong style="width: 80px;">DATE:</strong>
                                    <span
                                        class="border-bottom flex-grow-1">{{ \Carbon\Carbon::parse($selectedTransaction->date)->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-1">
                            <div class="col-12">
                                <div class="d-flex">
                                    <strong style="width: 80px;">PAYEE:</strong>
                                    <span class="border-bottom flex-grow-1">{{ $selectedTransaction->payee }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-1">
                            <div class="col-6">
                                <div class="d-flex">
                                    <strong style="width: 130px;">DEPARTMENT:</strong>
                                    <span
                                        class="border-bottom flex-grow-1">{{ $selectedTransaction->department }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex">
                                    <strong style="width: 130px;">Requested by:</strong>
                                    <span
                                        class="border-bottom flex-grow-1">{{ $selectedTransaction->requested_by }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-1">
                            <div class="col-6">
                                <div class="d-flex">
                                    <strong style="width: 160px;">SOURCE OF FUNDS:</strong>
                                    <span
                                        class="border-bottom flex-grow-1">{{ $selectedTransaction->source_of_fund }}</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex">
                                    <strong style="width: 130px;">Unit Head:</strong>
                                    <span
                                        class="border-bottom flex-grow-1">{{ $selectedTransaction->unit_head }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-1">
                            <div class="col-6">
                                <div class="d-flex">
                                    <strong style="width: 100px;">Balance, Beg.</strong>
                                    <span>PhP</span>
                                    <span class="border-bottom flex-grow-1 ms-2"></span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="d-flex">
                                    <strong style="width: 130px;">Division Head:</strong>
                                    <span
                                        class="border-bottom flex-grow-1">{{ $selectedTransaction->division_head }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Table -->
                        <table class="table table-bordered mb-1" style="margin-bottom: 0.25rem !important;">
                            <thead>
                                <tr>
                                    <th style="width: 50px; padding: 4px;">NO.</th>
                                    <th style="width: 60px; padding: 4px;">QTY.</th>
                                    <th style="width: 80px; padding: 4px;">UNIT</th>
                                    <th style="padding: 4px;">PARTICULARS</th>
                                    <th style="width: 120px; padding: 4px;">UNIT COST</th>
                                    <th style="width: 120px; padding: 4px;">AMOUNT</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $items = $this->getFormattedItems($selectedTransaction);
                                    $hasMultipleItems = count($items) > 1;
                                    $calculatedTotal = $this->calculateItemsTotal($items);
                                @endphp

                                @foreach ($items as $index => $item)
                                    <tr>
                                        <td style="padding: 4px;">{{ $index + 1 }}</td>
                                        <td style="padding: 4px;">{{ $item['quantity'] ?? '' }}</td>
                                        <td style="padding: 4px;">{{ $item['unit'] ?? '' }}</td>
                                        <td style="padding: 4px;">{{ $item['particulars'] ?? '' }}</td>
                                        <td style="padding: 4px; text-align: right;">
                                            ₱{{ number_format($item['unit_cost'] ?? 0, 2) }}</td>
                                        <td class="text-end" style="padding: 4px;">
                                            ₱{{ number_format($item['amount'] ?? 0, 2) }}
                                        </td>
                                    </tr>
                                @endforeach

                                <tr>
                                    <td colspan="5" class="text-center" style="padding: 4px;">
                                        <strong>TOTAL</strong>
                                    </td>
                                    <td class="text-end" style="padding: 4px;">
                                        <strong>₱{{ number_format($calculatedTotal, 2) }}</strong>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div class="row mb-1">
                            <div class="col-6">
                                <div class="d-flex">
                                    <strong style="width: 100px;">Balance, End.</strong>
                                    <span>PhP</span>
                                    <span class="border-bottom flex-grow-1 ms-2"></span>
                                </div>
                            </div>
                        </div>

                        <!-- Transaction Type -->
                        <div class="mb-1" style="line-height: 1.3;">
                            <strong style="font-size: 0.9rem;">TYPE OF TRANSACTION:</strong> <span
                                style="font-size: 0.85rem;">Please Check and specify purpose/s.</span>
                            <div class="mt-1" style="font-size: 0.85rem; line-height: 1.2;">
                                <div>1. [{{ $selectedTransaction->transaction_type == 'Cash Advances' ? 'X' : ' ' }}]
                                    Cash Advances
                                    @if ($selectedTransaction->transaction_type == 'Cash Advances')
                                        <u>{{ $selectedTransaction->transaction_purpose }}</u>
                                    @else
                                        ______________________________________________________________________________________________________________
                                    @endif
                                </div>
                                <div>2.
                                    [{{ $selectedTransaction->transaction_type == 'Refunds/Payables' ? 'X' : ' ' }}]
                                    Refunds /Payables
                                    @if ($selectedTransaction->transaction_type == 'Refunds/Payables')
                                        <u>{{ $selectedTransaction->transaction_purpose }}</u>
                                    @else
                                        ______________________________________________________________________________________________________________
                                    @endif
                                </div>
                                <div>3.
                                    [{{ $selectedTransaction->transaction_type == 'With Special Fund' ? 'X' : ' ' }}]
                                    With Special Fund
                                    @if ($selectedTransaction->transaction_type == 'With Special Fund')
                                        <u>{{ $selectedTransaction->transaction_purpose }}</u>
                                    @else
                                        ______________________________________________________________________________________________________________
                                    @endif
                                </div>
                                <div>4.
                                    [{{ $selectedTransaction->transaction_type == 'Expenses/Charges' ? 'X' : ' ' }}]
                                    Expenses/Charges
                                    @if ($selectedTransaction->transaction_type == 'Expenses/Charges')
                                        <u>{{ $selectedTransaction->transaction_purpose }}</u>
                                    @else
                                        ______________________________________________________________________________________________________________
                                    @endif
                                </div>
                                <div>5. [{{ $selectedTransaction->transaction_type == 'Others' ? 'X' : ' ' }}] Others:
                                    Specify
                                    @if ($selectedTransaction->transaction_type == 'Others')
                                        <u>{{ $selectedTransaction->transaction_purpose }}</u>
                                    @else
                                        ______________________________________________________________________________________________________________
                                    @endif
                                </div>
                            </div>
                        </div>
                        <!-- Signatures -->
                        <div class="mt-2">
                            <p class="mb-1" style="font-size: 0.9rem;"><strong>For Business and Finance:</strong>
                            </p>
                            <div class="row text-center">
                                <div class="col-3">
                                    <p class="mb-0" style="font-size: 0.75rem; ">Checked by:</p>
                                    <div class="mt-2 mb-0" style="font-size: 0.85rem;">________________________</div>
                                    <p class="mb-0" style="font-size: 0.75rem;"><strong>Wilma B. Chavez</strong></p>
                                    <p class="mb-0" style="font-size: 0.7rem;">Budget In-Charge</p>
                                </div>
                                <div class="col-3">
                                    <p class="mb-0" style="font-size: 0.75rem; ">Certified Correct:
                                    </p>
                                    <div class="mt-2 mb-0" style="font-size: 0.85rem;">________________________</div>
                                    <p class="mb-0" style="font-size: 0.75rem;"><strong>Ferdinand D. Rivera</strong>
                                    </p>
                                    <p class="mb-0" style="font-size: 0.7rem;">Accountant</p>
                                </div>
                                <div class="col-3">
                                    <p class="mb-0" style="font-size: 0.75rem; ">Recommending
                                        Approval</p>
                                    <div class="mt-2 mb-0" style="font-size: 0.85rem;">________________________</div>
                                    <p class="mb-0" style="font-size: 0.75rem;"><strong>Michael O.
                                            Calibayan</strong></p>
                                    <p class="mb-0" style="font-size: 0.7rem;">Treasurer</p>
                                </div>
                                <div class="col-3">
                                    <p class="mb-0" style="font-size: 0.75rem; ">Approved:</p>
                                    <div class="mt-2 mb-0" style="font-size: 0.85rem;">________________________</div>
                                    <p class="mb-0" style="font-size: 0.75rem;"><strong>Dr. Edwin T. Balaki</strong>
                                    </p>
                                    <p class="mb-0" style="font-size: 0.7rem;">President</p>
                                </div>
                            </div>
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

        <style>
            .multiple-items .item-row {
                border-bottom: 1px solid #eee;
                padding: 2px 0;
            }

            .multiple-items .item-row:last-child {
                border-bottom: none;
            }

            @media print {
                @page {
                    size: A4;
                    margin: 10mm;
                }

                body {
                    margin: 0;
                    padding: 0;
                }

                .modal-header,
                .modal-footer {
                    display: none !important;
                }

                .modal-dialog {
                    max-width: 100% !important;
                    margin: 0 !important;
                }

                .modal-content {
                    border: none !important;
                    box-shadow: none !important;
                }

                #printableArea {
                    page-break-after: avoid;
                    page-break-inside: avoid;
                    padding: 0 !important;
                }

                #printableArea * {
                    page-break-inside: avoid;
                }

                #printableArea {
                    font-size: 11px;
                }

                #printableArea h6 {
                    font-size: 13px;
                    margin-bottom: 2px !important;
                }

                #printableArea h5 {
                    font-size: 15px;
                }

                #printableArea .table {
                    font-size: 10px;
                    margin-bottom: 0.25rem !important;
                }

                #printableArea .table th,
                #printableArea .table td {
                    padding: 3px !important;
                }

                #printableArea .row {
                    margin-bottom: 0.25rem !important;
                }
            }
        </style>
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
