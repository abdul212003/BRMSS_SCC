<div>
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">{{ $department_name }} Budget Allocation Table</h2>
                    <div class="d-flex align-items-center">
                        <label for="school_year" class="me-2 text-white mb-0">School Year:</label>
                        <select wire:model.live="school_year" class="form-select form-select-sm" style="width: 150px;">
                            <option value="">Select School Year</option>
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

                    <select wire:model.live="report_year" class="form-select form-select-sm me-2" style="width: 150px;">
                        <option value="">Select Year</option>
                        @foreach ($years as $startYear => $schoolYearString)
                            <option value="{{ $startYear }}">{{ $schoolYearString }}</option>
                        @endforeach
                    </select>

                    <button class="btn btn-success btn-sm" wire:click="generatePDF" wire:loading.attr="disabled"
                        @if (!$school_year) disabled @endif>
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

                <!-- Warning when no school year is selected -->
                @if (!$school_year)
                    <div class="alert alert-warning mb-3">
                        <strong>⚠️ Note:</strong> Please select a School Year to view the approved budget and
                        disbursements for that specific year.
                    </div>
                @endif

                <!-- Report Info Display -->
                @if ($school_year)
                    <div class="alert alert-info mb-3">
                        <strong>📋 Current View:</strong>
                        @if ($report_type === 'monthly' && $report_month && $report_year)
                            {{ $department_name }} Budget Report - {{ $months[$report_month] }} {{ $report_year }}
                            (School Year: {{ $school_year }})
                        @else
                            {{ $department_name }} Annual Budget Report - School Year {{ $school_year }}
                        @endif
                    </div>
                @endif

                <div class="table-container" style="overflow-x: auto;">
                    @if ($school_year)
                        <div class="d-flex justify-content-start mb-3">
                            <div class="badge bg-primary fs-6 py-2 px-3">
                                <strong>School Year:</strong> {{ $school_year }}
                            </div>
                            <div class="badge bg-secondary fs-6 py-2 px-3 ms-2">
                                <strong>Department:</strong> {{ $department_name }}
                            </div>
                        </div>
                    @endif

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
                                <td class="text-end">₱{{ $this->formatCurrency($budget['asset']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($budget['office_supply']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($budget['postage']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($budget['printing']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($budget['reservation']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($budget['student_dev']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($budget['faculty_dev']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($budget['sem_training']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($budget['institutional_mem']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($budget['community_extension']) }}</td>
                                <td class="text-end fw-bold bg-success text-white">
                                    ₱{{ $this->formatCurrency($budget['total']) }}</td>
                            </tr>

                            <tr class="table-warning text-center align-middle fw-bold">
                                <th colspan="3">Less Disbursement</th>
                                {{-- <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['asset']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['office_supply']) }}
                                </td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['postage']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['printing']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['reservation']) }}
                                </td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['student_dev']) }}
                                </td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['faculty_dev']) }}
                                </td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['sem_training']) }}
                                </td>
                                <td class="text-end">
                                    ₱{{ $this->formatCurrency($disbursementTotals['institutional_mem']) }}</td>
                                <td class="text-end">
                                    ₱{{ $this->formatCurrency($disbursementTotals['community_extension']) }}</td>
                                <td class="text-end fw-bold bg-warning">
                                    ₱{{ $this->formatCurrency($disbursementTotals['total']) }}</td> --}}
                            </tr>

                            <tr class="table-info text-center align-middle">
                                <th>No.</th>
                                <th>Reference No.</th>
                                <th>Particular</th>
                                <th colspan="11">Disbursement Details</th>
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
                                            ₱{{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Office/Instructional supplies')
                                            ₱{{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Postage & Communication')
                                            ₱{{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Printing')
                                            ₱{{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Representation')
                                            ₱{{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Student Development')
                                            ₱{{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Faculty Development')
                                            ₱{{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'SEM & Training')
                                            ₱{{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Institutional Membership')
                                            ₱{{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Community Extension')
                                            ₱{{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold bg-light">
                                        ₱{{ $this->formatCurrency($disbursement->total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center py-4">
                                        @if ($school_year)
                                            <div class="text-muted">
                                                <i class="bi bi-inbox"></i>
                                                <p class="mb-0 mt-2">No disbursement transactions recorded for School
                                                    Year {{ $school_year }}</p>
                                            </div>
                                        @else
                                            <div class="text-muted">
                                                <i class="bi bi-exclamation-circle"></i>
                                                <p class="mb-0 mt-2">Please select a School Year to view transactions
                                                </p>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse

                            <tr class="table-secondary fw-bold">
                                <td colspan="3" class="text-center">Total Disbursement</td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['asset']) }}</td>
                                <td class="text-end">
                                    ₱{{ $this->formatCurrency($disbursementTotals['office_supply']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['postage']) }}</td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['printing']) }}
                                </td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['reservation']) }}
                                </td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['student_dev']) }}
                                </td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['faculty_dev']) }}
                                </td>
                                <td class="text-end">₱{{ $this->formatCurrency($disbursementTotals['sem_training']) }}
                                </td>
                                <td class="text-end">
                                    ₱{{ $this->formatCurrency($disbursementTotals['institutional_mem']) }}</td>
                                <td class="text-end">
                                    ₱{{ $this->formatCurrency($disbursementTotals['community_extension']) }}</td>
                                <td class="text-end fw-bold bg-secondary text-white">
                                    ₱{{ $this->formatCurrency($disbursementTotals['total']) }}</td>
                            </tr>

                            <tr class="table-info fw-bold fs-6">
                                <td colspan="3" class="text-center">Remaining Balance</td>
                                <td
                                    class="text-end {{ $remainingBalances['asset'] < 0 ? 'text-danger' : 'text-success' }}">
                                    ₱{{ $this->formatCurrency($remainingBalances['asset']) }}
                                </td>
                                <td
                                    class="text-end {{ $remainingBalances['office_supply'] < 0 ? 'text-danger' : 'text-success' }}">
                                    ₱{{ $this->formatCurrency($remainingBalances['office_supply']) }}
                                </td>
                                <td
                                    class="text-end {{ $remainingBalances['postage'] < 0 ? 'text-danger' : 'text-success' }}">
                                    ₱{{ $this->formatCurrency($remainingBalances['postage']) }}
                                </td>
                                <td
                                    class="text-end {{ $remainingBalances['printing'] < 0 ? 'text-danger' : 'text-success' }}">
                                    ₱{{ $this->formatCurrency($remainingBalances['printing']) }}
                                </td>
                                <td
                                    class="text-end {{ $remainingBalances['reservation'] < 0 ? 'text-danger' : 'text-success' }}">
                                    ₱{{ $this->formatCurrency($remainingBalances['reservation']) }}
                                </td>
                                <td
                                    class="text-end {{ $remainingBalances['student_dev'] < 0 ? 'text-danger' : 'text-success' }}">
                                    ₱{{ $this->formatCurrency($remainingBalances['student_dev']) }}
                                </td>
                                <td
                                    class="text-end {{ $remainingBalances['faculty_dev'] < 0 ? 'text-danger' : 'text-success' }}">
                                    ₱{{ $this->formatCurrency($remainingBalances['faculty_dev']) }}
                                </td>
                                <td
                                    class="text-end {{ $remainingBalances['sem_training'] < 0 ? 'text-danger' : 'text-success' }}">
                                    ₱{{ $this->formatCurrency($remainingBalances['sem_training']) }}
                                </td>
                                <td
                                    class="text-end {{ $remainingBalances['institutional_mem'] < 0 ? 'text-danger' : 'text-success' }}">
                                    ₱{{ $this->formatCurrency($remainingBalances['institutional_mem']) }}
                                </td>
                                <td
                                    class="text-end {{ $remainingBalances['community_extension'] < 0 ? 'text-danger' : 'text-success' }}">
                                    ₱{{ $this->formatCurrency($remainingBalances['community_extension']) }}
                                </td>
                                <td
                                    class="text-end fw-bold {{ $remainingBalances['total'] < 0 ? 'bg-danger text-white' : 'bg-info text-white' }}">
                                    ₱{{ $this->formatCurrency($remainingBalances['total']) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                @if ($school_year && $remainingBalances['total'] < 0)
                    <div class="alert alert-danger mt-3">
                        <strong>⚠️ Warning:</strong> Total disbursements exceed the approved budget by
                        ₱{{ $this->formatCurrency(abs($remainingBalances['total'])) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <style>
        .table-container {
            max-width: 100%;
            overflow-x: auto;
        }

        .table th,
        .table td {
            white-space: nowrap;
            vertical-align: middle;
        }

        .table td.text-end {
            font-family: 'Courier New', monospace;
        }
    </style>
</div>
