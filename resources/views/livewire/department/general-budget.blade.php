<div>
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

        .budget-cell {
            background-color: #e8f4fd;
        }

        .disbursement-cell {
            background-color: #f8f9fa;
        }

        .balance-cell {
            background-color: #f0f7ff;
        }

        .card {
            margin-bottom: 20px;
        }

        .chart-container {
            position: relative;
            height: 300px;
            margin-bottom: 20px;
        }

        .loading-spinner {
            display: inline-block;
            width: 1rem;
            height: 1rem;
            border: 2px solid currentColor;
            border-right-color: transparent;
            border-radius: 50%;
            animation: spinner-border .75s linear infinite;
        }

        @keyframes spinner-border {
            to {
                transform: rotate(360deg);
            }
        }
    </style>

    <div class="container-fluid">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h2 class="mb-0">Budget Allocation Analytics Dashboard</h2>
                        <div>
                            <select wire:model.live="selectedDepartment"
                                class="form-select form-select-sm d-inline-block w-auto">
                                <option value="">-- Select Department --</option>
                                <option value="all">All Departments</option>
                                @foreach ($departments as $dept)
                                    <option value="{{ $dept }}">{{ $dept }}</option>
                                @endforeach
                            </select>
                            <select wire:model.live="selectedYear"
                                class="form-select form-select-sm d-inline-block w-auto ms-2">
                                <option value="">-- Select Year --</option>
                                @foreach ($schoolYears as $year)
                                    <option value="{{ $year }}">{{ $year }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loading Indicator -->
        <div wire:loading class="alert alert-info">
            <div class="d-flex align-items-center">
                <div class="loading-spinner me-2"></div>
                Loading data...
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title">Total Budget</h5>
                        <h3 class="card-text">₱{{ number_format($totalBudget, 2) }}</h3>
                        <p class="card-text">Allocated for selected period</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">Total Disbursed</h5>
                        <h3 class="card-text">₱{{ number_format($totalDisbursed, 2) }}</h3>
                        <p class="card-text">Funds already spent</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info">
                    <div class="card-body">
                        <h5 class="card-title">Remaining Balance</h5>
                        <h3 class="card-text">₱{{ number_format($remainingBalance, 2) }}</h3>
                        <p class="card-text">Available for spending</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5 class="card-title">Utilization Rate</h5>
                        <h3 class="card-text">{{ number_format($utilizationRate, 1) }}%</h3>
                        <p class="card-text">Budget utilization percentage</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Budget Allocation by Category</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="budgetAllocationChart" wire:ignore></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Budget Utilization</h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="utilizationChart" wire:ignore></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hidden data containers for chart updates -->
        <div id="chartDataContainer" style="display: none;" data-budget-totals='@json($budgetTotals)'
            data-disbursement-totals='@json($disbursementTotals)'>
        </div>

        <!-- Budget Table -->
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Detailed Budget Allocation</h5>
                        <button wire:click="exportToExcel" class="btn btn-sm btn-success">
                            <i class="bi bi-file-earmark-excel"></i> Export to Excel
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-container">
                            <table class="table table-bordered table-sm m-0" id="budgetTable">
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
                                    <tr class="table-success text-center">
                                        <th colspan="3">Approved Budget</th>
                                        <td class="text-end budget-cell">
                                            ₱{{ number_format($budgetTotals['asset'] ?? 0, 2) }}</td>
                                        <td class="text-end budget-cell">
                                            ₱{{ number_format($budgetTotals['office_supply'] ?? 0, 2) }}</td>
                                        <td class="text-end budget-cell">
                                            ₱{{ number_format($budgetTotals['postage'] ?? 0, 2) }}</td>
                                        <td class="text-end budget-cell">
                                            ₱{{ number_format($budgetTotals['printing'] ?? 0, 2) }}</td>
                                        <td class="text-end budget-cell">
                                            ₱{{ number_format($budgetTotals['reservation'] ?? 0, 2) }}</td>
                                        <td class="text-end budget-cell">
                                            ₱{{ number_format($budgetTotals['student_dev'] ?? 0, 2) }}</td>
                                        <td class="text-end budget-cell">
                                            ₱{{ number_format($budgetTotals['faculty_dev'] ?? 0, 2) }}</td>
                                        <td class="text-end budget-cell">
                                            ₱{{ number_format($budgetTotals['sem_training'] ?? 0, 2) }}</td>
                                        <td class="text-end budget-cell">
                                            ₱{{ number_format($budgetTotals['institutional_mem'] ?? 0, 2) }}</td>
                                        <td class="text-end budget-cell">
                                            ₱{{ number_format($budgetTotals['community_extension'] ?? 0, 2) }}</td>
                                        <td class="text-end fw-bold budget-cell">
                                            ₱{{ number_format($budgetTotals['total'] ?? 0, 2) }}</td>
                                    </tr>
                                    <tr class="table-info text-center">
                                        <th>Department</th>
                                        <th>School Year</th>
                                        <th>Budget Details</th>
                                        <th colspan="11"></th>
                                    </tr>
                                </thead>
                                <tbody id="budgetBody">
                                    @if (count($budgets) > 0)
                                        @foreach ($budgets as $budget)
                                            <tr>
                                                <td>{{ $budget->department }}</td>
                                                <td>{{ $budget->school_year }}</td>
                                                <td>Allocated Budget</td>
                                                <td class="text-end">₱{{ number_format($budget->asset, 2) }}</td>
                                                <td class="text-end">₱{{ number_format($budget->office_supply, 2) }}
                                                </td>
                                                <td class="text-end">₱{{ number_format($budget->postage, 2) }}</td>
                                                <td class="text-end">₱{{ number_format($budget->printing, 2) }}</td>
                                                <td class="text-end">₱{{ number_format($budget->reservation, 2) }}
                                                </td>
                                                <td class="text-end">₱{{ number_format($budget->student_dev, 2) }}
                                                </td>
                                                <td class="text-end">₱{{ number_format($budget->faculty_dev, 2) }}
                                                </td>
                                                <td class="text-end">₱{{ number_format($budget->sem_training, 2) }}
                                                </td>
                                                <td class="text-end">
                                                    ₱{{ number_format($budget->institutional_mem, 2) }}</td>
                                                <td class="text-end">
                                                    ₱{{ number_format($budget->community_extension, 2) }}</td>
                                                <td class="text-end fw-bold">₱{{ number_format($budget->total, 2) }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td colspan="14" class="text-center">No budget data found</td>
                                        </tr>
                                    @endif
                                </tbody>
                                <tfoot>
                                    <tr class="total-row">
                                        <td colspan="3">Total Disbursement</td>
                                        <td class="text-end disbursement-cell">
                                            ₱{{ number_format($disbursementTotals['asset'] ?? 0, 2) }}</td>
                                        <td class="text-end disbursement-cell">
                                            ₱{{ number_format($disbursementTotals['office_supply'] ?? 0, 2) }}</td>
                                        <td class="text-end disbursement-cell">
                                            ₱{{ number_format($disbursementTotals['postage'] ?? 0, 2) }}</td>
                                        <td class="text-end disbursement-cell">
                                            ₱{{ number_format($disbursementTotals['printing'] ?? 0, 2) }}</td>
                                        <td class="text-end disbursement-cell">
                                            ₱{{ number_format($disbursementTotals['reservation'] ?? 0, 2) }}</td>
                                        <td class="text-end disbursement-cell">
                                            ₱{{ number_format($disbursementTotals['student_dev'] ?? 0, 2) }}</td>
                                        <td class="text-end disbursement-cell">
                                            ₱{{ number_format($disbursementTotals['faculty_dev'] ?? 0, 2) }}</td>
                                        <td class="text-end disbursement-cell">
                                            ₱{{ number_format($disbursementTotals['sem_training'] ?? 0, 2) }}</td>
                                        <td class="text-end disbursement-cell">
                                            ₱{{ number_format($disbursementTotals['institutional_mem'] ?? 0, 2) }}</td>
                                        <td class="text-end disbursement-cell">
                                            ₱{{ number_format($disbursementTotals['community_extension'] ?? 0, 2) }}
                                        </td>
                                        <td class="text-end fw-bold disbursement-cell">
                                            ₱{{ number_format($disbursementTotals['total'] ?? 0, 2) }}</td>
                                    </tr>
                                    <tr class="total-row">
                                        <td colspan="3">Balance</td>
                                        <td class="text-end balance-cell">
                                            ₱{{ number_format(($budgetTotals['asset'] ?? 0) - ($disbursementTotals['asset'] ?? 0), 2) }}
                                        </td>
                                        <td class="text-end balance-cell">
                                            ₱{{ number_format(($budgetTotals['office_supply'] ?? 0) - ($disbursementTotals['office_supply'] ?? 0), 2) }}
                                        </td>
                                        <td class="text-end balance-cell">
                                            ₱{{ number_format(($budgetTotals['postage'] ?? 0) - ($disbursementTotals['postage'] ?? 0), 2) }}
                                        </td>
                                        <td class="text-end balance-cell">
                                            ₱{{ number_format(($budgetTotals['printing'] ?? 0) - ($disbursementTotals['printing'] ?? 0), 2) }}
                                        </td>
                                        <td class="text-end balance-cell">
                                            ₱{{ number_format(($budgetTotals['reservation'] ?? 0) - ($disbursementTotals['reservation'] ?? 0), 2) }}
                                        </td>
                                        <td class="text-end balance-cell">
                                            ₱{{ number_format(($budgetTotals['student_dev'] ?? 0) - ($disbursementTotals['student_dev'] ?? 0), 2) }}
                                        </td>
                                        <td class="text-end balance-cell">
                                            ₱{{ number_format(($budgetTotals['faculty_dev'] ?? 0) - ($disbursementTotals['faculty_dev'] ?? 0), 2) }}
                                        </td>
                                        <td class="text-end balance-cell">
                                            ₱{{ number_format(($budgetTotals['sem_training'] ?? 0) - ($disbursementTotals['sem_training'] ?? 0), 2) }}
                                        </td>
                                        <td class="text-end balance-cell">
                                            ₱{{ number_format(($budgetTotals['institutional_mem'] ?? 0) - ($disbursementTotals['institutional_mem'] ?? 0), 2) }}
                                        </td>
                                        <td class="text-end balance-cell">
                                            ₱{{ number_format(($budgetTotals['community_extension'] ?? 0) - ($disbursementTotals['community_extension'] ?? 0), 2) }}
                                        </td>
                                        <td class="text-end fw-bold balance-cell">
                                            ₱{{ number_format(($budgetTotals['total'] ?? 0) - ($disbursementTotals['total'] ?? 0), 2) }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let budgetAllocationChart = null;
        let utilizationChart = null;

        function initializeCharts(budgetData, disbursementData) {
            console.log('Initializing charts with data:', budgetData, disbursementData);

            // Destroy existing charts if they exist
            if (budgetAllocationChart) {
                budgetAllocationChart.destroy();
                budgetAllocationChart = null;
            }
            if (utilizationChart) {
                utilizationChart.destroy();
                utilizationChart = null;
            }

            // Check if we have any non-zero data
            const hasBudgetData = budgetData && Object.values(budgetData).some(val => val > 0);
            const hasDisbursementData = disbursementData && Object.values(disbursementData).some(val => val > 0);

            // Budget Allocation Chart (Doughnut)
            const budgetAllocationCtx = document.getElementById('budgetAllocationChart');
            if (budgetAllocationCtx) {
                if (hasBudgetData) {
                    budgetAllocationChart = new Chart(budgetAllocationCtx, {
                        type: 'doughnut',
                        data: {
                            labels: [
                                'Asset/Furniture',
                                'Office Supplies',
                                'Postage & Communication',
                                'Printing',
                                'Representation',
                                'Student Development',
                                'Faculty Development',
                                'SEM & Training',
                                'Institutional Membership',
                                'Community Extension'
                            ],
                            datasets: [{
                                data: [
                                    budgetData.asset || 0,
                                    budgetData.office_supply || 0,
                                    budgetData.postage || 0,
                                    budgetData.printing || 0,
                                    budgetData.reservation || 0,
                                    budgetData.student_dev || 0,
                                    budgetData.faculty_dev || 0,
                                    budgetData.sem_training || 0,
                                    budgetData.institutional_mem || 0,
                                    budgetData.community_extension || 0
                                ],
                                backgroundColor: [
                                    '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
                                    '#FF9F40', '#E74C3C', '#95A5A6', '#3498DB', '#2ECC71'
                                ]
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'right',
                                    labels: {
                                        font: {
                                            size: 11
                                        }
                                    }
                                },
                                title: {
                                    display: true,
                                    text: 'Budget Allocation by Category'
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            let label = context.label || '';
                                            if (label) {
                                                label += ': ';
                                            }
                                            label += '₱' + context.parsed.toLocaleString();
                                            return label;
                                        }
                                    }
                                }
                            }
                        }
                    });
                } else {
                    // Show "No Data" message
                    budgetAllocationChart = new Chart(budgetAllocationCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['No Data Available'],
                            datasets: [{
                                data: [1],
                                backgroundColor: ['#e9ecef']
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                title: {
                                    display: true,
                                    text: 'Budget Allocation by Category'
                                },
                                tooltip: {
                                    enabled: false
                                }
                            },
                            elements: {
                                arc: {
                                    borderWidth: 0
                                }
                            }
                        }
                    });
                }
            }

            // Utilization Chart (Bar)
            const utilizationCtx = document.getElementById('utilizationChart');
            if (utilizationCtx) {
                if (hasBudgetData || hasDisbursementData) {
                    utilizationChart = new Chart(utilizationCtx, {
                        type: 'bar',
                        data: {
                            labels: [
                                'Asset', 'Office', 'Postage', 'Printing', 'Representation',
                                'Student Dev', 'Faculty Dev', 'SEM Training', 'Membership', 'Community'
                            ],
                            datasets: [{
                                    label: 'Budget',
                                    data: [
                                        budgetData.asset || 0,
                                        budgetData.office_supply || 0,
                                        budgetData.postage || 0,
                                        budgetData.printing || 0,
                                        budgetData.reservation || 0,
                                        budgetData.student_dev || 0,
                                        budgetData.faculty_dev || 0,
                                        budgetData.sem_training || 0,
                                        budgetData.institutional_mem || 0,
                                        budgetData.community_extension || 0
                                    ],
                                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                                    borderColor: 'rgba(54, 162, 235, 1)',
                                    borderWidth: 1
                                },
                                {
                                    label: 'Disbursed',
                                    data: [
                                        disbursementData.asset || 0,
                                        disbursementData.office_supply || 0,
                                        disbursementData.postage || 0,
                                        disbursementData.printing || 0,
                                        disbursementData.reservation || 0,
                                        disbursementData.student_dev || 0,
                                        disbursementData.faculty_dev || 0,
                                        disbursementData.sem_training || 0,
                                        disbursementData.institutional_mem || 0,
                                        disbursementData.community_extension || 0
                                    ],
                                    backgroundColor: 'rgba(255, 99, 132, 0.5)',
                                    borderColor: 'rgba(255, 99, 132, 1)',
                                    borderWidth: 1
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return '₱' + value.toLocaleString();
                                        }
                                    }
                                }
                            },
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'Budget vs. Disbursement by Category'
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            let label = context.dataset.label || '';
                                            if (label) {
                                                label += ': ';
                                            }
                                            label += '₱' + context.parsed.y.toLocaleString();
                                            return label;
                                        }
                                    }
                                }
                            }
                        }
                    });
                } else {
                    // Show "No Data" message
                    utilizationChart = new Chart(utilizationCtx, {
                        type: 'bar',
                        data: {
                            labels: ['No Data'],
                            datasets: [{
                                label: 'No Data Available',
                                data: [0],
                                backgroundColor: 'rgba(200, 200, 200, 0.5)',
                                borderColor: 'rgba(200, 200, 200, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        callback: function(value) {
                                            return '₱' + value.toLocaleString();
                                        }
                                    }
                                }
                            },
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'Budget vs. Disbursement by Category'
                                },
                                tooltip: {
                                    enabled: false
                                }
                            }
                        }
                    });
                }
            }
        }

        function updateChartsFromDOM() {
            const container = document.getElementById('chartDataContainer');
            if (container) {
                try {
                    const budgetData = JSON.parse(container.dataset.budgetTotals || '{}');
                    const disbursementData = JSON.parse(container.dataset.disbursementTotals || '{}');
                    initializeCharts(budgetData, disbursementData);
                } catch (error) {
                    console.error('Error parsing chart data:', error);
                    // Initialize with empty data
                    initializeCharts({}, {});
                }
            } else {
                // Initialize with empty data if container not found
                initializeCharts({}, {});
            }
        }

        // Initialize charts when page loads
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(updateChartsFromDOM, 100);
        });

        // Listen for Livewire events
        document.addEventListener('livewire:init', () => {
            Livewire.on('chartsUpdated', (event) => {
                console.log('chartsUpdated event received:', event);
                if (event && event[0]) {
                    const {
                        budgetTotals,
                        disbursementTotals
                    } = event[0];
                    initializeCharts(budgetTotals, disbursementTotals);
                } else {
                    setTimeout(updateChartsFromDOM, 100);
                }
            });
        });

        // Fallback for Livewire v2
        document.addEventListener('livewire:load', function() {
            Livewire.on('chartsUpdated', (event) => {
                console.log('chartsUpdated event received (v2):', event);
                if (event && event.budgetTotals) {
                    initializeCharts(event.budgetTotals, event.disbursementTotals);
                } else {
                    setTimeout(updateChartsFromDOM, 100);
                }
            });
        });

        // Listen for any Livewire component updates
        document.addEventListener('livewire:updated', function() {
            console.log('Livewire updated - refreshing charts from DOM');
            setTimeout(updateChartsFromDOM, 150);
        });

        // Refresh charts on window resize
        let resizeTimeout;
        window.addEventListener('resize', function() {
            clearTimeout(resizeTimeout);
            resizeTimeout = setTimeout(updateChartsFromDOM, 250);
        });
    </script>
</div>
