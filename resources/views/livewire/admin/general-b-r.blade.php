<div>
    <div class="container-fluid px-4 py-4">
        <!-- Header Section -->
        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h1 class="h3 mb-1 text-primary fw-bold">General Budget Allocation</h1>

                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-success btn-lg shadow-sm" wire:click="openSetBudgetModal">
                        <i class="bi bi-plus-circle me-2"></i>Set Budget Values
                    </button>
                    <button class="btn btn-outline-danger btn-lg" wire:click="clearTable"
                        wire:confirm="Are you sure you want to clear the table?">
                        <i class="bi bi-trash me-2"></i>Clear Table
                    </button>
                </div>
            </div>

            @if (session()->has('message'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>
                    {{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        <!-- Budget Table Card -->
        <div class="card shadow-lg border-0 rounded-3">
            <div class="card-header bg-gradient text-white py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-table me-2"></i>Budget Allocation Overview
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover budget-table mb-0" id="budgetTable">
                        <thead class="table-header sticky-top">
                            <tr>
                                <th class="department-col">Department</th>
                                <th class="text-end">Set Budget</th>
                                <th class="text-end">Asset/Furniture</th>
                                <th class="text-end">Office Supplies</th>
                                <th class="text-end">Postage</th>
                                <th class="text-end">Printing</th>
                                <th class="text-end">Representation</th>
                                <th class="text-end">Student Dev.</th>
                                <th class="text-end">Faculty Dev.</th>
                                <th class="text-end">SEM Training</th>
                                <th class="text-end">Membership</th>
                                <th class="text-end">Extension</th>
                                <th class="text-center">School Year</th>
                                <th class="text-end total-col">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Approved Budget Row -->
                            @php
                                $allDepartments = [
                                    'CSW',
                                    'OSAS',
                                    'HSU',
                                    'GTSU',
                                    'COA',
                                    'CAS',
                                    'CTE',
                                    'CBA',
                                    'CMAHS',
                                    'CCIS',
                                    'CTHEO',
                                    'ETD',
                                    'JHS',
                                    'SHS',
                                    'CECD',
                                    'NSTP',
                                    'RESEARCH',
                                    'EXTENSION',
                                    'TORCH',
                                    'SOUTHERNCOLLEGIAN',
                                    'HIGHCOURIER',
                                    'PRESIDENTOFFICE',
                                    'VPAA',
                                    'HRDO',
                                    'SRSU',
                                    'BFSU',
                                    'ITSU',
                                    'TSU',
                                    'HOUSING',
                                    'BOOKSTORE',
                                    'GSU',
                                ];
                                $approvedTotals = $this->calculateDivisionTotals($allDepartments);
                            @endphp>
                            <!-- Approved Budget Row -->
                            <tr class="approved-budget-row">
                                <td class="fw-bold fs-5">
                                    <i class="bi bi-clipboard-check text-primary me-2"></i>Approved Budget
                                </td>
                                <td class="text-end fw-semibold">
                                    {{ $this->formatCurrency($this->approvedTotals['set_budget']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($this->approvedTotals['asset']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($this->approvedTotals['office']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($this->approvedTotals['postage']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($this->approvedTotals['printing']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->approvedTotals['representation']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($this->approvedTotals['student']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($this->approvedTotals['faculty']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($this->approvedTotals['sem']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->approvedTotals['institutional']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($this->approvedTotals['community']) }}
                                </td>
                                <td class="text-center">—</td>
                                <td class="text-end fw-bold text-primary">
                                    {{ $this->formatCurrency($this->approvedTotals['total']) }}</td>
                            </tr>

                            <!-- Academic Division -->
                            @php
                                $academicDepts = [
                                    'CSW',
                                    'OSAS',
                                    'HSU',
                                    'GTSU',
                                    'COA',
                                    'CAS',
                                    'CTE',
                                    'CBA',
                                    'CMAHS',
                                    'CCIS',
                                    'CTHEO',
                                    'ETD',
                                    'JHS',
                                    'SHS',
                                    'CECD',
                                    'NSTP',
                                    'RESEARCH',
                                    'EXTENSION',
                                    'TORCH',
                                    'SOUTHERNCOLLEGIAN',
                                    'HIGHCOURIER',
                                ];
                                $academicTotals = $this->calculateDivisionTotals($academicDepts);
                            @endphp>
                            <tr class="division-row academic-division">
                                <td class="fw-bold fs-5">
                                    <i class="bi bi-mortarboard-fill text-success me-2"></i>Academic Division
                                </td>
                                <td class="text-end fw-semibold">
                                    {{ $this->formatCurrency($academicTotals['set_budget']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($academicTotals['asset']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($academicTotals['office']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($academicTotals['postage']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($academicTotals['printing']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($academicTotals['representation']) }}
                                </td>
                                <td class="text-end">{{ $this->formatCurrency($academicTotals['student']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($academicTotals['faculty']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($academicTotals['sem']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($academicTotals['institutional']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($academicTotals['community']) }}</td>
                                <td class="text-center">—</td>
                                <td class="text-end fw-bold text-success">
                                    {{ $this->formatCurrency($academicTotals['total']) }}</td>
                            </tr>

                            <!-- Academic Department Rows -->
                            @foreach ($academicDepts as $dept)
                                @php $budget = $this->getDepartmentBudget($dept); @endphp
                                <tr class="department-row">
                                    <td class="ps-4">
                                        <span class="badge bg-light text-dark me-2">{{ $dept }}</span>
                                    </td>
                                    <td class="text-end budget-cell"
                                        wire:click="editBudget('{{ $dept }}','{{ $budget['school_year'] ?? '' }}')"
                                        title="Click to edit">
                                        {{ $this->formatCurrency($budget['total'] ?? 0) }}
                                    </td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['asset'] ?? 0) }}</td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['office_supply'] ?? 0) }}
                                    </td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['postage'] ?? 0) }}</td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['printing'] ?? 0) }}</td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['reservation'] ?? 0) }}</td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['student_dev'] ?? 0) }}</td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['faculty_dev'] ?? 0) }}</td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['sem_training'] ?? 0) }}</td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['institutional_mem'] ?? 0) }}
                                    </td>
                                    <td class="text-end">
                                        {{ $this->formatCurrency($budget['community_extension'] ?? 0) }}</td>
                                    <td class="text-center"><span
                                            class="badge bg-secondary">{{ $budget['school_year'] ?? '—' }}</span></td>
                                    <td class="text-end fw-semibold">{{ $this->formatCurrency($budget['total'] ?? 0) }}
                                    </td>
                                </tr>
                            @endforeach

                            <!-- Admin Division -->
                            @php
                                $adminDepts = [
                                    'PRESIDENTOFFICE',
                                    'VPAA',
                                    'HRDO',
                                    'SRSU',
                                    'BFSU',
                                    'ITSU',
                                    'TSU',
                                    'HOUSING',
                                    'BOOKSTORE',
                                    'GSU',
                                ];
                                $adminTotals = $this->calculateDivisionTotals($adminDepts);
                            @endphp>
                            <tr class="division-row admin-division">
                                <td class="fw-bold fs-5">
                                    <i class="bi bi-building text-info me-2"></i>Admin Division
                                </td>
                                <td class="text-end fw-semibold">
                                    {{ $this->formatCurrency($adminTotals['set_budget']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($adminTotals['asset']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($adminTotals['office']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($adminTotals['postage']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($adminTotals['printing']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($adminTotals['representation']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($adminTotals['student']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($adminTotals['faculty']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($adminTotals['sem']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($adminTotals['institutional']) }}</td>
                                <td class="text-end">{{ $this->formatCurrency($adminTotals['community']) }}</td>
                                <td class="text-center">—</td>
                                <td class="text-end fw-bold text-info">
                                    {{ $this->formatCurrency($adminTotals['total']) }}</td>
                            </tr>

                            <!-- Admin Department Rows -->
                            @foreach ($adminDepts as $dept)
                                @php $budget = $this->getDepartmentBudget($dept); @endphp
                                <tr class="department-row">
                                    <td class="ps-4">
                                        <span class="badge bg-light text-dark me-2">{{ $dept }}</span>
                                    </td>
                                    <td class="text-end budget-cell"
                                        wire:click="editBudget('{{ $dept }}','{{ $budget['school_year'] ?? '' }}')"
                                        title="Click to edit">
                                        {{ $this->formatCurrency($budget['total'] ?? 0) }}
                                    </td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['asset'] ?? 0) }}</td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['office_supply'] ?? 0) }}
                                    </td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['postage'] ?? 0) }}</td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['printing'] ?? 0) }}</td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['reservation'] ?? 0) }}</td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['student_dev'] ?? 0) }}</td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['faculty_dev'] ?? 0) }}</td>
                                    <td class="text-end">{{ $this->formatCurrency($budget['sem_training'] ?? 0) }}
                                    </td>
                                    <td class="text-end">
                                        {{ $this->formatCurrency($budget['institutional_mem'] ?? 0) }}</td>
                                    <td class="text-end">
                                        {{ $this->formatCurrency($budget['community_extension'] ?? 0) }}</td>
                                    <td class="text-center"><span
                                            class="badge bg-secondary">{{ $budget['school_year'] ?? '—' }}</span></td>
                                    <td class="text-end fw-semibold">
                                        {{ $this->formatCurrency($budget['total'] ?? 0) }}</td>
                                </tr>
                            @endforeach

                            <!-- Summary Rows -->
                            <tr class="summary-row total-disbursement">
                                <td class="fw-bold fs-5">
                                    <i class="bi bi-cash-stack text-warning me-2"></i>Total Disbursement
                                </td>
                                <td class="text-end fw-bold">
                                    {{ $this->formatCurrency($approvedTotals['set_budget']) }}</td>
                                <td class="text-end fw-bold">{{ $this->formatCurrency($approvedTotals['asset']) }}
                                </td>
                                <td class="text-end fw-bold">{{ $this->formatCurrency($approvedTotals['office']) }}
                                </td>
                                <td class="text-end fw-bold">{{ $this->formatCurrency($approvedTotals['postage']) }}
                                </td>
                                <td class="text-end fw-bold">{{ $this->formatCurrency($approvedTotals['printing']) }}
                                </td>
                                <td class="text-end fw-bold">
                                    {{ $this->formatCurrency($approvedTotals['representation']) }}</td>
                                <td class="text-end fw-bold">{{ $this->formatCurrency($approvedTotals['student']) }}
                                </td>
                                <td class="text-end fw-bold">{{ $this->formatCurrency($approvedTotals['faculty']) }}
                                </td>
                                <td class="text-end fw-bold">{{ $this->formatCurrency($approvedTotals['sem']) }}</td>
                                <td class="text-end fw-bold">
                                    {{ $this->formatCurrency($approvedTotals['institutional']) }}</td>
                                <td class="text-end fw-bold">{{ $this->formatCurrency($approvedTotals['community']) }}
                                </td>
                                <td class="text-center">—</td>
                                <td class="text-end fw-bold fs-5 text-warning">
                                    {{ $this->formatCurrency($approvedTotals['total']) }}</td>
                            </tr>
                            <!-- Balance Row - Now shows actual calculated balance -->
                            {{-- @php
                                $balanceTotals = $this->calculateBalanceTotals();
                            @endphp
                            <tr class="summary-row balance-row">
                                <td class="fw-bold fs-5">
                                    <i class="bi bi-wallet2 text-success me-2"></i>Balance
                                </td>
                                <td
                                    class="text-end fw-bold {{ $balanceTotals['set_budget'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $this->formatCurrency($balanceTotals['set_budget']) }}
                                </td>
                                <td
                                    class="text-end fw-bold {{ $balanceTotals['asset'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $this->formatCurrency($balanceTotals['asset']) }}
                                </td>
                                <td
                                    class="text-end fw-bold {{ $balanceTotals['office'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $this->formatCurrency($balanceTotals['office']) }}
                                </td>
                                <td
                                    class="text-end fw-bold {{ $balanceTotals['postage'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $this->formatCurrency($balanceTotals['postage']) }}
                                </td>
                                <td
                                    class="text-end fw-bold {{ $balanceTotals['printing'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $this->formatCurrency($balanceTotals['printing']) }}
                                </td>
                                <td
                                    class="text-end fw-bold {{ $balanceTotals['representation'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $this->formatCurrency($balanceTotals['representation']) }}
                                </td>
                                <td
                                    class="text-end fw-bold {{ $balanceTotals['student'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $this->formatCurrency($balanceTotals['student']) }}
                                </td>
                                <td
                                    class="text-end fw-bold {{ $balanceTotals['faculty'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $this->formatCurrency($balanceTotals['faculty']) }}
                                </td>
                                <td
                                    class="text-end fw-bold {{ $balanceTotals['sem'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $this->formatCurrency($balanceTotals['sem']) }}
                                </td>
                                <td
                                    class="text-end fw-bold {{ $balanceTotals['institutional'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $this->formatCurrency($balanceTotals['institutional']) }}
                                </td>
                                <td
                                    class="text-end fw-bold {{ $balanceTotals['community'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $this->formatCurrency($balanceTotals['community']) }}
                                </td>
                                <td class="text-center">—</td>
                                <td
                                    class="text-end fw-bold fs-5 {{ $balanceTotals['total'] >= 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $this->formatCurrency($balanceTotals['total']) }}
                                </td>
                            </tr> --}}
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Budget Modal -->
    @if ($showModal)
        <div class="modal fade show d-block" style="background: rgba(0,0,0,0.6);" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content border-0 shadow-lg">
                    <div class="modal-header bg-gradient text-white border-0">
                        <h5 class="modal-title fw-semibold">
                            <i class="bi bi-pencil-square me-2"></i>
                            {{ $isEditMode ? 'Edit Budget Values' : 'Set Budget Values' }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" wire:click="closeModal"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="department-select" class="form-label fw-semibold">
                                    <i class="bi bi-building me-1"></i>Department
                                </label>
                                <select id="department-select" class="form-select form-select-lg"
                                    wire:model="department">
                                    <option value="" disabled selected>— Select Department —</option>
                                    <option value="BFSU">BFSU</option>
                                    <option value="BOOKSTORE">BOOKSTORE</option>
                                    <option value="CAS">CAS</option>
                                    <option value="CBA">CBA</option>
                                    <option value="CCIS">CCIS</option>
                                    <option value="CECD">CECD</option>
                                    <option value="CMAHS">CMAHS</option>
                                    <option value="COA">COA</option>
                                    <option value="CTE">CTE</option>
                                    <option value="CSW">CSW</option>
                                    <option value="CTHEO">CTHEO</option>
                                    <option value="ETD">ETD</option>
                                    <option value="EXTENSION">EXTENSION</option>
                                    <option value="GSU">GSU</option>
                                    <option value="GTSU">GTSU</option>
                                    <option value="HIGHCOURIER">HIGH COURIER</option>
                                    <option value="HRDO">HRDO</option>
                                    <option value="HSU">HSU</option>
                                    <option value="HOUSING">HOUSING</option>
                                    <option value="ITSU">ITSU</option>
                                    <option value="JHS">JHS</option>
                                    <option value="NSTP">NSTP</option>
                                    <option value="OSAS">OSAS</option>
                                    <option value="PRESIDENTOFFICE">PRESIDENT OFFICE</option>
                                    <option value="RESEARCH">RESEARCH</option>
                                    <option value="SOUTHERNCOLLEGIAN">SOUTHERN COLLEGIAN</option>
                                    <option value="SHS">SHS</option>
                                    <option value="SRSU">SRSU</option>
                                    <option value="TORCH">TORCH</option>
                                    <option value="TSU">TSU</option>
                                    <option value="VPAA">VPAA</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">
                                    <i class="bi bi-calendar-range me-1"></i>School Year
                                </label>
                                <input type="text" class="form-control form-control-lg" wire:model="school_year"
                                    placeholder="e.g., 2023-2024">
                            </div>

                            <div class="col-12">
                                <hr class="my-2">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Asset/Furniture & Fixture</label>
                                <input type="number" class="form-control" wire:model="asset" step="0.01"
                                    min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Office/Instructional Supplies</label>
                                <input type="number" class="form-control" wire:model="office_supply" step="0.01"
                                    min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Postage & Communication</label>
                                <input type="number" class="form-control" wire:model="postage" step="0.01"
                                    min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Printing</label>
                                <input type="number" class="form-control" wire:model="printing" step="0.01"
                                    min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Representation</label>
                                <input type="number" class="form-control" wire:model="reservation" step="0.01"
                                    min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Student Development</label>
                                <input type="number" class="form-control" wire:model="student_dev" step="0.01"
                                    min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Faculty Development</label>
                                <input type="number" class="form-control" wire:model="faculty_dev" step="0.01"
                                    min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Sem & Training</label>
                                <input type="number" class="form-control" wire:model="sem_training" step="0.01"
                                    min="0">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Institutional Membership</label>
                                <input type="number" class="form-control" wire:model="institutional_mem"
                                    step="0.01" min="0">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label fw-semibold">Community Extension</label>
                                <input type="number" class="form-control" wire:model="community_extension"
                                    step="0.01" min="0">
                            </div>

                            <div class="col-12">
                                <hr class="my-2">
                            </div>

                            <div class="col-md-12">
                                <label class="form-label fw-semibold text-primary">
                                    <i class="bi bi-calculator me-1"></i>Total (Auto-calculated)
                                </label>
                                <input type="text" class="form-control form-control-lg fw-bold text-primary"
                                    wire:model="total" readonly style="background-color: #e7f3ff;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-0">
                        <button type="button" class="btn btn-secondary btn-lg" wire:click="closeModal">
                            <i class="bi bi-x-circle me-2"></i>Close
                        </button>
                        @if ($isEditMode)
                            <button type="button" class="btn btn-warning btn-lg shadow-sm"
                                wire:click="UpdateBudget">
                                <i class="bi bi-arrow-repeat me-2"></i>Update Budget
                            </button>
                        @else
                            <button type="button" class="btn btn-primary btn-lg shadow-sm"
                                wire:click="CreateBudget">
                                <i class="bi bi-check-circle me-2"></i>Set Values
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @endif

    <style>
        .bg-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .budget-table {
            font-size: 0.9rem;
        }

        .budget-table thead th {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 1rem 0.75rem;
            border: none;
            white-space: nowrap;
        }

        .budget-table tbody tr {
            transition: all 0.2s ease;
        }

        .budget-table tbody tr:hover {
            background-color: #f8f9fa;
            transform: scale(1.001);
        }

        .department-row td {
            padding: 0.75rem;
            border-bottom: 1px solid #e9ecef;
        }

        .division-row {
            background: linear-gradient(to right, #f8f9fa 0%, #ffffff 100%);
            font-weight: 600;
            border-top: 2px solid #dee2e6 !important;
            border-bottom: 2px solid #dee2e6 !important;
        }

        .division-row td {
            padding: 1rem 0.75rem;
        }

        .academic-division {
            background: linear-gradient(to right, #d4edda 0%, #ffffff 100%);
        }

        .admin-division {
            background: linear-gradient(to right, #d1ecf1 0%, #ffffff 100%);
        }

        .approved-budget-row {
            background: linear-gradient(to right, #fff3cd 0%, #ffffff 100%);
            font-weight: 600;
            border-bottom: 3px solid #ffc107 !important;
        }

        .approved-budget-row td {
            padding: 1rem 0.75rem;
        }

        .summary-row {
            font-weight: 600;
            border-top: 3px solid #dee2e6 !important;
        }

        .summary-row td {
            padding: 1rem 0.75rem;
        }

        .total-disbursement {
            background: linear-gradient(to right, #fff3cd 0%, #ffffff 100%);
        }

        .balance-row {
            background: linear-gradient(to right, #d4edda 0%, #ffffff 100%);
            border-bottom: 3px solid #28a745 !important;
        }

        .budget-cell {
            cursor: pointer;
            position: relative;
            transition: all 0.2s ease;
        }

        .budget-cell:hover {
            background-color: #e3f2fd !important;
            color: #1976d2;
            font-weight: 600;
        }

        .budget-cell:hover::after {
            content: '✎';
            position: absolute;
            right: 0.5rem;
            font-size: 1rem;
            color: #1976d2;
        }

        .card {
            border-radius: 1rem;
            overflow: hidden;
        }

        .modal-content {
            border-radius: 1rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn {
            border-radius: 0.5rem;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .badge {
            padding: 0.35rem 0.65rem;
            font-weight: 500;
        }

        .sticky-top {
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .department-col {
            min-width: 180px;
        }

        .total-col {
            min-width: 120px;
        }

        @media (max-width: 768px) {
            .budget-table {
                font-size: 0.8rem;
            }

            .budget-table thead th {
                font-size: 0.7rem;
                padding: 0.75rem 0.5rem;
            }

            .department-row td,
            .division-row td,
            .summary-row td {
                padding: 0.5rem;
            }

            .btn-lg {
                font-size: 0.9rem;
                padding: 0.5rem 1rem;
            }
        }

        /* Custom scrollbar */
        .table-responsive::-webkit-scrollbar {
            height: 8px;
        }

        .table-responsive::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #764ba2;
        }

        /* Animation for alerts */
        @keyframes slideInDown {
            from {
                transform: translateY(-100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .alert {
            animation: slideInDown 0.3s ease-out;
        }

        /* Icon styling */
        .bi {
            vertical-align: middle;
        }

        /* Enhanced focus states */
        .form-control:focus,
        .form-select:focus {
            border-width: 2px;
        }

        /* Modal backdrop animation */
        .modal {
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-dialog {
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
</div>
