<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $report_title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            margin: 10px;
            line-height: 1.2;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
            border-bottom: 1px solid #333;
            padding-bottom: 5px;
        }

        .header h1 {
            margin: 0;
            font-size: 14px;
            color: #333;
        }

        .header h2 {
            margin: 2px 0;
            font-size: 10px;
            color: #666;
        }

        .header h3 {
            margin: 2px 0;
            font-size: 12px;
            font-weight: bold;
        }

        .report-info {
            margin-bottom: 10px;
            padding: 5px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
        }

        .budget-table {
            width: 100%;
            border-collapse: collapse;
            margin: 5px 0;
            font-size: 8px;
        }

        .budget-table th,
        .budget-table td {
            border: 1px solid #333;
            padding: 3px;
            text-align: left;
        }

        .budget-table th {
            background: #e9ecef;
            font-weight: bold;
            text-align: center;
        }

        .budget-table .text-end {
            text-align: right;
        }

        .budget-table .text-center {
            text-align: center;
        }

        .budget-table .table-info {
            background: #f8f9fa;
        }

        .budget-table .total-row {
            font-weight: bold;
            background: #d1ecf1;
        }

        .summary-section {
            margin: 10px 0;
            padding: 8px;
            border: 1px solid #333;
        }

        .footer {
            margin-top: 15px;
            text-align: center;
            font-size: 8px;
            color: #666;
        }

        .compact-row {
            height: 18px;
        }
    </style>
</head>

<body>
    <!-- Header Section -->
    <div class="header">
        <h2>SOUTHERN CHRISTIAN COLLEGE</h2>
        <h2>UNITED CHURCH OF CHRIST IN THE PHILIPPINES</h2>
        <h3>Midsayap, Cotabato</h3>
        <h1>{{ $report_title }}</h1>
        <div>Generated on: {{ date('F j, Y g:i A') }}</div>
    </div>

    <!-- Report Information -->
    <div class="report-info">
        <strong>Report Period:</strong>
        @if ($report_type === 'monthly')
            {{ $months[$report_month] ?? 'Unknown' }} {{ $report_year }}
        @else
            Year {{ $report_year }}
        @endif

        @if ($school_year)
            | <strong>School Year:</strong> {{ $school_year }}
        @endif
    </div>

    <!-- Budget Summary Table -->
    <div class="summary-section">
        <h3 style="text-align: center; margin-bottom: 8px;">BUDGET ALLOCATION SUMMARY</h3>

        <table class="budget-table">
            <thead>
                <tr class="table-info text-center compact-row">
                    <th colspan="3">Details</th>
                    <th>Asset/Furniture</th>
                    <th>Office Supplies</th>
                    <th>Postage</th>
                    <th>Printing</th>
                    <th>Representation</th>
                    <th>Student Dev</th>
                    <th>Faculty Dev</th>
                    <th>SEM & Training</th>
                    <th>Institutional</th>
                    <th>Community</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <!-- Approved Budget -->
                <tr class="table-info text-center compact-row">
                    <th colspan="3">Approved Budget</th>
                    <td class="text-end">{{ number_format($budget['asset'], 2) }}</td>
                    <td class="text-end">{{ number_format($budget['office_supply'], 2) }}</td>
                    <td class="text-end">{{ number_format($budget['postage'], 2) }}</td>
                    <td class="text-end">{{ number_format($budget['printing'], 2) }}</td>
                    <td class="text-end">{{ number_format($budget['reservation'], 2) }}</td>
                    <td class="text-end">{{ number_format($budget['student_dev'], 2) }}</td>
                    <td class="text-end">{{ number_format($budget['faculty_dev'], 2) }}</td>
                    <td class="text-end">{{ number_format($budget['sem_training'], 2) }}</td>
                    <td class="text-end">{{ number_format($budget['institutional_mem'], 2) }}</td>
                    <td class="text-end">{{ number_format($budget['community_extension'], 2) }}</td>
                    <td class="text-end fw-bold">{{ number_format($budget['total'], 2) }}</td>
                </tr>

                <!-- Less Disbursement -->
                <tr class="table-info text-center compact-row">
                    <th colspan="3">Less Disbursement</th>
                    <td class="text-end">{{ number_format($disbursementTotals['asset'], 2) }}</td>
                    <td class="text-end">{{ number_format($disbursementTotals['office_supply'], 2) }}</td>
                    <td class="text-end">{{ number_format($disbursementTotals['postage'], 2) }}</td>
                    <td class="text-end">{{ number_format($disbursementTotals['printing'], 2) }}</td>
                    <td class="text-end">{{ number_format($disbursementTotals['reservation'], 2) }}</td>
                    <td class="text-end">{{ number_format($disbursementTotals['student_dev'], 2) }}</td>
                    <td class="text-end">{{ number_format($disbursementTotals['faculty_dev'], 2) }}</td>
                    <td class="text-end">{{ number_format($disbursementTotals['sem_training'], 2) }}</td>
                    <td class="text-end">{{ number_format($disbursementTotals['institutional_mem'], 2) }}</td>
                    <td class="text-end">{{ number_format($disbursementTotals['community_extension'], 2) }}</td>
                    <td class="text-end fw-bold">{{ number_format($disbursementTotals['total'], 2) }}</td>
                </tr>

                <!-- Balance -->
                <tr class="total-row text-center compact-row">
                    <th colspan="3">Balance</th>
                    <td class="text-end">{{ number_format($remainingBalances['asset'], 2) }}</td>
                    <td class="text-end">{{ number_format($remainingBalances['office_supply'], 2) }}</td>
                    <td class="text-end">{{ number_format($remainingBalances['postage'], 2) }}</td>
                    <td class="text-end">{{ number_format($remainingBalances['printing'], 2) }}</td>
                    <td class="text-end">{{ number_format($remainingBalances['reservation'], 2) }}</td>
                    <td class="text-end">{{ number_format($remainingBalances['student_dev'], 2) }}</td>
                    <td class="text-end">{{ number_format($remainingBalances['faculty_dev'], 2) }}</td>
                    <td class="text-end">{{ number_format($remainingBalances['sem_training'], 2) }}</td>
                    <td class="text-end">{{ number_format($remainingBalances['institutional_mem'], 2) }}</td>
                    <td class="text-end">{{ number_format($remainingBalances['community_extension'], 2) }}</td>
                    <td class="text-end fw-bold">{{ number_format($remainingBalances['total'], 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Disbursement Details -->
    @if (count($disbursements) > 0)
        <div style="margin-top: 15px;">
            <h3 style="text-align: center; margin-bottom: 8px;">DISBURSEMENT DETAILS</h3>
            <table class="budget-table">
                <thead>
                    <tr class="table-info text-center compact-row">
                        <th>No.</th>
                        <th>Date</th>
                        <th>Reference No.</th>
                        <th>Particular</th>
                        <th>Amount</th>
                        <th>Source of Fund</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($disbursements as $index => $disbursement)
                        <tr class="compact-row">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center">{{ date('M j, Y', strtotime($disbursement->date)) }}</td>
                            <td class="text-center">{{ $disbursement->request_id }}</td>
                            <td>{{ $disbursement->particulars }}</td>
                            <td class="text-end">{{ number_format($disbursement->total, 2) }}</td>
                            <td>{{ $disbursement->source_of_fund }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="text-align: center; margin: 10px 0;">
            <strong>No disbursements recorded for the selected period.</strong>
        </div>
    @endif

    <!-- Footer -->
    <div class="footer">
        <p>This is an computer-generated report. No signature required.</p>
        <p>Southern Christian College - Budget and Finance System</p>
    </div>
</body>

</html>
