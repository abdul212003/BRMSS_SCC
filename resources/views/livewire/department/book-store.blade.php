<div>
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="mb-0">BOOKSTORE Budget Allocation Table</h2>
                    <div class="d-flex align-items-center">
                        <label for="school_year" class="me-2 text-white mb-0">School Year:</label>
                        <select wire:model.live="school_year" class="form-select form-select-sm" style="width: 150px;">
                            <option value="">All School Years</option>
                            @foreach ($this->getSchoolYears() as $year)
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
                <!-- Report Info Display -->
                @if ($report_year)
                    <div class="alert alert-info mb-3">
                        <strong>Report:</strong>
                        @if ($report_type === 'monthly' && $report_month)
                            BOOKSTORE Budget Report - {{ $months[$report_month] }} {{ $report_year }}
                            @if ($school_year)
                                (School Year: {{ $school_year }})
                            @endif
                        @else
                            @if ($school_year)
                                BOOKSTORE Annual Budget Report - School Year {{ $school_year }}
                            @else
                                BOOKSTORE Annual Budget Report - Year {{ $report_year }}
                            @endif
                        @endif
                    </div>
                @endif

                <div class="table-container">
                    <div class="d-flex justify-content-start mb-4">
                        @if ($school_year)
                            <div class="alert alert-info mb-0 py-2">
                                <strong>School Year:</strong> {{ $school_year }}
                            </div>
                        @endif
                    </div>

                    <table class="table table-bordered table-sm m-0">
                        <thead>
                            <tr class="table-info text-center">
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

                            <tr class="table-info text-center">
                                <th colspan="3">Approved Budget</th>
                                <td class="text-end">{{ $this->formatCurrency($this->getBOOKSTOREBudget()['asset']) }}
                                </td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getBOOKSTOREBudget()['office_supply']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getBOOKSTOREBudget()['postage']) }}
                                </td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getBOOKSTOREBudget()['printing']) }}
                                </td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getBOOKSTOREBudget()['reservation']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getBOOKSTOREBudget()['student_dev']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getBOOKSTOREBudget()['faculty_dev']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getBOOKSTOREBudget()['sem_training']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getBOOKSTOREBudget()['institutional_mem']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getBOOKSTOREBudget()['community_extension']) }}
                                </td>
                                <td class="text-end fw-bold">
                                    {{ $this->formatCurrency($this->getBOOKSTOREBudget()['total']) }}</td>
                            </tr>
                            <tr class="table-info text-center">
                                <th colspan="3">Less Disbursement</th>
                                {{-- @php $disbursementTotals = $this->getDisbursementTotals(); @endphp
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
                                <td class="text-end fw-bold">{{ $this->formatCurrency($disbursementTotals['total']) }}
                                </td> --}}
                            </tr>
                            <tr class="table-info text-center">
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
                                    <td class="text-center">{{ $disbursement->request_id }}</td>
                                    <td>{{ $disbursement->particulars }}</td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Asset/Furniture & Fixture')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            0.00
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Office/Instructional supplies')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            0.00
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Postage & Communication')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            0.00
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Printing')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            0.00
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Representation')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            0.00
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Student Development')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            0.00
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Faculty Development')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            0.00
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'SEM & Training')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            0.00
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Institutional Membership')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            0.00
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($disbursement->source_of_fund == 'Community Extension')
                                            {{ $this->formatCurrency($disbursement->total) }}
                                        @else
                                            0.00
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold">{{ $this->formatCurrency($disbursement->total) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center">No transactions recorded</td>
                                </tr>
                            @endforelse

                            <tr class="total-row">
                                <td colspan="3">Total Disbursement</td>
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
                                <td class="text-end fw-bold">{{ $this->formatCurrency($disbursementTotals['total']) }}
                                </td>
                            </tr>

                            <tr class="total-row">
                                <td colspan="3">Balance</td>
                                @php $remainingBalances = $this->getRemainingBalances(); @endphp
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
                                <td class="text-end fw-bold">{{ $this->formatCurrency($remainingBalances['total']) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
