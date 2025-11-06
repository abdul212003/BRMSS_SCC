<div>
    <div wire:key="transmittal-{{ $transmittal->id }}">
        <div class="bg-white rounded shadow-sm p-3 p-md-4 mx-auto" style="max-width: 1200px;">
            <!-- Header -->
            <div class="header">
                <h1 style="font-size: 23px; margin: 0;">Southern Christian College</h1>
                <h1 style="font-size: 15px; margin: 0;">United Church of Christ in the Philippines</h1>
                <h1 style="font-size: 15px; margin: 0 0 30px 0;">Midsayap, Cotabato</h1>
                <h1 style="font-size: 15px; margin: 0;">TRANSMITTAL OF REQUEST FOR PAYMENT AND PAYABLES</h1>
                <p class="mb-0 mt-2"><strong>Transmittal No:</strong> {{ $transmittal->transmittal_number }}</p>
                <p class="mb-0"><strong>Date:</strong>
                    {{ \Carbon\Carbon::parse($transmittal->transmittal_date)->format('F d, Y') }}</p>
            </div>

            <!-- Requests Table -->
            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Reference No.</th>
                        <th>Payee</th>
                        <th>Budget Source</th>
                        <th>Amount</th>
                        <th>Particulars</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($transmittal->budgetRequests as $index => $request)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>#{{ $request->request_id }}</td>
                            <td>{{ $request->payee }}</td>
                            <td>{{ $request->source_of_fund }}</td>
                            <td>₱ {{ number_format($request->total, 2) }}</td>
                            <td class="particular-cell">
                                <select class="form-select form-select-sm particulars-select"
                                    data-request-id="{{ $request->id }}">
                                    <option value="">-- Select Transaction Type --</option>
                                    <option value="Cash Advance">Cash Advance</option>
                                    <option value="Refunds / Payables">Refunds / Payables</option>
                                    <option value="With Special Fund">With Special Fund</option>
                                    <option value="Expenses / Changes">Expenses / Changes</option>
                                    <option value="Others">Others</option>
                                </select>
                                <span class="particular-text d-none"></span>
                            </td>

                        </tr>
                    @endforeach
                    <!-- Total Row -->
                    <tr>
                        <td colspan="4" class="text-end fw-bold">TOTAL:</td>
                        <td class="fw-bold">₱ {{ number_format($transmittal->total_amount, 2) }}</td>
                        <td></td>
                    </tr>
                </tbody>
            </table>

            <!-- Signatures Section -->
            <h6 class="pb-2 mb-3 mt-4 fw-semibold">Prepared By:</h6>
            <div class="row mb-3 text-center signature-section">
                <div class="col-3">
                    <div class="signature-line mx-auto mb-3" style="width: 80%; height: 50px;"></div>
                    <div class="line">____________________</div>
                    <p class="mb-0">Wilma B. Chavez</p>
                    <p class="mb-0">Budget In-Charge</p>
                </div>
                <div class="col-3">
                    <div class="signature-line mx-auto mb-3" style="width: 80%; height: 50px;"></div>
                    <div class="line">____________________</div>
                    <p class="mb-0">Novie Lyca Tagacay</p>
                    <p class="mb-0">Disbursing In-Charge</p>
                </div>
                <div class="col-3">
                    <div class="signature-line mx-auto mb-3" style="width: 80%; height: 50px;"></div>
                    <div class="line">____________________</div>
                    <p class="mb-0">Elaine S. Celestial</p>
                    <p class="mb-0">Cashier (for PCF)</p>
                </div>
                <div class="col-3">
                    <div class="signature-line mx-auto mb-3" style="width: 80%; height: 50px;"></div>
                    <div class="line">____________________</div>
                    <p class="mb-0">Jaire Jay Rojo</p>
                    <p class="mb-0">Accth. Clerk (for APV)</p>
                </div>
            </div>
        </div>
    </div>
</div>
