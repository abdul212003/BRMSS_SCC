<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BFSU Budget Allocation - Print</title>
    <style>
        @media print {
            body {
                margin: 0;
                padding: 0;
            }

            .no-print {
                display: none !important;
            }

            .page-break {
                page-break-after: always;
            }
        }

        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #f5f5f5;
        }

        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }

        .header h3 {
            margin: 2px 0;
            font-size: 14px;
            font-weight: normal;
        }

        .header h2 {
            margin: 15px 0 5px 0;
            font-size: 16px;
            font-weight: bold;
        }

        .form-number {
            float: right;
            font-size: 18px;
        }

        .form-fields {
            clear: both;
            margin: 20px 0;
        }

        .field-row {
            display: flex;
            margin-bottom: 10px;
            align-items: center;
        }

        .field-row label {
            font-weight: bold;
            width: 150px;
        }

        .field-row .line {
            flex: 1;
            border-bottom: 1px solid #000;
            height: 20px;
        }

        .field-group {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }

        .field-group .field {
            flex: 1;
            margin-right: 20px;
        }

        .field-group .field:last-child {
            margin-right: 0;
        }

        /* Budget Table Styles */
        .budget-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 12px;
        }

        .budget-table th,
        .budget-table td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        .budget-table th {
            background: #f0f0f0;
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
            background: #e9ecef;
        }

        .budget-table .total-row {
            font-weight: bold;
            background: #d1ecf1;
        }

        .transaction-section {
            margin: 20px 0;
            border: 1px solid #000;
            padding: 15px;
        }

        .transaction-section h4 {
            margin: 0 0 10px 0;
        }

        .checkbox-item {
            margin: 5px 0;
        }

        .signatures {
            margin-top: 30px;
            border: 1px solid #000;
            padding: 15px;
        }

        .signature-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .signature-box {
            flex: 1;
            margin-right: 10px;
            text-align: center;
        }

        .signature-box:last-child {
            margin-right: 0;
        }

        .signature-box strong {
            display: block;
            margin-bottom: 5px;
        }

        .signature-box .name {
            margin-top: 30px;
            font-size: 12px;
            border-top: 1px solid #000;
            padding-top: 5px;
        }

        .signature-box .title {
            font-size: 11px;
            font-style: italic;
        }

        .print-button {
            background: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 16px;
            cursor: pointer;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .print-button:hover {
            background: #0056b3;
        }

        .budget-summary {
            margin: 20px 0;
            padding: 15px;
            border: 1px solid #ccc;
            background: #f8f9fa;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 5px 0;
            border-bottom: 1px solid #dee2e6;
        }

        .summary-row:last-child {
            border-bottom: none;
            font-weight: bold;
            font-size: 16px;
        }
    </style>
</head>

<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button class="print-button" onclick="window.print()">Print Budget Report</button>
    </div>

    <div class="form-container">
        <!-- Request for Payment Header -->
        <div class="header">
            <h3>SOUTHERN CHRISTIAN COLLEGE</h3>
            <h3>UNITED CHURCH OF CHRIST IN THE PHILIPPINES</h3>
            <h3>Midsayap, Cotabato</h3>
            <h2>REQUEST FOR PAYMENT</h2>
            <div class="form-number">NO. _____________</div>
        </div>

        <!-- Form Fields -->
        <div class="form-fields">
            <div class="field-row">
                <label>DATE:</label>
                <div class="line"></div>
            </div>

            <div class="field-row">
                <label>PAYEE:</label>
                <div class="line"></div>
            </div>

            <div class="field-group">
                <div class="field">
                    <div class="field-row">
                        <label>DEPARTMENT:</label>
                        <div class="line">BFSU</div>
                    </div>
                </div>
                <div class="field">
                    <div class="field-row">
                        <label>Requested by:</label>
                        <div class="line"></div>
                    </div>
                </div>
            </div>

            <div class="field-group">
                <div class="field">
                    <div class="field-row">
                        <label>SOURCE OF FUNDS:</label>
                        <div class="line"></div>
                    </div>
                </div>
                <div class="field">
                    <div class="field-row">
                        <label>Unit Head:</label>
                        <div class="line"></div>
                    </div>
                </div>
            </div>

            <div class="field-group">
                <div class="field">
                    <div class="field-row">
                        <label>Balance, Beg.</label>
                        <span style="margin: 0 10px;">PhP</span>
                        <div class="line"></div>
                    </div>
                </div>
                <div class="field">
                    <div class="field-row">
                        <label>Division Head:</label>
                        <div class="line"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Budget Allocation Table -->
        <div class="budget-summary">
            <h3 style="text-align: center; margin-bottom: 15px;">BFSU BUDGET ALLOCATION SUMMARY</h3>
            @if ($school_year)
                <div style="text-align: center; margin-bottom: 10px; font-weight: bold;">
                    School Year: {{ $school_year }}
                </div>
            @endif

            <table class="budget-table">
                <thead>
                    <tr class="table-info text-center">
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
                    <tr class="table-info text-center">
                        <th colspan="3">Approved Budget</th>
                        <td class="text-end">{{ $this->formatCurrency($this->getBFSUBudget()['asset']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($this->getBFSUBudget()['office_supply']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($this->getBFSUBudget()['postage']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($this->getBFSUBudget()['printing']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($this->getBFSUBudget()['reservation']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($this->getBFSUBudget()['student_dev']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($this->getBFSUBudget()['faculty_dev']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($this->getBFSUBudget()['sem_training']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($this->getBFSUBudget()['institutional_mem']) }}
                        </td>
                        <td class="text-end">{{ $this->formatCurrency($this->getBFSUBudget()['community_extension']) }}
                        </td>
                        <td class="text-end fw-bold">{{ $this->formatCurrency($this->getBFSUBudget()['total']) }}</td>
                    </tr>

                    <!-- Less Disbursement -->
                    <tr class="table-info text-center">
                        <th colspan="3">Less Disbursement</th>
                        @php $disbursementTotals = $this->getDisbursementTotals(); @endphp
                        <td class="text-end">{{ $this->formatCurrency($disbursementTotals['asset']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($disbursementTotals['office_supply']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($disbursementTotals['postage']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($disbursementTotals['printing']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($disbursementTotals['reservation']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($disbursementTotals['student_dev']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($disbursementTotals['faculty_dev']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($disbursementTotals['sem_training']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($disbursementTotals['institutional_mem']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($disbursementTotals['community_extension']) }}
                        </td>
                        <td class="text-end fw-bold">{{ $this->formatCurrency($disbursementTotals['total']) }}</td>
                    </tr>

                    <!-- Balance -->
                    <tr class="total-row text-center">
                        <th colspan="3">Balance</th>
                        @php $remainingBalances = $this->getRemainingBalances(); @endphp
                        <td class="text-end">{{ $this->formatCurrency($remainingBalances['asset']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($remainingBalances['office_supply']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($remainingBalances['postage']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($remainingBalances['printing']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($remainingBalances['reservation']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($remainingBalances['student_dev']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($remainingBalances['faculty_dev']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($remainingBalances['sem_training']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($remainingBalances['institutional_mem']) }}</td>
                        <td class="text-end">{{ $this->formatCurrency($remainingBalances['community_extension']) }}
                        </td>
                        <td class="text-end fw-bold">{{ $this->formatCurrency($remainingBalances['total']) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Disbursement Details Table -->
        @if (count($disbursements) > 0)
            <div style="margin-top: 30px;">
                <h4 style="text-align: center; margin-bottom: 15px;">DISBURSEMENT DETAILS</h4>
                <table class="budget-table">
                    <thead>
                        <tr class="table-info text-center">
                            <th>No.</th>
                            <th>Reference No.</th>
                            <th>Particular</th>
                            <th>Amount</th>
                            <th>Source of Fund</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($disbursements as $index => $disbursement)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center">{{ $disbursement->request_id }}</td>
                                <td>{{ $disbursement->particulars }}</td>
                                <td class="text-end">{{ $this->formatCurrency($disbursement->total) }}</td>
                                <td>{{ $disbursement->source_of_fund }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        <!-- Transaction Type Section -->
        <div class="transaction-section">
            <h4>TYPE OF TRANSACTION: Please Check and specify purpose/s.</h4>
            <div class="checkbox-item">1. ( &nbsp; ) Cash Advances</div>
            <div class="checkbox-item">2. ( &nbsp; ) Refunds /Payables</div>
            <div class="checkbox-item">3. ( &nbsp; ) With Special Fund</div>
            <div class="checkbox-item">4. ( &nbsp; ) Expenses/Charges</div>
            <div class="checkbox-item">5. ( &nbsp; ) Others: Specify ___________________</div>
        </div>

        <!-- Signatures Section -->
        <div class="signatures">
            <strong>For Business and Finance:</strong>
            <div class="signature-row">
                <div class="signature-box">
                    <strong>Checked by:</strong>
                    <div class="name">Wilma B. Chavez</div>
                    <div class="title">Budget In-Charge</div>
                </div>
                <div class="signature-box">
                    <strong>Certified Correct:</strong>
                    <div class="name">Ferdinand D. Rivera</div>
                    <div class="title">Accountant</div>
                </div>
                <div class="signature-box">
                    <strong>Recommending Approval</strong>
                    <div class="name">Michael O. Calibayan</div>
                    <div class="title">Treasurer</div>
                </div>
                <div class="signature-box">
                    <strong>Approved:</strong>
                    <div class="name">Dr. Edwin T. Balaki</div>
                    <div class="title">President</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-print when page loads (optional)
        // window.onload = function() {
        //     window.print();
        // };
    </script>
</body>

</html>
