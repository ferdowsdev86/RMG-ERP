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

            @media print {
                @page {
                    size: A4 portrait;
                    /* Changed to landscape for more horizontal space */
                    margin: 0.3cm;

                }

                .no-print,
                .spinner,
                .iq-footer,
                .btn {
                    display: none !important;
                }

                * {
                    background: transparent !important;
                    background-image: none !important;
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

                /* Print-specific table styles */
                .table-container {
                    overflow-x: visible;
                    border: none;
                }

                table#allocationTable,
                table#allocationTable th,
                table#allocationTable td {
                    border: 1px solid #000 !important;
                    border-color: #000 !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                    color-adjust: exact !important;
                    padding: 4px 2px !important;
                    line-height: 0.5cm;
                }

                /* Ensure header borders are also black */
                table#allocationTable thead th {
                    border: 1px solid #000 !important;
                    border-color: #000 !important;
                    background-color: #f2f2f2 !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;

                }

                /* Table row borders and page break handling */
                table#allocationTable tbody tr {
                    page-break-inside: avoid;
                    page-break-after: auto;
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
                <!-- Action Buttons -->
                <div class="row mt-4 no-print">
                    <div class="col-md-12 text-center">
                        <a href="{{ route('incentive.allocations.list') }}" class="btn btn-primary btn-lg px-5 py-3">
                            <i class="fa fa-arrow-left"></i> Back to List
                        </a>
                        <button type="button" class="tn btn-success btn-lg px-5 py-3" id="excelExportBtn">
                            <i class="fa fa-list"></i> Export to Excel
                        </button>
                        <button type="button" class="btn btn-secondary btn-lg px-5 py-3" onclick="window.print()">
                            <i class="fa fa-print"></i> Print Report
                        </button>
                        <a href="{{ route('employee.allocation.view', $incentiveData->id) }}"
                            class="btn btn-warning btn-lg px-5 py-3">
                            <i class="fa fa-file"></i> Bill View
                        </a>
                    </div>
                </div>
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
                                    <div class="mb-2">
                                        <strong>Line No: </strong> <span
                                            id="lineNo">{{ $incentiveData->hr_line_name ?? '-' }}</span>
                                    </div>
                                    <div class="mb-2">
                                        <strong> Buyer Name: </strong>
                                        <span id="buyerName">{{ $incentiveData->buyers ?? '-' }}</span>
                                    </div>
                                    <div class="mb-2">
                                        <strong>Style No:</strong>
                                        <span id="styleNo">{{ $incentiveData->style_nos ?? '-' }}</span>
                                    </div>
                                </div>

                                <!-- Right Side Column -->
                                <div class="col-md-4">
                                    <div class="info-row">
                                        <span class="info-label">Plan Average EIF%:</span>
                                        <span class="info-value" id="planAverage">65%-70%-75%</span>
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

                                    <div class="info-row">
                                        <span class="info-label">EFFICIENCY:</span>
                                        <span class="info-value" id="efficiency">
                                            {{ $minEfficiency !== null ? number_format($minEfficiency, 2) : 0 }}%
                                        </span>
                                    </div>

                                    <div class="info-row">
                                        <span class="info-label">Working Day:</span>
                                        <span class="info-value" id="workingDay">{{ count($dates) }} Days</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="pl-2 mb-4">
                    <div class="info-row">
                        <span class="info-label">Bill Period Date:</span>
                        <span class="info-value" id="billPeriod">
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
                <div class="spinner" id="spinner"><i class="fa fa-spinner fa-spin"></i> Generating Excel...</div>

                <div class="table-responsive">
                    <table id="allocationTable" class="table table-bordered">
                        <thead>
                            <tr>
                                <th>SL No</th>
                                <th>Name</th>
                                <th>Card No.</th>
                                <th>Designation</th>
                                @foreach ($dates as $date)
                                    <th>{{ \Carbon\Carbon::parse($date)->format('d-m-Y') }}</th>
                                @endforeach
                                <th>Amount</th>
                                <th>Signature</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (isset($formattedData) && count($formattedData) > 0)
                                @php
                                    $sl = 1;
                                    $totalAmount = 0;
                                @endphp
                                @foreach ($formattedData as $employee)
                                    @php $totalAmount += $employee['total_amount']; @endphp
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
                                        <td></td>
                                    </tr>
                                @endforeach

                                {{-- Grand Total Row --}}
                                <tr style="font-weight: bold; background-color: #f2f2f2;" id="grandTotalRow">
                                    <td colspan="{{ count($dates) + 4 }}" class="text-end" style="text-align: right;">GRAND
                                        TOTAL:</td>
                                    <td>{{ number_format($totalAmount, 2) }} TK</td>
                                    <td></td>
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

                <div class="text-left mt-4" id="inwords"
                    style="font-size: 16px; border: 1px solid #000; padding: 10px; border-radius: 5px;">
                    <strong>Inwords</strong> : {{ numberToWords($whole) }} Taka
                    @if ($decimal > 0)
                        and {{ numberToWords($decimal) }} Paisa
                    @endif
                    Only.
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
        <!-- Add SheetJS (XLSX) library -->
        <script src="https://cdn.sheetjs.com/xlsx-0.20.2/package/dist/xlsx.full.min.js"></script>

        <script>
            $(document).ready(function() {
                $('#spinner').hide();

                // Excel Export Function
                $('#excelExportBtn').on('click', function() {
                    // Show spinner
                    $('#spinner').show();

                    // Disable button to prevent double click
                    $(this).prop('disabled', true);

                    // Small delay to show spinner
                    setTimeout(function() {
                        generateExcel();
                    }, 100);
                });

                function generateExcel() {
                    try {
                        // Collect all data from the page
                        const companyName = $('.company-name').text().trim();
                        const incentiveTitle = $('.incentive-title').text().trim();
                        const lineNo = $('#lineNo').text().trim();
                        const buyerName = $('#buyerName').text().trim();
                        const styleNo = $('#styleNo').text().trim();
                        const planAverage = $('#planAverage').text().trim();
                        const efficiency = $('#efficiency').text().trim();
                        const workingDay = $('#workingDay').text().trim();
                        const billPeriod = $('#billPeriod').text().trim();
                        const inwords = $('#inwords').text().trim();

                        // Prepare data array for Excel
                        let excelData = [];

                        // Add header information
                        excelData.push([companyName]);
                        excelData.push([incentiveTitle]);
                        excelData.push([]);
                        excelData.push(['Line No:', lineNo]);
                        excelData.push(['Buyer Name:', buyerName]);
                        excelData.push(['Style No:', styleNo]);
                        excelData.push(['Plan Average EIF%:', planAverage]);
                        excelData.push(['EFFICIENCY (MIN):', efficiency]);
                        excelData.push(['Working Day:', workingDay]);
                        excelData.push(['Bill Period Date:', billPeriod]);
                        excelData.push([]);

                        // Get table headers
                        const headers = [];
                        $('#allocationTable thead th').each(function() {
                            headers.push($(this).text().trim());
                        });
                        excelData.push(headers);

                        // Get table body data (excluding grand total row)
                        let grandTotalRow = null;
                        $('#allocationTable tbody tr').each(function() {
                            const row = $(this);
                            const rowData = [];

                            // Check if this is grand total row
                            if (row.find('td').length > 0 && row.find('td:first').text().includes(
                                    'GRAND TOTAL')) {
                                grandTotalRow = row;
                                return true; // continue
                            }

                            row.find('td').each(function() {
                                rowData.push($(this).text().trim());
                            });

                            if (rowData.length > 0) {
                                excelData.push(rowData);
                            }
                        });

                        // Add grand total row if exists
                        if (grandTotalRow) {
                            const grandTotalData = [];
                            grandTotalRow.find('td').each(function() {
                                grandTotalData.push($(this).text().trim());
                            });
                            excelData.push(grandTotalData);
                        }

                        // Add inwords
                        excelData.push([]);
                        excelData.push([inwords]);

                        // Add signature section
                        excelData.push([]);
                        excelData.push([]);
                        excelData.push([]);
                        excelData.push([]);
                        excelData.push([]);

                        // Create workbook and worksheet
                        const wb = XLSX.utils.book_new();
                        const ws = XLSX.utils.aoa_to_sheet(excelData);

                        // Set column widths (adjust based on your data)
                        const colWidths = [{
                                wch: 10
                            }, // A: SI No
                            {
                                wch: 30
                            }, // B: Name
                            {
                                wch: 15
                            }, // C: Card No
                            {
                                wch: 25
                            }, // D: Designation
                        ];

                        // Add widths for date columns (estimate based on number of dates)
                        const dateCount = headers.length - 5; // Subtract SI, Name, Card, Designation, Amount, Remarks
                        for (let i = 0; i < dateCount; i++) {
                            colWidths.push({
                                wch: 15
                            }); // Date columns
                        }

                        // Add widths for Amount and Remarks
                        colWidths.push({
                            wch: 15
                        }); // Amount
                        colWidths.push({
                            wch: 15
                        }); // Remarks

                        ws['!cols'] = colWidths;

                        // Merge title cells
                        ws['!merges'] = [{
                                s: {
                                    r: 0,
                                    c: 0
                                },
                                e: {
                                    r: 0,
                                    c: headers.length - 1
                                }
                            }, // Company name
                            {
                                s: {
                                    r: 1,
                                    c: 0
                                },
                                e: {
                                    r: 1,
                                    c: headers.length - 1
                                }
                            } // Incentive title
                        ];

                        // Add the worksheet to workbook
                        XLSX.utils.book_append_sheet(wb, ws, 'Production Incentive');

                        // Generate filename with current date
                        const date = new Date();
                        const dateStr = date.getFullYear() + '-' +
                            String(date.getMonth() + 1).padStart(2, '0') + '-' +
                            String(date.getDate()).padStart(2, '0');
                        const filename = `production_incentive_${lineNo.replace(/\s+/g, '_')}_${dateStr}.xlsx`;

                        // Download the file
                        XLSX.writeFile(wb, filename);

                        // Hide spinner and enable button
                        $('#spinner').hide();
                        $('#excelExportBtn').prop('disabled', false);

                    } catch (error) {
                        console.error('Excel generation error:', error);
                        alert('Error generating Excel file. Please try again.');
                        $('#spinner').hide();
                        $('#excelExportBtn').prop('disabled', false);
                    }
                }
            });
        </script>
    @endpush
@endsection
