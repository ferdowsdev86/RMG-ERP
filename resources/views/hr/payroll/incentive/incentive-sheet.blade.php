@extends('hr.layout')
@section('title', 'Production Incentive Sheet')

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

            .header-section {
                padding: 20px 0;
                border-radius: 8px;
                margin-bottom: 20px;
            }

            .company-name {
                font-weight: bold;
                font-size: 32px;
                color: #000;
                text-transform: uppercase;
                margin-bottom: 5px;
            }

            .incentive-title {
                font-weight: bold;
                font-size: 20px;
                color: #000;
                text-transform: uppercase;
                margin-bottom: 20px;
                border-bottom: 2px solid #000;
                display: inline-block;
                padding-bottom: 5px;
            }

            .info-row {
                display: flex;
                gap: 10px;
                margin-bottom: 8px;
            }

            .info-label {
                min-width: 120px;
                font-weight: 600;
            }

            .info-value {
                font-weight: 500;
            }

            .info-border-box {
                border: 2px solid #000;
                padding: 15px;
                margin-bottom: 20px;
                border-radius: 5px;
            }

            table#allocationTable {
                width: 100%;
                border-collapse: collapse;
            }

            table#allocationTable th,
            table#allocationTable td {
                text-align: center;
                padding: 8px;
                border: 1px solid #000;
                font-size: 13px;
            }

            table#allocationTable thead th {
                background: #f2f2f2;
                font-weight: 600;
            }

            table#allocationTable tbody tr:nth-child(even) {
                background-color: #f9f9f9;
            }

            .signature-section {
                margin-top: 100px;
                display: flex;
                justify-content: space-between;
            }

            .signature-box {
                text-align: center;
                width: 160px;
            }

            .signature-line {
                border-top: 1px dashed #000;
                padding-top: 5px;
                margin-top: 50px;
            }

            /* =========================
                PRINT STYLES
            ========================= */

            @media print {

                @page {
                    size: A4 portrait;
                }

                /* body {
                    background: #fff;
                    font-size: 11px;
                    -webkit-print-color-adjust: exact;
                    print-color-adjust: exact;
                } */

                .no-print,
                .spinner,
                .iq-footer,
                .btn {
                    display: none !important;
                }

                .main-content {
                    padding: 0;
                    margin: 0;
                }

                .company-name {
                    font-size: 22px;
                }

                .incentive-title {
                    font-size: 16px;
                }

                .info-border-box {
                    padding: 10px;
                }

                table#allocationTable {
                    width: 100%;
                    table-layout: fixed;
                    font-size: 10px;
                }

                table#allocationTable th {
                    /* padding: 4px !important; */
                    /* border: 1px solid #000 !important; */
                    word-wrap: break-word;
                }

                thead {
                    display: table-header-group;
                }

                tr {
                    page-break-inside: avoid;
                }

                .signature-section {
                    margin-top: 60px;
                    page-break-inside: avoid;
                }

                .row {
                    display: flex;
                    flex-wrap: wrap;
                }

                .col-md-8 {
                    width: 66%;
                    float: left;
                }

                .col-md-4 {
                    width: 34%;
                    float: left;
                }

            }
        </style>
    @endpush

    <div class="main-content bg-white">
        <div class="main-content-inner">
            <div class="container-fluid">
                <div class="header-section text-center">
                    <div class="company-name">CUTTING EDGE INDUSTRIES LTD.</div>
                    <div class="incentive-title">PRODUCTION INCENTIVE SHEET</div>
                </div>

                <!-- Main Info Row with Border -->
                <div class="row">
                    <div class="col-md-12">
                        <div class="info-border-box">
                            <div class="row">
                                <!-- Left Side Column -->
                                <div class="col-md-8">
                                    <div class="info-row">
                                        <span class="info-label">Line No:</span>
                                        <span class="info-value">{{ $lineData->hr_line_name ?? 'N/A' }}</span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Buyer:</span>
                                        <span class="info-value">
                                            @if ($efficiencyData->isNotEmpty() && isset($efficiencyData[0]->buyers))
                                                @if (is_array($efficiencyData[0]->buyers))
                                                    {{ implode(', ', $efficiencyData[0]->buyers) }}
                                                @else
                                                    {{ $efficiencyData[0]->buyers ?? 'N/A' }}
                                                @endif
                                            @else
                                                N/A
                                            @endif
                                        </span>
                                    </div>
                                    <div class="info-row">
                                        <span class="info-label">Style:</span>
                                        <span class="info-value">
                                            @if ($efficiencyData->isNotEmpty() && isset($efficiencyData[0]->style_nos))
                                                @if (is_array($efficiencyData[0]->style_nos))
                                                    {{ implode(', ', $efficiencyData[0]->style_nos) }}
                                                @else
                                                    {{ $efficiencyData[0]->style_nos ?? 'N/A' }}
                                                @endif
                                            @else
                                                N/A
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <!-- Right Side Column -->
                                <div class="col-md-4">
                                    <div class="info-row">
                                        <span class="info-label">Plan Average EIF%:</span>
                                        <span class="info-value">65%-70%-75%</span>
                                    </div>

                                    @php
                                        $avgEfficiency = 0;
                                        $count = 0;
                                        $minEfficiency = null;

                                        if ($efficiencyData->isNotEmpty()) {
                                            foreach ($efficiencyData as $eff) {
                                                $value = $eff->avg_efficiency ?? 0;

                                                $avgEfficiency += $value;
                                                $count++;

                                                if ($minEfficiency === null || $value < $minEfficiency) {
                                                    $minEfficiency = $value;
                                                }
                                            }

                                            $avgEfficiency = $count > 0 ? $avgEfficiency / $count : 0;
                                        }
                                    @endphp

                                    {{-- <div class="info-row">
                                        <span class="info-label">EFFICIENCY (AVG):</span>
                                        <span class="info-value">
                                            {{ number_format($avgEfficiency, 2) }}%
                                        </span>
                                    </div> --}}

                                    <div class="info-row">
                                        <span class="info-label">EFFICIENCY:</span>
                                        <span class="info-value">
                                            {{ $minEfficiency !== null ? number_format($minEfficiency, 2) : 0 }}%
                                        </span>
                                    </div>

                                    <div class="info-row">
                                        <span class="info-label">Working Day:</span>
                                        <span class="info-value">{{ count($dates) }} Days</span>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="pl-2 mb-4">
                    <div class="info-row">
                        <span class="info-label">Bill Period Date:</span>
                        <span class="info-value">
                            @if (!empty($dates))
                                @php
                                    $startDate = \Carbon\Carbon::parse($dates[0]);
                                    $endDate = \Carbon\Carbon::parse(end($dates));
                                @endphp

                                @if ($startDate->format('m') != $endDate->format('m'))
                                    {{ $startDate->format('M') }} & {{ $endDate->format('M') }}
                                @else
                                    {{ $startDate->format('M') }}
                                @endif

                                ({{ $startDate->format('d') }} to {{ $endDate->format('d') }}) -
                                {{ $startDate->format('Y') }}
                            @endif
                        </span>
                    </div>
                </div>

                {{-- Spinner --}}
                <div class="spinner"><i class="fa fa-spinner fa-spin"></i> Loading...</div>

                <div class="table-responsive">
                    <table id="allocationTable" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>S.I. No</th>
                                <th>Name</th>
                                <th>Card No.</th>
                                <th>Designation</th>
                                @foreach ($dates as $date)
                                    <th>{{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}</th>
                                @endforeach
                                <th>Amount</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (isset($formattedData) && count($formattedData) > 0)
                                @php $sl = 1; @endphp
                                @foreach ($formattedData as $employee)
                                    <tr>
                                        <td>{{ $sl++ }}</td>
                                        <td>{{ $employee['as_name'] }}</td>
                                        <td>{{ $employee['associate_id'] }}</td>
                                        <td>{{ $employee['designation_name'] }}</td>
                                        @foreach ($dates as $date)
                                            <td>
                                                @php
                                                    $eff = $efficiencyData->firstWhere('report_date', $date);
                                                    echo $eff ? number_format($eff->avg_efficiency, 2) . '%' : '-';
                                                @endphp
                                            </td>
                                        @endforeach
                                        <td>{{ number_format($employee['total_amount'], 2) }} Tk</td>
                                        <td>-</td>
                                    </tr>
                                @endforeach

                                {{-- Grand Total Row --}}
                                <tr style="font-weight: bold; background-color: #f2f2f2;">
                                    <td colspan="{{ count($dates) + 4 }}" class="text-end" style="text-align: right;">GRAND
                                        TOTAL:</td>
                                    <td>৳ {{ number_format($formattedData->sum('total_amount'), 2) }}</td>
                                    <td>-</td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="{{ count($dates) + 5 }}" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="fa fa-info-circle fa-2x text-muted mb-2"></i>
                                            <div class="text-muted">No employee data found</div>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                @php
                    $totalAmount = $formattedData->sum('total_amount');
                    $whole = floor($totalAmount);
                    $decimal = round(($totalAmount - $whole) * 100);
                @endphp

                <div class="text-left mt-4"
                    style="font-size: 16px; border: 1px solid #000; padding: 10px; border-radius: 5px;">
                    <strong>Inwords</strong> : {{ numberToWords($whole) }} Taka
                    @if ($decimal > 0)
                        and {{ numberToWords($decimal) }} Paisa
                    @endif
                    Only.
                </div>

                {{-- <div class="signature-section">
                    <div class="signature-box">
                        <div class="signature-line">Prepared By</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line">AGM / DMG (Production)</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line">DGM (HRD & M)</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line">GM (IE)</div>
                    </div>
                </div>

                <div class="signature-section mt-5">
                    <div class="signature-box">
                        <div class="signature-line">Received By</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line">Authorized By</div>
                    </div>
                </div> --}}

                <div class="row mt-4 no-print">
                    <div class="col-md-12 text-center">
                        <a href="{{ route('incentive.allocations.list') }}" class="btn btn-primary btn-lg px-5 py-3">
                            <i class="fa fa-arrow-left"></i> Back to List
                        </a>
                        <button type="button" class="btn btn-success btn-lg px-5 py-3" onclick="window.print()">
                            <i class="fa fa-print"></i> Print Report
                        </button>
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
        }
    @endphp

    @push('js')
        <script>
            $(document).ready(function() {
                $('.spinner').hide();
            });
        </script>
    @endpush
@endsection
