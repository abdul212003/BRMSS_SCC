<div>
    <div class="container mt-4">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white text-center">
                <h2 class="mb-0">Budget History - Current Budget Allocations</h2>
            </div>
            <div class="card-body">
                <!-- Filters -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <label for="department-filter" class="form-label">Filter by Department:</label>
                        <select id="department-filter" class="form-select" wire:model.live="selectedDepartment">
                            <option value="">All Departments</option>
                            @foreach ($departments as $dept)
                                <option value="{{ $dept }}">{{ $dept }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="school-year-filter" class="form-label">Filter by School Year:</label>
                        <select id="school-year-filter" class="form-select" wire:model.live="selectedSchoolYear">
                            <option value="">All School Years</option>
                            @foreach ($schoolYears as $year)
                                <option value="{{ $year }}">{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button class="btn btn-outline-secondary" wire:click="clearFilters">
                            Clear Filters
                        </button>
                    </div>
                </div>

                <!-- Total Budget Summary -->
                <div class="alert alert-info mb-3">
                    <h5 class="mb-0">Total Budget Allocation:
                        <strong>₱ {{ $this->formatCurrency($this->calculateTotalBudget()) }}</strong>
                    </h5>
                </div>

                @if (count($budgetHistories) > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-sm">
                            <thead class="table-info">
                                <tr>
                                    <th>Department</th>
                                    <th>School Year</th>
                                    <th>Asset/Furniture</th>
                                    <th>Office Supplies</th>
                                    <th>Postage & Comm</th>
                                    <th>Printing</th>
                                    <th>Representation</th>
                                    <th>Student Dev</th>
                                    <th>Faculty Dev</th>
                                    <th>SEM Training</th>
                                    <th>Institutional Mem</th>
                                    <th>Community Ext</th>
                                    <th>Total</th>
                                    <th>Last Updated</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($budgetHistories as $history)
                                    <tr>
                                        <td class="fw-bold">{{ $history->department }}</td>
                                        <td>{{ $history->school_year }}</td>
                                        <td class="text-end">{{ $this->formatCurrency($history->asset) }}</td>
                                        <td class="text-end">{{ $this->formatCurrency($history->office_supply) }}</td>
                                        <td class="text-end">{{ $this->formatCurrency($history->postage) }}</td>
                                        <td class="text-end">{{ $this->formatCurrency($history->printing) }}</td>
                                        <td class="text-end">{{ $this->formatCurrency($history->reservation) }}</td>
                                        <td class="text-end">{{ $this->formatCurrency($history->student_dev) }}</td>
                                        <td class="text-end">{{ $this->formatCurrency($history->faculty_dev) }}</td>
                                        <td class="text-end">{{ $this->formatCurrency($history->sem_training) }}</td>
                                        <td class="text-end">{{ $this->formatCurrency($history->institutional_mem) }}
                                        </td>
                                        <td class="text-end">{{ $this->formatCurrency($history->community_extension) }}
                                        </td>
                                        <td class="text-end fw-bold">{{ $this->formatCurrency($history->total) }}</td>
                                        <td>{{ $history->updated_at->format('M d, Y h:i A') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-warning">
                                <tr>
                                    <td colspan="2" class="text-end fw-bold">Grand Total:</td>
                                    <td class="text-end fw-bold">
                                        {{ $this->formatCurrency($budgetHistories->sum('asset')) }}</td>
                                    <td class="text-end fw-bold">
                                        {{ $this->formatCurrency($budgetHistories->sum('office_supply')) }}</td>
                                    <td class="text-end fw-bold">
                                        {{ $this->formatCurrency($budgetHistories->sum('postage')) }}</td>
                                    <td class="text-end fw-bold">
                                        {{ $this->formatCurrency($budgetHistories->sum('printing')) }}</td>
                                    <td class="text-end fw-bold">
                                        {{ $this->formatCurrency($budgetHistories->sum('reservation')) }}</td>
                                    <td class="text-end fw-bold">
                                        {{ $this->formatCurrency($budgetHistories->sum('student_dev')) }}</td>
                                    <td class="text-end fw-bold">
                                        {{ $this->formatCurrency($budgetHistories->sum('faculty_dev')) }}</td>
                                    <td class="text-end fw-bold">
                                        {{ $this->formatCurrency($budgetHistories->sum('sem_training')) }}</td>
                                    <td class="text-end fw-bold">
                                        {{ $this->formatCurrency($budgetHistories->sum('institutional_mem')) }}</td>
                                    <td class="text-end fw-bold">
                                        {{ $this->formatCurrency($budgetHistories->sum('community_extension')) }}</td>
                                    <td class="text-end fw-bold">
                                        {{ $this->formatCurrency($budgetHistories->sum('total')) }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        No budget history found.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
