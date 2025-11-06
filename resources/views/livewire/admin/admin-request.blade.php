<div class="container-fluid py-2 bg-light">
    <div class="bg-white rounded shadow-sm p-2 mx-auto" style="max-width: 1200px;">

        <!-- Header -->
        <div class="bg-dark text-white text-center py-2 rounded mb-2">
            <h6 class="mb-0">SOUTHERN CHRISTIAN COLLEGE</h6>
            <small class="mb-0">UNITED CHURCH OF CHRIST IN THE PHILIPPINES</small>
            <div><small>Midsayap, Cotabato</small></div>
            <h6 class="fw-bold mb-0 mt-1">REQUEST FOR PAYMENT</h6>
        </div>

        <!-- Flash Message -->
        @if (session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Form -->
        <form wire:submit.prevent="save">
            <!-- Document No -->
            <div class="row mb-2">
                <div class="col-12 d-flex justify-content-end">
                    <div class="d-flex align-items-center">
                    </div>
                </div>
            </div>

            <!-- Date & Requested By -->
            <div class="row mb-2">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <small class="fw-bold me-2">Date:</small>
                        <input wire:model="date" type="date" class="form-control form-control-sm w-50" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center justify-content-md-end">
                        <small class="fw-bold me-2">Requested by:</small>
                        <input wire:model="requested_by" type="text" class="form-control form-control-sm text-muted"
                            placeholder="Enter your name" style="width: 200px;" readonly>
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div class="row mb-2">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <small class="fw-bold me-2">Email:</small>
                        <input wire:model="email" type="email" class="form-control form-control-sm text-muted"
                            style="width: 200px;" readonly placeholder="example@gmail.com">
                    </div>
                </div>
            </div>

            <!-- Payee & Unit Head -->
            <div class="row mb-2">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <small class="fw-bold me-2">Payee:</small>
                        <input wire:model="payee" type="text" class="form-control form-control-sm"
                            placeholder="Enter payee name" style="width: 200px;" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center justify-content-md-end">
                        <small class="fw-bold me-2">Unit Head:</small>
                        <input wire:model="unit_head" type="text"
                            class="form-control form-control-sm border-0 border-bottom rounded-0" style="width: 200px;"
                            required>
                    </div>
                </div>
            </div>

            <!-- Department & Division Head -->
            <div class="row mb-2">
                <div class="col-md-6">
                    <div class="d-flex align-items-center">
                        <small class="fw-bold me-2">Department:</small>
                        @if (Auth::user()->role == 'admin')
                            <select wire:model="department" class="form-select form-select-sm" style="width: 200px;"
                                required>
                                <option value="">-- Select Department --</option>
                                <option value="BFSU">BFSU</option>
                                <option value="BOOKSTORE">BOOKSTORE</option>
                                <option value="CAS">CAS</option>
                                <option value="CBA">CBA</option>
                                <option value="CCIS">CCIS</option>
                                <option value="CECD">CECD</option>
                                <option value="CMAHS">CMAHS</option>
                                <option value="CSW">CSW</option>
                                <option value="COA">COA</option>
                                <option value="CTE">CTE</option>
                                <option value="CTHEO">CTHEO</option>
                                <option value="ETD">ETD</option>
                                <option value="EXTENSION">EXTENSION</option>
                                <option value="GSU">GSU</option>
                                <option value="GTSU">GTSU</option>
                                <option value="H-COURIER">H COURIER</option>
                                <option value="HOUSING">HOUSING</option>
                                <option value="HRDO">HRDO</option>
                                <option value="HSU">HSU</option>
                                <option value="ITSU">ITSU</option>
                                <option value="JHS">JHS</option>
                                <option value="NSTP">NSTP</option>
                                <option value="OSAS">OSAS</option>
                                <option value="PRES.OFFICE">PRES.OFFICE</option>
                                <option value="RESEARCH">RESEARCH</option>
                                <option value="S COLLEGIAN">SOUTHERN COLLEGIAN</option>
                                <option value="SHS">SHS</option>
                                <option value="SRSU">SRSU</option>
                                <option value="TOURCH">TOURCH</option>
                                <option value="TSU">TSU</option>
                                <option value="VPAA">VPAA</option>
                            </select>
                        @else
                            <input wire:model="department" type="text"
                                class="form-control form-control-sm text-muted" style="width: 200px;" readonly>
                        @endif
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex align-items-center justify-content-md-end">
                        <small class="fw-bold me-2">Division Head:</small>
                        <input wire:model="division_head" type="text"
                            class="form-control form-control-sm border-0 border-bottom rounded-0"
                            style="width: 200px;" required>
                    </div>
                </div>
            </div>

            <!-- Source of Fund -->
            <div class="row mb-2">
                <div class="col-12">
                    <div class="d-flex align-items-center">
                        <small class="fw-bold me-2">Source of Funds:</small>
                        <select wire:model="source_of_fund" class="form-select form-select-sm" style="width: 250px;"
                            required>
                            <option value="">Select source of funds</option>
                            @foreach (['Asset/Furniture & Fixture', 'Office/Instructional supplies', 'Postage & Communication', 'Printing', 'Representation', 'Student Development', 'Faculty Development', 'SEM & Training', 'Institutional Membership', 'Community Extension'] as $fund)
                                <option value="{{ $fund }}">{{ $fund }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Items Table -->
            <div class="border-bottom border-dark pb-1 mb-2 mt-2">
                <small class="fw-bold">ITEMS</small>
            </div>

            <div class="table-responsive mb-2">
                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr>
                            <th width="5%" class="text-center p-1"><small>NO.</small></th>
                            <th width="10%" class="text-center p-1"><small>QTY.</small></th>
                            <th width="10%" class="text-center p-1"><small>UNIT</small></th>
                            <th width="40%" class="text-center p-1"><small>PARTICULARS</small></th>
                            <th width="15%" class="text-center p-1"><small>UNIT COST</small></th>
                            <th width="15%" class="text-center p-1"><small>AMOUNT</small></th>
                            <th width="5%" class="text-center p-1 d-print-none"><small>ACTION</small></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $index => $item)
                            <tr>
                                <td class="text-center p-1"><small>{{ $index + 1 }}</small></td>
                                <td class="p-1">
                                    <input wire:model="items.{{ $index }}.quantity" type="number"
                                        class="form-control form-control-sm border-0"
                                        wire:change="calculateItemAmount({{ $index }})">
                                </td>
                                <td class="p-1">
                                    <input wire:model="items.{{ $index }}.unit" type="text"
                                        class="form-control form-control-sm border-0">
                                </td>
                                <td class="p-1">
                                    <input wire:model="items.{{ $index }}.particulars" type="text"
                                        class="form-control form-control-sm border-0">
                                </td>
                                <td class="p-1">
                                    <input wire:model="items.{{ $index }}.unit_cost" type="number"
                                        step="0.01" class="form-control form-control-sm border-0"
                                        wire:change="calculateItemAmount({{ $index }})">
                                </td>
                                <td class="p-1">
                                    <input type="number" step="0.01"
                                        class="form-control form-control-sm border-0" value="{{ $item['amount'] }}"
                                        readonly>
                                </td>
                                <td class="text-center p-1 d-print-none">
                                    @if ($index > 0)
                                        <button type="button" class="btn btn-sm btn-danger p-1"
                                            wire:click="removeItem({{ $index }})">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-end fw-bold p-1"><small>TOTAL</small></td>
                            <td class="p-1">
                                <input type="number" step="0.01"
                                    class="form-control form-control-sm border-0 fw-bold bg-light"
                                    value="{{ $total }}" readonly>
                            </td>
                            <td class="d-print-none p-1"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="mb-2 d-print-none">
                <button type="button" class="btn btn-sm btn-success" wire:click="addItem">
                    <i class="fas fa-plus me-1"></i> Add Row
                </button>
            </div>

            <!-- Transaction Type -->
            <div class="border-bottom border-dark pb-1 mb-2 mt-2">
                <small class="fw-bold">TYPE OF TRANSACTION</small>
            </div>
            <div class="row mb-2">
                <div class="col-md-6">
                    <select wire:model="transaction_type" class="form-select form-select-sm" required>
                        <option value="">Select Type</option>
                        <option value="Cash Advances">Cash Advances</option>
                        <option value="Refunds/Payables">Refunds / Payables</option>
                        <option value="With Special Fund">With Special Fund</option>
                        <option value="Expenses/Charges">Expenses / Charges</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <input wire:model="transaction_purpose" type="text" class="form-control form-control-sm"
                        placeholder="Enter purpose" required>
                </div>
            </div>

            <!-- Approval -->
            <div class="border-bottom border-dark pb-1 mb-2 mt-2">
                <small class="fw-bold">APPROVAL</small>
            </div>
            <div class="row mb-2">
                <div class="col-12">
                    <div class="row text-center">
                        @foreach ([['Wilma B. Chavez', 'Budget In-Charge', 'Checked by:'], ['Ferdinand Rivera', 'Accountant', 'Certified Correct'], ['Michael O. Calibayan', 'Treasurer', 'Recommending Approval'], ['Dr. Edwin T. Balaki', 'President', 'Approved']] as [$name, $position, $label])
                            <div class="col-3">
                                <small class="mb-0">{{ $label }}</small>
                                <div class="border-bottom mx-auto mb-1 mt-2" style="width: 80%; height: 20px;"></div>
                                <small class="mb-0 d-block mt-1">{{ $name }}</small>
                                <small class="mb-0">{{ $position }}</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Buttons -->
            <div class="d-flex justify-content-end gap-2 d-print-none">
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="fas fa-paper-plane me-1"></i> Send Request
                </button>
                {{-- Uncomment if needed
                <button type="button" class="btn btn-secondary btn-sm" wire:click="resetForm">
                    <i class="fas fa-redo me-1"></i> Reset
                </button>
                <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> Print
                </button>
                --}}
            </div>
        </form>
    </div>
</div>
