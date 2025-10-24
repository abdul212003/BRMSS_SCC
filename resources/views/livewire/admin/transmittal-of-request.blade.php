<div>
    <div class="container">
        <!-- Transmittal List -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Transmittals</h5>
            </div>
            <div class="card-body">
                @if ($transmittals->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Transmittal No.</th>
                                    <th>Date</th>
                                    <th>Prepared By</th>
                                    <th>No. of Requests</th>
                                    <th>Total Amount</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transmittals as $transmittal)
                                    <tr>
                                        <td class="fw-bold">{{ $transmittal->transmittal_number }}</td>
                                        <td>{{ \Carbon\Carbon::parse($transmittal->transmittal_date)->format('M d, Y') }}
                                        </td>
                                        <td>{{ $transmittal->prepared_by }}</td>
                                        <td class="text-center">
                                            <span class="badge bg-info">{{ $transmittal->request_count }}</span>
                                        </td>
                                        <td class="fw-bold text-success">₱
                                            {{ number_format($transmittal->total_amount, 2) }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <button wire:click="viewTransmittal({{ $transmittal->id }})"
                                                    class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye me-1"></i> View
                                                </button>
                                                <button wire:click="printTransmittal({{ $transmittal->id }})"
                                                    class="btn btn-sm btn-outline-success">
                                                    <i class="fas fa-print me-1"></i> Print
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
                        <p class="text-muted">No transmittals found. Approved requests will appear here automatically.
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Transmittal Details Modal -->
        @if ($showTransmittalModal && $selectedTransmittal)
            <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5)">
                <div class="modal-dialog modal-xl">
                    <div class="modal-content">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title">Transmittal Details - {{ $selectedTransmittal->transmittal_number }}
                            </h5>
                            <button type="button" wire:click="closeModal" class="btn-close btn-close-white"></button>
                        </div>
                        <div class="modal-body" id="printable-area">
                            @include('livewire.admin.transmittal-print-template', [
                                'transmittal' => $selectedTransmittal,
                            ])
                        </div>
                        <div class="modal-footer">
                            <button type="button" wire:click="closeModal" class="btn btn-secondary">Close</button>
                            <button type="button" onclick="printModalContent()" class="btn btn-success">
                                <i class="fas fa-print me-1"></i> Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Hidden Print Area -->
        @if ($selectedTransmittal)
            <div id="hidden-print-area" style="display: none;">
                @include('livewire.admin.transmittal-print-template', [
                    'transmittal' => $selectedTransmittal,
                ])
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            // Print from modal
            function printModalContent() {
                var printContents = document.getElementById('printable-area').innerHTML;
                var originalContents = document.body.innerHTML;

                document.body.innerHTML = printContents;
                window.print();
                document.body.innerHTML = originalContents;
                window.location.reload();
            }

            // Print directly from table
            document.addEventListener('livewire:init', () => {
                Livewire.on('print-transmittal', () => {
                    setTimeout(() => {
                        var printContents = document.getElementById('hidden-print-area').innerHTML;
                        var originalContents = document.body.innerHTML;

                        document.body.innerHTML = printContents;
                        window.print();
                        document.body.innerHTML = originalContents;
                        window.location.reload();
                    }, 100);
                });
            });
        </script>
    @endpush

    @push('styles')
        <style>
            @media print {
                body * {
                    visibility: hidden;
                }

                #printable-area,
                #printable-area *,
                #hidden-print-area,
                #hidden-print-area * {
                    visibility: visible;
                }

                #printable-area,
                #hidden-print-area {
                    position: absolute;
                    left: 0;
                    top: 0;
                    width: 100%;
                }

                .modal-header,
                .modal-footer,
                .btn,
                button {
                    display: none !important;
                }
            }
        </style>
    @endpush
</div>
