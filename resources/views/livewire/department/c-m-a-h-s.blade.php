<div>
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">CMAHS Budget Allocation Table</h2>
                    <div class="d-flex align-items-center">
                        <label for="school_year" class="me-2 text-white mb-0">School Year:</label>
                        <select wire:model.live="school_year" class="form-select form-select-sm" style="width: 150px;">
                            <option value="">All School Years</option>
                            @foreach ($school_years as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Report Controls -->
                <div class="d-flex align-items-center mt-2">
                    <label for="report_type" class="me-2 text-white mb-0">Report Type:</label>
                    <select wire:model.live="report_type" class="form-select form-select-sm me-2" style="width: 120px;">
                        <option value="annual">Annual</option>
                        <option value="monthly">Monthly</option>
                    </select>

                    @if ($report_type === 'monthly')
                        <select wire:model.live="report_month" class="form-select form-select-sm me-2"
                            style="width: 130px;">
                            <option value="">Select Month</option>
                            @foreach ($months as $key => $month)
                                <option value="{{ $key }}">{{ $month }}</option>
                            @endforeach
                        </select>
                    @endif

                    <select wire:model.live="report_year" class="form-select form-select-sm me-2" style="width: 100px;">
                        <option value="">Year</option>
                        @foreach ($years as $schoolYearString)
                            <option value="{{ $schoolYearString }}">{{ $schoolYearString }}</option>
                        @endforeach
                    </select>

                    <button class="btn btn-success btn-sm" wire:click="generatePDF" wire:loading.attr="disabled"
                        @if (!$report_year) disabled @endif>
                        <span wire:loading.remove>📊 Generate PDF</span>
                        <span wire:loading>Generating...</span>
                    </button>
                </div>
            </div>

            <div class="card-body">
                <!-- Flash Messages -->
                @if (session()->has('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <!-- Report Info Display -->
                @if ($report_year)
                    <div class="alert alert-info mb-3">
                        <strong>Report:</strong>
                        @if ($report_type === 'monthly' && $report_month)
                            CMAHS Budget Report - {{ $months[$report_month] }} {{ $report_year }}
                            @if ($school_year)
                                (School Year: {{ $school_year }})
                            @endif
                        @else
                            @if ($school_year)
                                CMAHS Annual Budget Report - School Year {{ $school_year }}
                            @else
                                CMAHS Annual Budget Report - Year {{ $report_year }}
                            @endif
                        @endif
                    </div>
                @endif

                <div class="table-container" style="overflow-x: auto;">
                    <div class="d-flex justify-content-start mb-4">
                        @if ($school_year)
                            <div class="alert alert-info mb-0 py-2">
                                <strong>School Year:</strong> {{ $school_year }}
                            </div>
                        @endif
                    </div>

                    <table class="table table-bordered table-sm table-hover m-0">
                        <thead>
                            <tr class="table-primary text-center align-middle">
                                <th colspan="3"></th>
                                <th>Asset/Furniture & Fixture</th>
                                <th>Office/Instructional supplies</th>
                                <th>Postage & Communication</th>
                                <th>Printing</th>
                                <th>Representation</th>
                                <th>Student Development</th>
                                <th>Faculty Development</th>
                                <th>Sem & Training</th>
                                <th>Institutional Membership</th>
                                <th>Community Extension</th>
                                <th>Total</th>
                            </tr>

                            <tr class="table-success text-center align-middle fw-bold">
                                <th colspan="3">Approved Budget</th>
                                <td class="text-end">{{ $this->formatCurrency($budget['asset']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($budget['office_supply']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($budget['postage']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($budget['printing']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($budget['reservation']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($budget['student_dev']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($budget['faculty_dev']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($budget['sem_training']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($budget['institutional_mem']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($budget['community_extension']) }}</td>
                                <td class="text-end fw-bold bg-success text-white">
                                    {{ $this->formatCurrency($budget['total']) }}</td>
                            </tr>

                            <tr class="table-warning text-center align-middle fw-bold">
                                <th colspan="3">Less Disbursement</th>
                                {{-- <td class="text-end">{{ $this->formatCurrency($disbursementTotals['asset']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['office_supply']) }}
                                </td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['postage']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['printing']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['reservation']) }}
                                </td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['student_dev']) }}
                                </td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['faculty_dev']) }}
                                </td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['sem_training']) }}
                                </td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($disbursementTotals['institutional_mem']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($disbursementTotals['community_extension']) }}</td>
                                <td class="text-end fw-bold bg-warning">
                                    {{ $this->formatCurrency($disbursementTotals['total']) }}</td> --}}
                            </tr>

                            <tr class="table-info text-center align-middle">
                                <th>No.</th>
                                <th>Reference No.</th>
                                <th>Particular</th>
                                <th colspan="11"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($disbursements as $index => $disbursement)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td class="text-center"><strong>{{ $disbursement->request_id }}</strong></td>
                                    <td>{{ $disbursement->particulars }}</td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Asset/Furniture & Fixture')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Office/Instructional supplies')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Postage & Communication')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Printing')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Representation')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Student Development')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Faculty Development')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'SEM & Training')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Institutional Membership')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Community Extension')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold bg-light">
                                        {{ $this->formatCurrency($disbursement->total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center py-4">
                                        @if ($report_year)
                                            <div class="text-muted">
                                                <i class="bi bi-inbox"></i>
                                                <p class="mb-0 mt-2">No disbursement transactions recorded</p>
                                            </div>
                                        @else
                                            <div class="text-muted">
                                                <i class="bi bi-exclamation-circle"></i>
                                                <p class="mb-0 mt-2">Please select a Year to view transactions</p>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse

                            <tr class="table-secondary fw-bold">
                                <td colspan="3" class="text-center">Total Disbursement</td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['asset']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['office_supply']) }}
                                </td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['postage']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['printing']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['reservation']) }}
                                </td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['student_dev']) }}
                                </td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['faculty_dev']) }}
                                </td>
                                <td class="text-end">{{ $this->formatCurrency($disbursementTotals['sem_training']) }}
                                </td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($disbursementTotals['institutional_mem']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($disbursementTotals['community_extension']) }}</td>
                                <td class="text-end fw-bold bg-secondary text-white">
                                    {{ $this->formatCurrency($disbursementTotals['total']) }}</td>
                            </tr>

                            <tr class="table-info fw-bold fs-6">
                                <td colspan="3" class="text-center">Balance</td>
                                <td class="text-end">{{ $this->formatCurrency($remainingBalances['asset']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($remainingBalances['office_supply']) }}
                                </td>
                                <td class="text-end">{{ $this->formatCurrency($remainingBalances['postage']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($remainingBalances['printing']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($remainingBalances['reservation']) }}
                                </td>
                                <td class="text-end">{{ $this->formatCurrency($remainingBalances['student_dev']) }}
                                </td>
                                <td class="text-end">{{ $this->formatCurrency($remainingBalances['faculty_dev']) }}
                                </td>
                                <td class="text-end">{{ $this->formatCurrency($remainingBalances['sem_training']) }}
                                </td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($remainingBalances['institutional_mem']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($remainingBalances['community_extension']) }}</td>
                                <td class="text-end fw-bold bg-info text-white">
                                    {{ $this->formatCurrency($remainingBalances['total']) }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if ($report_year && $remainingBalances['total'] < 0)
                    <div class="alert alert-danger mt-3">
                        <strong>⚠️ Warning:</strong> Total disbursements exceed the approved budget by
                        {{ $this->formatCurrency(abs($remainingBalances['total'])) }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
