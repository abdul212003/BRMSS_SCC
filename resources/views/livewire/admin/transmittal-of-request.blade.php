<div>
    <div class="container">
        <!-- Search and Filter Section -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Search & Filter Transmittals</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <!-- Search -->
                    <div class="col-md-4">
                        <label class="form-label">Search</label>
                        <input type="text" wire:model.live.debounce.300ms="search" class="form-control"
                            placeholder="Search by transmittal no. or prepared by...">
                    </div>

                    <!-- Status Filter -->
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select wire:model.live="filterStatus" class="form-select">
                            <option value="all">All Transmittals</option>
                            <option value="unprinted">Pending Only</option>
                            <option value="printed">Printed Only</option>
                        </select>
                    </div>

                    {{-- <!-- Date From -->
                    <div class="col-md-2">
                        <label class="form-label">Date From</label>
                        <input type="date" wire:model.live="filterDateFrom" class="form-control">
                    </div>

                    <!-- Date To -->    
                    <div class="col-md-2">
                        <label class="form-label">Date To</label>
                        <input type="date" wire:model.live="filterDateTo" class="form-control">
                    </div> --}}

                    <!-- Sort By -->
                    <div class="col-md-3">
                        <label class="form-label">Sort By</label>
                        <select wire:model.live="sortBy" class="form-select">
                            <option value="date_desc">Date (Newest First)</option>
                            <option value="date_asc">Date (Oldest First)</option>
                            <option value="amount_desc">Amount (Highest First)</option>
                            <option value="amount_asc">Amount (Lowest First)</option>
                        </select>
                    </div>

                    <!-- Reset Button -->
                    <div class="col-md-2 d-flex align-items-end">
                        <button wire:click="resetFilters" class="btn btn-secondary w-100">
                            <i class="fas fa-redo me-1"></i> Reset
                        </button>
                    </div>
                </div>

                <!-- Results Summary -->
                <div class="mt-3">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Found:
                        <strong>{{ $unprintedTransmittals->count() }} pending</strong> and
                        <strong>{{ $printedTransmittals->count() }} printed</strong> transmittals
                    </small>
                </div>
            </div>
        </div>

        <!-- Unprinted Transmittals -->
        @if ($filterStatus === 'all' || $filterStatus === 'unprinted')
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Pending Transmittals
                        <span class="badge bg-dark">{{ $unprintedTransmittals->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if ($unprintedTransmittals->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Transmittal No.</th>
                                        <th>Date</th>
                                        <th>Prepared By</th>
                                        <th>Unprinted Requests</th>
                                        <th>Total Amount</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($unprintedTransmittals as $transmittal)
                                        <tr>
                                            <td class="fw-bold">{{ $transmittal->transmittal_number }}</td>
                                            <td>{{ \Carbon\Carbon::parse($transmittal->transmittal_date)->format('M d, Y') }}
                                            </td>
                                            <td>{{ $transmittal->prepared_by }}</td>
                                            <td class="text-center">
                                                @if ($transmittal->unprinted_request_count > 0)
                                                    <span
                                                        class="badge bg-warning">{{ $transmittal->unprinted_request_count }}</span>
                                                @else
                                                    <span class="badge bg-success">All Printed</span>
                                                @endif
                                            </td>
                                            <td class="fw-bold text-success">₱
                                                {{ number_format($transmittal->total_amount, 2) }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    <button wire:click="viewTransmittal({{ $transmittal->id }})"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye me-1"></i> View
                                                    </button>
                                                    <button wire:click="deleteTransmittals({{ $transmittal->id }})"
                                                        wire:confirm="Are you sure do you want to delete this?"
                                                        class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash me-1"></i> Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <p class="text-muted">
                                @if ($search)
                                    No pending transmittals match your search criteria.
                                @else
                                    All transmittals have been printed.
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Printed Transmittals -->
        @if ($filterStatus === 'all' || $filterStatus === 'printed')
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-check-circle me-2"></i>Printed Transmittals
                        <span class="badge bg-dark">{{ $printedTransmittals->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if ($printedTransmittals->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Transmittal No.</th>
                                        <th>Date</th>
                                        <th>Prepared By</th>
                                        <th>Printed Requests</th>
                                        <th>Printed At</th>
                                        <th>Total Amount</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($printedTransmittals as $transmittal)
                                        <tr>
                                            <td class="fw-bold">{{ $transmittal->transmittal_number }}</td>
                                            <td>{{ \Carbon\Carbon::parse($transmittal->transmittal_date)->format('M d, Y') }}
                                            </td>
                                            <td>{{ $transmittal->prepared_by }}</td>
                                            <td class="text-center">
                                                <span
                                                    class="badge bg-success">{{ $transmittal->printed_request_count ?? $transmittal->budgetRequests->count() }}</span>
                                            </td>
                                            <td>
                                                @if ($transmittal->printed_at)
                                                    <span class="badge bg-secondary">
                                                        {{ \Carbon\Carbon::parse($transmittal->printed_at)->format('M d, Y h:i A') }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-warning">Not Printed</span>
                                                @endif
                                            </td>
                                            <td class="fw-bold text-success">₱
                                                {{ number_format($transmittal->total_amount, 2) }}</td>
                                            <td>
                                                <div class="btn-group">
                                                    <button wire:click="viewTransmittal({{ $transmittal->id }})"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye me-1"></i> View
                                                    </button>
                                                    <button wire:click="deleteTransmittals({{ $transmittal->id }})"
                                                        wire:confirm="Are you sure do you want to delete this?"
                                                        class="btn btn-sm btn-outline-danger">
                                                        <i class="fas fa-trash me-1"></i> Delete
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">
                                @if ($search || $filterDateFrom || $filterDateTo)
                                    No printed transmittals match your search criteria.
                                @else
                                    No printed transmittals yet. Print a transmittal to see it here.
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- Transmittal Details Modal -->
        @if ($showTransmittalModal && $selectedTransmittal)
            <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5)">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Transmittal Details -
                                {{ $selectedTransmittal->transmittal_number }}</h5>
                            <button type="button" wire:click="closeModal" class="btn-close btn-close-white"></button>
                        </div>
                        <div class="modal-body">
                            <div id="printable-area">
                                @include('livewire.admin.transmittal-print-template', [
                                    'transmittal' => $selectedTransmittal,
                                ])
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" wire:click="closeModal" class="btn btn-secondary">Close</button>
                            <button type="button" onclick="printModalContent()" class="btn btn-success"
                                wire:click="printTransmittal({{ $selectedTransmittal->id }})">
                                <i class="fas fa-print me-1"></i> Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            // Update particular text when dropdown changes
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('particulars-select')) {
                    const row = e.target.closest('tr');
                    const textSpan = row.querySelector('.particular-text');
                    const selectedValue = e.target.value;

                    if (textSpan) {
                        textSpan.textContent = selectedValue || '';
                    }
                }
            });

            // Store selected values before printing
            function prepareForPrint() {
                document.querySelectorAll('.particulars-select').forEach(select => {
                    const row = select.closest('tr');
                    const textSpan = row.querySelector('.particular-text');
                    if (textSpan) {
                        textSpan.textContent = select.value || '';
                    }
                });
            }

            // Print from modal
            function printModalContent() {
                prepareForPrint();

                const printWindow = window.open('', '_blank');
                const printableContent = document.getElementById('printable-area').innerHTML;

                printWindow.document.write(`
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <title>Transmittal - {{ $selectedTransmittal->transmittal_number ?? '' }}</title>
                        <meta charset="utf-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1">
                        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                        <style>
                            body { 
                                font-family: Arial, sans-serif; 
                                font-size: 12px;
                                margin: 0;
                                padding: 15px;
                                color: #000;
                            }
                            .print-header {
                                text-align: center;
                                margin-bottom: 20px;
                                border-bottom: 2px solid #000;
                                padding-bottom: 10px;
                            }
                            .print-header h3 {
                                margin: 0;
                                font-size: 18px;
                            }
                            .print-details {
                                margin-bottom: 15px;
                            }
                            .print-table {
                                width: 100%;
                                border-collapse: collapse;
                            }
                            .print-table th, .print-table td {
                                border: 1px solid #000;
                                padding: 6px;
                                text-align: left;
                            }
                            .print-table th {
                                background-color: #f8f9fa;
                                font-weight: bold;
                            }
                            .print-footer {
                                margin-top: 30px;
                                display: flex;
                                justify-content: space-between;
                            }
                            .signature-area {
                                border-top: 1px solid #000;
                                width: 200px;
                                padding-top: 5px;
                                text-align: center;
                            }
                            .particulars-select {
                                display: none !important;
                            }
                            .particular-text {
                                display: inline !important;
                            }
                            @media print {
                                body { margin: 0; padding: 15px; }
                                .page-break { page-break-before: always; }
                            }
                        </style>
                    </head>
                    <body>
                        ${printableContent}
                    </body>
                    </html>
                `);

                printWindow.document.close();

                setTimeout(() => {
                    printWindow.print();
                    printWindow.close();
                }, 250);
            }

            // Print directly from table
            document.addEventListener('livewire:init', () => {
                Livewire.on('print-transmittal', (transmittalId) => {
                    prepareForPrint();

                    const printArea = document.querySelector(`[data-transmittal-id="${transmittalId}"]`);
                    if (printArea) {
                        const printWindow = window.open('', '_blank');
                        const printableContent = printArea.innerHTML;

                        printWindow.document.write(`
                            <!DOCTYPE html>
                            <html>
                            <head>
                                <title>Transmittal - ${printArea.dataset.transmittalNumber || ''}</title>
                                <meta charset="utf-8">
                                <meta name="viewport" content="width=device-width, initial-scale=1">
                                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
                                <style>
                                    body { 
                                        font-family: Arial, sans-serif; 
                                        font-size: 12px;
                                        margin: 0;
                                        padding: 15px;
                                        color: #000;
                                    }
                                    .print-header {
                                        text-align: center;
                                        margin-bottom: 20px;
                                        border-bottom: 2px solid #000;
                                        padding-bottom: 10px;
                                    }
                                    .print-header h3 {
                                        margin: 0;
                                        font-size: 18px;
                                    }
                                    .print-details {
                                        margin-bottom: 15px;
                                    }
                                    .print-table {
                                        width: 100%;
                                        border-collapse: collapse;
                                    }
                                    .print-table th, .print-table td {
                                        border: 1px solid #000;
                                        padding: 6px;
                                        text-align: left;
                                    }
                                    .print-table th {
                                        background-color: #f8f9fa;
                                        font-weight: bold;
                                    }
                                    .print-footer {
                                        margin-top: 30px;
                                        display: flex;
                                        justify-content: space-between;
                                    }
                                    .signature-area {
                                        border-top: 1px solid #000;
                                        width: 200px;
                                        padding-top: 5px;
                                        text-align: center;
                                    }
                                    .particulars-select {
                                        display: none !important;
                                    }
                                    .particular-text {
                                        display: inline !important;
                                    }
                                    @media print {
                                        body { margin: 0; padding: 15px; }
                                        .page-break { page-break-before: always; }
                                    }
                                </style>
                            </head>
                            <body>
                                ${printableContent}
                            </body>
                            </html>
                        `);

                        printWindow.document.close();

                        setTimeout(() => {
                            printWindow.print();
                            printWindow.close();
                        }, 250);
                    }
                });
            });
        </script>
    @endpush

    <!-- Hidden Print Areas for each transmittal -->
    @foreach ($unprintedTransmittals as $transmittal)
        <div data-transmittal-id="{{ $transmittal->id }}"
            data-transmittal-number="{{ $transmittal->transmittal_number }}" style="display: none;">
            @include('livewire.admin.transmittal-print-template', [
                'transmittal' => $transmittal,
            ])
        </div>
    @endforeach
    @foreach ($printedTransmittals as $transmittal)
        <div data-transmittal-id="{{ $transmittal->id }}"
            data-transmittal-number="{{ $transmittal->transmittal_number }}" style="display: none;">
            @include('livewire.admin.transmittal-print-template', [
                'transmittal' => $transmittal,
            ])
        </div>
    @endforeach
</div>
