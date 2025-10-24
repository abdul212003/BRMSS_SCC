<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Budget Allocation Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .table-container {
            overflow-x: auto;
        }

        .table th,
        .table td {
            border: 1px solid #dee2e6 !important;
            vertical-align: middle;
        }

        .table th {
            background-color: #e9ecef;
            font-weight: bold;
        }

        .section-header {
            background-color: #d4edda !important;
        }

        .total-row {
            background-color: #fff3cd !important;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h2 class="mb-0 text-center">SOUTHERN COLLEGIAN Budget Allocation Table</h2>
            </div>
            <div class="card-body">

                <div class="table-container">
                    <table class="table table-bordered table-sm m-0">
                        <thead>
                            <tr class="table-info text-center">
                                <th colspan="3">Details</th>
                                <th>Asset/Furniture & Fixture</th>
                                <th>Office/Instructional supplies</th>
                                <th>Postage & Communication</th>
                                <th>Printing</th>
                                <th>Representation</th>
                                <th>Student Development</th>
                                <th>Faculty Development</th>
                                <th>SEM & Training</th>
                                <th>Institutional Membership</th>
                                <th>Community Extension</th>
                                <th>Total</th>
                            </tr>

                            <tr class="table-info text-center">
                                <th colspan="3">Approved Budget</th>
                                <td class="text-end">{{ $this->formatCurrency($this->getSCOLLEGIANBudget()['asset']) }}
                                </td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getSCOLLEGIANBudget()['office_supply']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getSCOLLEGIANBudget()['postage']) }}
                                </td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getSCOLLEGIANBudget()['printing']) }}
                                </td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getSCOLLEGIANBudget()['reservation']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getSCOLLEGIANBudget()['student_dev']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getSCOLLEGIANBudget()['faculty_dev']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getSCOLLEGIANBudget()['sem_training']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getSCOLLEGIANBudget()['institutional_mem']) }}</td>
                                <td class="text-end">
                                    {{ $this->formatCurrency($this->getSCOLLEGIANBudget()['community_extension']) }}
                                </td>
                                <td class="text-end fw-bold">
                                    {{ $this->formatCurrency($this->getSCOLLEGIANBudget()['total']) }}</td>
                            </tr>
                            <tr class="table-info text-center">
                                <th colspan="3">Less Disbursement</th>
                                @php $disbursementTotals = $this->getDisbursementTotals(); @endphp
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
</body>

</html>
