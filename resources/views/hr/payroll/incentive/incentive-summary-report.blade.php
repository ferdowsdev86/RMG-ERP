@extends('hr.layout')
@section('title', 'Incentive Summary Report')

@section('main-content')
    @push('css')
        <style>
            .spinner {
                display: none;
                text-align: center;
                padding: 20px;
            }

            .spinner i {
                font-size: 24px;
                color: #089bab;
            }

            .loading-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.6);
                display: none;
                justify-content: center;
                align-items: center;
                z-index: 9999;
            }

            .loading-content {
                background: white;
                padding: 20px 30px;
                border-radius: 8px;
                text-align: center;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
            }

            .loading-spinner {
                font-size: 2rem;
                color: #17a2b8;
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                0% {
                    transform: rotate(0deg);
                }

                100% {
                    transform: rotate(360deg);
                }
            }

            .report-header {
                text-align: center;
                margin-bottom: 20px;
            }

            .company-name {
                font-weight: bold;
                font-size: 32px;
                color: #000;
            }

            .company-address {
                font-size: 14px;
                color: #000;
            }

            .plant-name {
                font-weight: bold;
                font-size: 18px;
                margin-top: 5px;
            }

            .floor-name {
                font-size: 16px;
                font-weight: bold;
                margin-top: 5px;
            }

            .report-title {
                font-weight: bold;
                font-size: 24px;
                color: #000;
                margin: 15px 0;
                text-align: center;
            }

            .filter-section {
                background: #f8f9fa;
                padding: 20px;
                border-radius: 8px;
                margin-bottom: 20px;
                border: 1px solid #dee2e6;
            }

            .filter-card {
                background: white;
                padding: 20px;
                border-radius: 8px;
            }

            .filter-label {
                font-weight: 600;
                color: #495057;
                margin-bottom: 8px;
                font-size: 0.9rem;
            }

            .filter-select{
                border: 1px solid #ced4da;
                border-radius: 4px;
                padding: 8px 12px;
                width: 100%;
            }
            .filter-input {
                border: 1px solid #ced4da;
                border-radius: 8px;
                padding: 4px;
                width: 100%;
            }

            .filter-select:focus,
            .filter-input:focus {
                border-color: #17a2b8;
                outline: none;
            }

            .btn-filter {
                background: #17a2b8;
                color: white;
                border: none;
                padding: 8px 20px;
                border-radius: 4px;
                cursor: pointer;
                font-weight: 600;
            }

            .btn-filter:hover {
                background: #138496;
            }

            .btn-reset {
                background: #6c757d;
                color: white;
                border: none;
                padding: 10px 20px;
                border-radius: 4px;
                cursor: pointer;
                font-weight: 600;
            }

            .btn-reset:hover {
                background: #5a6268;
            }

            .btn-print {
                background: #28a745;
                color: white;
                border: none;
                padding: 8px 20px;
                border-radius: 4px;
                cursor: pointer;
                font-weight: 600;
                margin-left: 10px;
            }

            .btn-print:hover {
                background: #218838;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            table th,
            table td {
                text-align: center;
                vertical-align: middle;
                padding: 10px 8px;
                border: 1px solid #000;
            }

            table thead th {
                background: #f2f2f2;
                color: #000;
                font-weight: 600;
                border: 1px solid #000;
            }

            table tbody tr:nth-child(even) {
                background-color: #f8f9fa;
            }

            .table-responsive {
                overflow-x: auto;
                min-height: 300px;
            }

            .total-section {
                margin-top: 20px;
                padding: 10px;
                border: 1px solid #000;
                border-radius: 5px;
                background: #f8f9fa;
            }

            .inwords-section {
                margin-top: 10px;
                padding: 10px;
                border: 1px solid #000;
                border-radius: 5px;
                font-size: 16px;
            }

            .signature-section {
                display: flex;
                justify-content: space-between;
                margin-top: 50px;
            }

            .signature-item {
                text-align: center;
                width: 23%;
            }

            .signature-line {
                border-top: 1px dotted #000;
                padding-top: 5px;
                margin-top: 5px;
            }

            .empty-state {
                text-align: center;
                padding: 60px 20px;
                color: #6c757d;
            }

            .empty-state i {
                font-size: 4rem;
                margin-bottom: 15px;
                opacity: 0.5;
            }

            /* Print Styles */
            @media print {

                .filter-section,
                .btn-filter,
                .btn-reset,
                .btn-print,
                .loading-overlay,
                .no-print,
                .iq-footer {
                    display: none !important;
                }

                * {
                    background: transparent !important;
                    background-image: none !important;
                }

                .main-content,
                .main-content-inner,
                .page-content {
                    padding: 0 !important;
                    margin: 0 !important;
                }

                @page {
                    size: A4 portrait;
                    margin: 1cm;
                }

                table th,
                table td {
                    border: 1px solid #000 !important;
                }

                table thead th {
                    background: #f2f2f2 !important;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                }

                .signature-line {
                    border-top: 1px dotted #000 !important;
                }

                .inwords-section,
                .total-section {
                    border: 1px solid #000 !important;
                }
            }
        </style>
    @endpush

    <div class="main-content bg-white">
        <div class="main-content-inner">
            <div class="page-content">

                <!-- Loading Overlay -->
                <div id="loadingOverlay" class="loading-overlay">
                    <div class="loading-content">
                        <i class="fa fa-spinner loading-spinner"></i>
                        <p>Loading data...</p>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="filter-section no-print">
                    <div class="filter-card">
                        <form method="GET" action="{{ route('employee.allocations.report') }}" id="filterForm">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="filter-label">Unit <span class="text-danger">*</span></div>
                                    <select name="unit_id" class="filter-select" id="unit_id" required>
                                        <option value="">Select Unit</option>
                                        @foreach ($units as $unit)
                                            <option value="{{ $unit->hr_unit_id }}"
                                                {{ request('unit_id') == $unit->hr_unit_id ? 'selected' : '' }}>
                                                {{ $unit->hr_unit_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <div class="filter-label">Floor</div>
                                    <select name="floor_id" class="filter-select" id="floor_id">
                                        <option value="">All Floors</option>
                                        @if(request('unit_id') && isset($floors) && count($floors) > 0)
                                            @foreach ($floors as $floor)
                                                <option value="{{ $floor->hr_floor_id }}"
                                                    {{ request('floor_id') == $floor->hr_floor_id ? 'selected' : '' }}>
                                                    {{ $floor->hr_floor_name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <div class="filter-label">Shift</div>
                                    <select name="shift" class="filter-select" id="shift">
                                        <option value="">All Shifts</option>
                                        <option value="1" {{ request('shift') == '1' ? 'selected' : '' }}>Day</option>
                                        <option value="2" {{ request('shift') == '2' ? 'selected' : '' }}>Night
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <div class="filter-label">Half</div>
                                    <select name="half" class="filter-select" id="half">
                                        <option value="all" {{ request('half') == 'all' ? 'selected' : '' }}>All
                                        </option>
                                        <option value="1" {{ request('half') == '1' ? 'selected' : '' }}>1st</option>
                                        <option value="2" {{ request('half') == '2' ? 'selected' : '' }}>2nd</option>
                                    </select>
                                </div>

                            </div>

                            <div class="row mt-3">
                                <div class="col-md-3">
                                    <div class="filter-label">Month & Year <span class="text-danger">*</span></div>
                                    <input type="month" name="date" id="date" class="filter-input"
                                        value="{{ request('date') ? request('date') : '' }}" required>
                                </div>
                                <div class="col-md-9 text-right mt-4">
                                    <button type="submit" class="btn-filter">
                                        <i class="fa fa-search"></i> Search
                                    </button>
                                    <a href="{{ route('employee.allocations.report') }}" class="btn-reset">
                                        <i class="fa fa-refresh"></i> Reset
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Report Display Section -->
                @if (isset($reportData) && count($reportData) > 0)
                    <div id="reportContent">
                        <!-- Company Header -->
                        <div class="report-header">
                            <div class="company-name">Cutting Edge Industries Ltd.</div>
                            @php
                                $oprTypes = collect($reportData)->pluck('opr_name')->unique();

                                if ($oprTypes->count() == 1) {
                                    $plantName = $oprTypes->first() . ' Plant';
                                } elseif ($oprTypes->count() > 1) {
                                    $plantName = 'Sewing & Finishing Plant';
                                } else {
                                    $plantName = '';
                                }
                            @endphp
                            <div class="company-address">{{ $plantName }}</div>
                            <div class="company-address">South Salna, Salna Bazaar, Gazipur.</div>
                            @if (request('floor_id') && request('floor_id') != '')
                                @php
                                    $floorName = '';
                                    if(isset($floors) && count($floors) > 0) {
                                        foreach($floors as $floor) {
                                            if($floor->hr_floor_id == request('floor_id')) {
                                                $floorName = $floor->hr_floor_name;
                                                break;
                                            }
                                        }
                                    }
                                @endphp
                                @if($floorName)
                                    <div class="floor-name">Floor : {{ $floorName }}</div>
                                @elseif(isset($selectedFloor) && $selectedFloor)
                                    <div class="floor-name">Floor : {{ $selectedFloor->hr_floor_name }}</div>
                                @endif
                            @endif
                        </div>

                        <!-- Report Title -->
                        <div class="report-title">
                            Incentive Summary
                            @php
                                $date = request('date');
                                $half = request('half', 'all');
                                $monthYear = '';
                                $halfText = '';
                                $year = '';
                                if ($date) {
                                    $monthYear = date('F', strtotime($date . '-01'));
                                    $year = date('y', strtotime($date . '-01'));
                                    if ($half == 1
                                    ) {
                                        $halfText = '(1st Half)';
                                    } elseif ($half == 2) {
                                        $halfText = '(2nd Half)';
                                    } else {
                                        $halfText = '(Full Month)';
                                    }
                                }
                            @endphp
                            Month of {{ $monthYear }} {{ $halfText }} -{{ $year }}
                        </div>

                        <!-- Table Section -->
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th width="10%">SL</th>
                                        <th width="40%">Line</th>
                                        <th width="25%">Number of Bill</th>
                                        <th width="25%">Total Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $grandTotal = 0; @endphp
                                    @foreach ($reportData as $index => $item)
                                        @php $grandTotal += $item->total_amount; @endphp
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td>{{ 'Line-' }}{{ $item->hr_line_name ?? 'N/A' }}</td>
                                            <td>{{ $item->total_quantity ?? 0 }}</td>
                                            <td>{{ number_format($item->total_amount ?? 0, 0) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr style="font-weight: bold;">
                                        <td colspan="2" class="text-end"><strong>Total:</strong></td>
                                        <td><strong>{{ $reportData->sum('total_quantity') }}</strong></td>
                                        <td><strong>{{ number_format($grandTotal, 0) }}</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <!-- Inwords Section -->
                        <div class="inwords-section">
                            <strong>Inwords :</strong> {{ numberToWords($grandTotal) }} Taka Only.
                        </div>

                        <!-- Signature Section -->
                        <div class="signature-section" style="margin-top:250px">
                            <div class="signature-item">
                                <div class="signature-line">Prepared by</div>
                            </div>
                            <div class="signature-item">
                                <div class="signature-line">Checked by</div>
                            </div>
                            <div class="signature-item">
                                <div class="signature-line">Authorized by</div>
                            </div>
                        </div>
                    </div>

                    <!-- Print Button (Bottom) -->
                    <div class="row mt-4 no-print">
                        <div class="col-md-12 text-center">
                            <a href="{{ route('employee.allocations.report') }}" class="btn btn-primary btn-lg px-5 py-3">
                                <i class="fa fa-arrow-left"></i> Back
                            </a>
                            <button type="button" class="btn btn-success btn-lg px-5 py-3" onclick="window.print()">
                                <i class="fa fa-print"></i> Print Report
                            </button>
                        </div>
                    </div>
                @else
                    <!-- Empty State -->
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th width="5%">SL</th>
                                    <th width="70%">Line</th>
                                    <th width="25%">Total Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="3" class="empty-state">
                                        @if (request()->filled('unit_id') && request()->filled('date'))
                                            <i class="fa fa-search"></i>
                                            <p>No data found for the selected filters</p>
                                            <small>Please try different filter criteria</small>
                                        @else
                                            <i class="fa fa-filter"></i>
                                            <p>Please select Unit and Month/Year to search</p>
                                            <small>Use the filters above to generate report</small>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @php
        function numberToWords($number)
        {
            $hyphen = ' ';
            $conjunction = ' and ';
            $separator = ' ';
            $negative = 'Negative ';
            $decimal = ' point ';
            $dictionary = [
                0 => 'Zero',
                1 => 'One',
                2 => 'Two',
                3 => 'Three',
                4 => 'Four',
                5 => 'Five',
                6 => 'Six',
                7 => 'Seven',
                8 => 'Eight',
                9 => 'Nine',
                10 => 'Ten',
                11 => 'Eleven',
                12 => 'Twelve',
                13 => 'Thirteen',
                14 => 'Fourteen',
                15 => 'Fifteen',
                16 => 'Sixteen',
                17 => 'Seventeen',
                18 => 'Eighteen',
                19 => 'Nineteen',
                20 => 'Twenty',
                30 => 'Thirty',
                40 => 'Forty',
                50 => 'Fifty',
                60 => 'Sixty',
                70 => 'Seventy',
                80 => 'Eighty',
                90 => 'Ninety',
                100 => 'Hundred',
                1000 => 'Thousand',
                1000000 => 'Million',
                1000000000 => 'Billion',
            ];

            if (!is_numeric($number)) {
                return false;
            }

            if ($number >= 0 && (int) $number < 21) {
                return $dictionary[(int) $number];
            } elseif ($number < 100) {
                $tens = ((int) ($number / 10)) * 10;
                $units = $number % 10;
                return $dictionary[$tens] . ($units ? $hyphen . $dictionary[$units] : '');
            } elseif ($number < 1000) {
                $hundreds = (int) ($number / 100);
                $remainder = $number % 100;
                return $dictionary[$hundreds] .
                    ' Hundred' .
                    ($remainder ? $conjunction . numberToWords($remainder) : '');
            } else {
                foreach ([1000000000 => 'Billion', 1000000 => 'Million', 1000 => 'Thousand'] as $value => $name) {
                    if ($number >= $value) {
                        $quotient = (int) ($number / $value);
                        $remainder = $number % $value;
                        return numberToWords($quotient) .
                            ' ' .
                            $name .
                            ($remainder ? $separator . numberToWords($remainder) : '');
                    }
                }
            }
            return (string) $number;
        }
    @endphp

    @push('js')
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            (function($) {
                'use strict';

                $(document).ready(function() {
                    // Function to load floors
                    function loadFloors(unitId, selectedFloorId) {
                        var floorSelect = $('#floor_id');
                        
                        if (unitId) {
                            floorSelect.html('<option value="">Loading...</option>');
                            floorSelect.prop('disabled', true);

                            $.ajax({
                                url: '{{ route('get.floors') }}',
                                type: 'GET',
                                data: {
                                    unit_id: unitId
                                },
                                success: function(response) {
                                    floorSelect.html('<option value="">All Floors</option>');
                                    if (response && response.length > 0) {
                                        $.each(response, function(key, floor) {
                                            var selected = (selectedFloorId && selectedFloorId == floor.hr_floor_id) ? 'selected' : '';
                                            floorSelect.append('<option value="' + floor.hr_floor_id + '" ' + selected + '>' + floor.hr_floor_name + '</option>');
                                        });
                                    }
                                    floorSelect.prop('disabled', false);
                                },
                                error: function(xhr, status, error) {
                                    console.error('Error loading floors:', error);
                                    floorSelect.html('<option value="">Error loading floors</option>');
                                    floorSelect.prop('disabled', false);
                                }
                            });
                        } else {
                            floorSelect.html('<option value="">All Floors</option>');
                            floorSelect.prop('disabled', false);
                        }
                    }

                    // Initial load - if unit is already selected, load its floors
                    var initialUnitId = $('#unit_id').val();
                    var initialFloorId = '{{ request('floor_id') }}';
                    if (initialUnitId) {
                        loadFloors(initialUnitId, initialFloorId);
                    }

                    // Dynamic floor loading based on unit selection
                    $('#unit_id').on('change', function() {
                        var unitId = $(this).val();
                        loadFloors(unitId, null);
                    });

                    // Form submission with validation and loading overlay
                    $('#filterForm').on('submit', function(e) {
                        var unitId = $('#unit_id').val();
                        var date = $('#date').val();

                        if (!unitId) {
                            e.preventDefault();
                            Swal.fire({
                                icon: 'warning',
                                title: 'Validation Error',
                                text: 'Please select a unit.',
                                confirmButtonColor: '#17a2b8'
                            });
                            return false;
                        }

                        if (!date) {
                            e.preventDefault();
                            Swal.fire({
                                icon: 'warning',
                                title: 'Validation Error',
                                text: 'Please select month and year.',
                                confirmButtonColor: '#17a2b8'
                            });
                            return false;
                        }

                        $('#loadingOverlay').css('display', 'flex');
                        return true;
                    });

                    // Print functionality
                    $('#printBtn').on('click', function() {
                        window.print();
                    });

                    $('#loadingOverlay').hide();
                });

            })(jQuery);
        </script>
    @endpush
@endsection