@extends('hr.layout')
@section('title', 'View Allocation Details')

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

            .report-title {
                font-weight: bold;
                font-size: 1.5rem;
                color: #343a40;
                text-align: center;
                margin-bottom: 10px;
                background: linear-gradient(135deg, #089bab 0%, #28a745 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                padding: 10px;
            }

            .report-info {
                padding: 15px 20px;
                border-radius: 10px;
                border: 2px solid #1a1919;
                display: flex;
                justify-content: space-between;
                font-weight: 500;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            }

            #efficiency-details .eff-block {
                display: block;
                padding: 8px 12px;
                border: 1px solid #000;
                border-radius: 6px;
                margin-bottom: 5px;
                background: white;
                font-weight: 500;
            }

            table#allocationTable {
                width: 100%;
                table-layout: auto;
                overflow: hidden;
                border: 1px solid #000;
            }

            table#allocationTable th,
            table#allocationTable td {
                text-align: center;
                vertical-align: middle;
                white-space: nowrap;
                padding: 12px 8px;
            }

            table#allocationTable thead {
                color: #000;
                font-weight: 600;
            }

            table#allocationTable tbody tr:nth-child(even) {
                background-color: #f8f9fa;
            }

            table#allocationTable tbody tr:hover {
                background-color: #e3f2fd;
            }

            .employee-count-container {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
            }

            .employee-count {
                font-weight: bold;
                font-size: 12px;
                color: #089bab;
                min-width: 30px;
            }

            .grand-total-row {
                color: white;
                font-weight: bold;
                font-size: 1.1em;
            }

            .grand-total-row td {
                border: none !important;
                padding: 15px 8px !important;
            }

            .text-display {
                padding: 8px 12px;
                background: #f8f9fa;
                border: 1px solid #dee2e6;
                border-radius: 4px;
                min-height: 38px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-weight: 500;
            }

            .amount-display {
                font-weight: bold;
                color: #28a745;
                font-size: 1.1em;
            }

            .header-section {
                padding: 20px;
                border-radius: 8px;
                margin-bottom: 20px;
            }

            .report-info {
                width: 100%;
            }

            /* ============================================= */
            /* ENHANCED PRINT STYLES - FIT TABLE ON ONE PAGE */
            /* ============================================= */
            @media print {

                /* Page settings - use landscape for more horizontal space */
                @page {
                    size: A4 portrait;
                    margin: 0.3cm;
                }
                

                /* Hide non-printable elements */
                .no-print,
                .iq-footer,
                .spinner,
                .btn,
                .action-buttons {
                    display: none !important;
                }

                * {
                    background: transparent !important;
                    background-image: none !important;
                }

                /* Compact the header section */
                .header-section {
                    padding: 5px 0;
                    margin-bottom: 5px;
                }

                .header-section div[style*="font-size:32px"] {
                    font-size: 20px !important;
                }

                .header-section div[style*="font-size:28px"] {
                    font-size: 18px !important;
                }

                /* Compact report info bar */
                .report-info {
                    padding: 8px 12px;
                    margin-top: 2px;
                    margin-bottom: 2px;
                    border: 1px solid #000 !important;
                }

                .report-info .mb-2 {
                    margin-bottom: 4px !important;
                    font-size: 11px;
                }

                .eff-block {
                    padding: 4px 8px !important;
                    font-size: 12px !important;
                }

                /* Table styling for print - CRITICAL FOR FITTING ON ONE PAGE */
                table#allocationTable,
                table#allocationTable th,
                table#allocationTable td {
                    border: 1.5px solid #000 !important;
                    border-color: #000 !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                    color-adjust: exact !important;
                    padding: 4px 2px !important;
                    line-height: 0.5cm;
                }

                /* Ensure header borders are also black */
                table#allocationTable thead th {
                    border: 1.5px solid #000 !important;
                    border-color: #000 !important;
                    background-color: #f2f2f2 !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }

                /* Table row borders */
                table#allocationTable tbody tr {
                    page-break-inside: avoid;
                }

                table#allocationTable tbody td {
                    border: 1.5px solid #000 !important;
                    border-color: #000 !important;
                }

                /* Specific column widths - adjust as needed */
                table#allocationTable th:nth-child(1),
                /* SL */
                table#allocationTable td:nth-child(1) {
                    width: 5%;
                }

                table#allocationTable th:nth-child(2),
                /* Trade */
                table#allocationTable td:nth-child(2) {
                    width: 25%;
                }

                table#allocationTable th:nth-child(3),
                /* No. Of Employee */
                table#allocationTable td:nth-child(3) {
                    width: 20%;
                }

                table#allocationTable th:nth-child(4),
                /* Days */
                table#allocationTable td:nth-child(4) {
                    width: 10%;
                }

                table#allocationTable th:nth-child(5),
                /* Rate */
                table#allocationTable td:nth-child(5) {
                    width: 10%;
                }

                table#allocationTable th:nth-child(6),
                /* Amount */
                table#allocationTable td:nth-child(6) {
                    width: 15%;
                }

                table#allocationTable th:nth-child(7),
                /* Remark */
                table#allocationTable td:nth-child(7) {
                    width: 15%;
                }

                /* Compact the inwords section */
                .text-left[style*="margin-top:30px"] {
                    margin-top: 10px !important;
                    font-size: 10px !important;
                }

                /* Signature section - more compact */
                .d-flex.justify-content-between[style*="margin-top:50px"],
                .d-flex.justify-content-between[style*="margin-top:60px"] {
                    margin-top: 20px !important;
                }

                .d-flex.justify-content-between .text-center {
                    font-size: 12px;
                }

                .d-flex.justify-content-between .border-top {
                    border-top: 1px solid #000 !important;
                    padding-top: 4px !important;
                }

                /* Avoid page breaks inside critical elements */
                .report-info,
                table#allocationTable,
                .text-left,
                .d-flex {
                    page-break-inside: avoid;
                    break-inside: avoid;
                }

                /* Force table to stay together on one page if possible */
                table#allocationTable {
                    page-break-inside: avoid;
                    break-inside: avoid;
                }

                /* Ensure grand total row stays with table */
                table#allocationTable tfoot,
                table#allocationTable .grand-total-row {
                    page-break-before: avoid;
                }

                /* Hide any overflow that might cause multiple pages */
                .table-responsive {
                    overflow: visible !important;
                }

                /* Reduce spacing in various elements */
                .mb-2,
                .mt-2,
                .p-2,
                .p-3 {
                    margin-bottom: 2px !important;
                    margin-top: 2px !important;
                    padding: 2px !important;
                }

                /* Compact the main content area */
                .main-content,
                .main-content-inner,
                .page-content {
                    padding: 0 !important;
                    margin: 0 !important;
                }

                /* Remove box shadows for print */
                .report-info,
                .header-section {
                    box-shadow: none !important;
                }

                /* Style for the grand total row */
                .grand-total-row td {
                    padding: 5px 4px !important;
                    font-size: 20px;
                }
            }
        </style>
    @endpush

    <div class="main-content bg-white">
        <div class="main-content-inner">
            <div class="page-content">

                <div class="header-section">
                    <div class="text-center">
                        <div style="font-weight:bold; font-size:32px">{{ $tradeData[0]->hr_unit_name }}</div>
                        <div>{{ $tradeData[0]->hr_unit_address }}</div>
                        <div style="font-weight:bold; font-size:28px">Production Incentive Bill</div>
                    </div>

                </div>

                <div class="report-info">
                    <div class="d-flex justify-content-between align-items-start w-100 flex-nowrap">
                        <!-- Left Side -->
                        <div class="pe-4 flex-grow-1">
                            <div class="mb-2">
                                <strong>Line No:</strong> {{ $incentiveData->hr_line_name ?? '-' }}
                            </div>
                            <div class="mb-2">
                                <strong> Buyer Name:</strong>
                                {{ $incentiveData->buyers ?? '-' }}
                            </div>
                            <div class="mb-2">
                                <strong>Style No:</strong>
                                {{ $incentiveData->style_nos ?? '-' }}
                            </div>
                            <div class="mb-2">
                                <strong> Bill Period:</strong>
                                {{ $incentiveData->dates ?? '-' }}
                            </div>
                        </div>

                        <!-- Right Side -->
                        <div class="text-end" style="width: 280px;">
                            @php
                                $efficiencies = json_decode($incentiveData->efficiency_info, true);
                                $totalAvg = 0;
                                $count = 0;
                                $minEff = null;
                            @endphp

                            @if (!empty($efficiencies))
                                <div class="eff-block-wrapper">
                                    @foreach ($efficiencies as $eff)
                                        <div class="eff-block">
                                            {{ \Carbon\Carbon::parse($eff['report_date'])->format('d-m-y') }} :
                                            {{ number_format($eff['avg_efficiency'], 2) }}%
                                        </div>

                                        @php
                                            $totalAvg += $eff['avg_efficiency'];
                                            $count++;

                                            if ($minEff === null || $eff['avg_efficiency'] < $minEff) {
                                                $minEff = $eff['avg_efficiency'];
                                            }
                                        @endphp
                                    @endforeach

                                    {{-- <div class="eff-block mt-2">
                                        <strong>Avg Efficiency :</strong>
                                        {{ $count ? number_format($totalAvg / $count, 2) : 0 }}%
                                    </div> --}}

                                    <div class="eff-block">
                                        <strong>Efficiency :</strong>
                                        {{ $minEff !== null ? number_format($minEff, 2) : 0 }}%
                                    </div>
                                </div>
                            @else
                                <div class="eff-block">
                                    <strong>No efficiency data available</strong>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="text-right">
                    <strong>Bill Date : {{ $incentiveData->bill_date }}</strong>
                    <div>
                        {{-- Spinner --}}
                        <div class="spinner"><i class="fa fa-spinner fa-spin"></i> Loading...</div>

                        <div class="table-responsive">
                            <table id="allocationTable" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>SL</th>
                                        <th>Trade</th>
                                        <th>N0. Of Employee</th>
                                        <th>Days</th>
                                        <th>Rate</th>
                                        <th>Amount</th>
                                        <th>Remark</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if (isset($tradeData) && count($tradeData) > 0)
                                        @php
                                            $grandTotalEmployees = 0;
                                            $grandTotalAmount = 0;
                                            $key = 1;
                                        @endphp

                                        @foreach ($tradeData as $trade)
                                            @php
                                                $tradeTotal = 0;
                                                $tradeAmount = 0;
                                                $amount = $trade->rate * $trade->total_employees * 3;
                                            @endphp
                                            <tr>
                                                <td>{{ $key++ }}</td>
                                                <td>{{ $trade->name }}</td>
                                                <td>{{ $trade->total_employees }}</td>
                                                <td>3</td>
                                                <td>{{ $trade->rate }}</td>
                                                <td>{{ $amount }}</td>

                                                <td>
                                                    {{ $trade->remark ?? '-' }}
                                                </td>
                                            </tr>
                                            @php
                                                $grandTotalEmployees += $trade->total_employees;
                                                $grandTotalAmount += $amount;
                                            @endphp
                                        @endforeach

                                        {{-- Grand Total Row --}}
                                        <tr>
                                            <td colspan="2" class="text-end">
                                                <strong>GRAND TOTAL:</strong>
                                            </td>
                                            <td><strong>{{ $grandTotalEmployees }}</strong></td>
                                            <td>-</td>
                                            <td>-</td>
                                            <td><strong>৳ {{ number_format($grandTotalAmount, 2) }}</strong></td>
                                            <td>-</td>
                                        </tr>
                                    @else
                                        <tr>
                                            <td colspan="{{ (isset($dates) ? count($dates) : 0) + 5 }}"
                                                class="text-center py-4">
                                                <div class="empty-state">
                                                    <i class="fa fa-info-circle fa-2x text-muted mb-2"></i>
                                                    <div class="text-muted">No allocation data found</div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endif
                                </tbody>
                            </table>

                        </div>
                        @php
                            $whole = floor($grandTotalAmount);
                            $decimal = round(($grandTotalAmount - $whole) * 100);
                        @endphp

                        <div class="text-left" style="margin-top:10px; font-size: 16px; border: 1px solid #000; padding: 10px; border-radius: 5px;"><strong>Inwords</strong> :
                            {{ numberToWords($whole) }} Taka
                            @if ($decimal > 0)
                                and {{ numberToWords($decimal) }} Paisa
                            @endif
                        </div>

                        <div class="d-flex justify-content-between" style="margin-top:250px">
                            <div class="text-center mx-2">
                                <div class="d-inline-block border-top border-dotted pt-2 px-2">Prepared By</div>
                            </div>
                            <div class="text-center mx-2">
                                <div class="d-inline-block border-top border-dotted pt-2 px-2">AGM / DMG (Production)</div>
                            </div>
                            <div class="text-center mx-2">
                                <div class="d-inline-block border-top border-dotted pt-2 px-2">DGM (HRD & M)</div>
                            </div>
                            <div class="text-center mx-2">
                                <div class="d-inline-block border-top border-dotted pt-2 px-2">DGM / GM (IE)</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between" style="margin-top:60px">

                            <div class="text-center mx-2">
                                <p>{{ $incentiveData->received_by ?? '-' }}</p>
                                <div class="d-inline-block border-top border-dotted pt-2 px-2">
                                    Received By
                                </div>
                            </div>

                            <div class="text-center mx-2">
                                <div class="d-inline-block border-top border-dotted pt-2 px-2">
                                    Authorized By
                                </div>
                            </div>

                        </div>

                        <div class="row mt-4 no-print">
                            <div class="col-md-12 text-center">
                                <a href="{{ route('incentive.allocations.list') }}"
                                    class="btn btn-primary btn-lg px-5 py-3">
                                    <i class="fa fa-arrow-left"></i> Back to List
                                </a>
                                <button type="button" class="btn btn-success btn-lg px-5 py-3" onclick="window.print()">
                                    <i class="fa fa-print"></i> Print Report
                                </button>
                                <a href="{{ route('incentive.allocations.sheet', $incentiveData->id) }}"
                                    class="btn btn-warning btn-lg px-5 py-3">
                                    <i class="fa fa-file"></i> Sheet View
                                </a>
                            </div>
                        </div>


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
                        foreach (
                            [1000000000 => 'Billion', 1000000 => 'Million', 1000 => 'Thousand']
                            as $value => $name
                        ) {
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
                }
            @endphp


            @push('js')
                <script>
                    $(document).ready(function() {
                        // Hide spinner when page loads
                        $('.spinner').hide();
                    });
                </script>
            @endpush
        @endsection
