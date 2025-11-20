@extends('pms.backend.layouts.master-layout')
@php
    $linfo = $date1 = $date2 = '';
    if (isset($selected_supplier)) {
        $date1 = date('d-m-Y', strtotime($from_date));
        $date2 = date('d-m-Y', strtotime($to_date));
        $linfo = $selected_supplier;
    }
@endphp
@section('title', 'Ledger of ' . $linfo . ' - ' . $date1 . ' to ' . $date2 . ' Units:' . $get_units)
@section('page-css')
    <style type="text/css">
        .list-unstyled .ratings {
            display: none;
        }

        .bg-aliceblue {
            background: aliceblue;
        }

        .bg-azure {
            background: azure;
        }
    </style>
    @include('yajra.css')
@endsection
@section('main-content')

    <div class="main-content">
        <div class="main-content-inner">
            <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                <ul class="breadcrumb">
                    <li>
                        <i class="ace-icon fa fa-home home-icon"></i>
                        <a href="{{ route('pms.dashboard') }}">{{ __('Home') }}</a>
                    </li>
                    <li>
                        <a href="#">PMS</a>
                    </li>
                    <li>
                        <a href="#">Accounts</a>
                    </li>
                    <li class="active">{{ __($title) }}</li>
                    <li class="top-nav-btn">
                    </li>
                </ul>
            </div>

            <div class="page-content">
                <div class="">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-md-12 mb-4">
                                    <form action="{{ url('pms/accounts/buyer-ledgers') }}" method="get"
                                        accept-charset="utf-8">
                                        <input type="hidden" id="unit_ids" name="unit_ids">
                                        <div class="row">
                                            <div class="col-md-2 col-sm-6">
                                                <p class="mb-1 font-weight-bold"><label
                                                        for="from_date">{{ __('From Date') }}:</label></p>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <input type="date" name="from_date" id="from_date"
                                                        class="form-control rounded" aria-label="Large"
                                                        aria-describedby="inputGroup-sizing-sm" required
                                                        value="{{ $from_date }}">
                                                </div>
                                            </div>
                                            <div class="col-md-2 col-sm-6">
                                                <p class="mb-1 font-weight-bold"><label
                                                        for="to_date">{{ __('To Date') }}:</label></p>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <input type="date" name="to_date" id="to_date"
                                                        class="form-control rounded" aria-label="Large"
                                                        aria-describedby="inputGroup-sizing-sm" required
                                                        value="{{ $to_date }}">
                                                </div>
                                            </div>

                                            <div class="col-md-2 col-sm-6">
                                                <p class="mb-1 font-weight-bold"><label for="to_date">Unit</label></p>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <select id="unit_id" multiple class="form-control"
                                                        onchange="getSelectedValues()">
                                                        <option value="">Select</option>
                                                        <option value="all">All</option>
                                                        @foreach ($units as $unit)
                                                            <option value="{{ $unit->hr_unit_id }}"
                                                                @if ($unit_ids && in_array($unit->hr_unit_id, $unit_ids)) selected @endif>
                                                                {{ $unit->hr_unit_short_name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-2 col-sm-6">
                                                <p class="mb-1 font-weight-bold"><label
                                                        for="supplier_id_and_type">{{ __('Buyer') }}:</label></p>
                                                <div class="input-group input-group-md mb-3 d-">
                                                    <select name="supplier_id_and_type" id="supplier_id_and_type"
                                                        class="form-control rounded">
                                                        <option value="{{ null }}">{{ __('Select One') }}
                                                        </option>
                                                        @foreach ($suppliers as $key => $supplier)
                                                            <option value="{{ $supplier['id'] }}"
                                                                {{ $suptype == $supplier['id'] ? 'selected' : '' }}>
                                                                {{ $supplier['name'] }} </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-2 col-sm-6">
                                                <label for="coa">{{ __('Ledger') }}:</label>
                                                <select name="coa" id="coa" class="form-control rounded">
                                                    <option value="{{ null }}">{{ __('Select One') }}</option>
                                                    @foreach ($ledgerHeads as $key => $ledgerHead)
                                                        <option value="{{ $ledgerHead->id }}"
                                                            @if ($coa == $ledgerHead->id) selected @endif>
                                                            [{{ $ledgerHead->code }}] {{ $ledgerHead->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="col-md-2 col-sm-6">
                                                <p class="mb-1 font-weight-bold"><label for="searchRequisitonBtn"></label>
                                                </p>
                                                <div class="input-group input-group-md">
                                                    <button class="btn btn-success rounded mt-8">
                                                        <i class="las la-search"></i>
                                                    </button>

                                                    <a href="javascript:" class="btn btn-primary ml-2"
                                                        id="excel_export">Excel</a>
                                                    <a href="javascript:" class="btn btn-danger ml-2"
                                                        id="pdf_export">PDF</a>

                                                    {{-- @if (count($ledgers) > 0)
													<a href="javascript:" class="btn btn-primary ml-2" id="excel_export">Excel</a>
													<a href="javascript:" class="btn btn-primary ml-2">PDF</a>
												@endif --}}
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-4">
                                    <div id="exportable_table">
                                        @if (isset($selected_supplier))
                                            <table class="w-100 mb-4 border-bottom">
                                                <tr>
                                                    <td colspan="8">
                                                        <h3 class="text-center">
                                                            Ledger of {{ $selected_supplier }} | Units:
                                                            {{ $get_units }}<br>
                                                            <small>{{ date('M d, Y', strtotime($from_date)) }} to
                                                                {{ date('M d, Y', strtotime($to_date)) }}</small><br>

                                                        </h3>
                                                    </td>
                                                </tr>
                                            </table>
                                        @endif
                                        <table class="table table-bordered w-100" id="table_data">
                                            <thead>
                                                <tr class="text-center bg-azure">
                                                    <th class="py-1">Sl</th>
                                                    <th class="py-1">Date</th>
                                                    <th class="py-1">Journal</th>
                                                    <th class="py-1">Source</th>
                                                    <th class="py-1">Note</th>
                                                    <th class="py-1">Debit</th>
                                                    <th class="py-1">Credit</th>
                                                    <th class="py-1">Balance</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-right py-1" colspan="5">Grand Opening Balance</th>
                                                    <th class="text-right py-1">{{ $supplier_ob > 0 ? $supplier_ob : 0 }}
                                                    </th>
                                                    <th class="text-right py-1">{{ $supplier_ob < 0 ? -$supplier_ob : 0 }}
                                                    </th>
                                                    <th class="text-right py-1">
                                                        {{ $supplier_ob < 0 ? -$supplier_ob : $supplier_ob }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $grand_debit_total = $supplier_ob > 0 ? $supplier_ob : 0;
                                                    $grand_credit_total = $supplier_ob < 0 ? -$supplier_ob : 0;
                                                @endphp
                                                @foreach ($unit_wise_qry as $keys => $uwq)
                                                    <tr class="bg-aliceblue">
                                                        <th colspan="9" class="py-1">{{ $uwq->unit }}</th>
                                                    </tr>
                                                    @php
                                                        $sl = 1;
                                                        $cb = 0;
                                                    @endphp
                                                    @foreach ($uwq->items as $k => $ledger)
                                                        @if ($ledger->debit > 0 || $ledger->credit > 0)
                                                            @php

                                                                if ($k == 0) {
                                                                    $cb = $ledger->debit - $ledger->credit;
                                                                } else {
                                                                    $cb += $ledger->debit - $ledger->credit;
                                                                }

                                                            @endphp
                                                            <tr>
                                                                <td>{{ $sl++ }}</td>
                                                                <td>{{ $ledger->date }}</td>
                                                                <td>
                                                                    @if ($ledger->entry_id)
                                                                        <a class="text-primary"
                                                                            onclick="getShortDetails($(this))"
                                                                            data-id="{{ $ledger->entry_id }}"
                                                                            data-entry-type="{{ $ledger->entry_type }}"
                                                                            data-code="{{ $ledger->code }}">
                                                                            {{ $ledger->code }}
                                                                        </a>
                                                                    @endif
                                                                </td>
                                                                <td>
                                                                    {{ $ledger->entry_id ? JOURNAL_SOURCE[$ledger->subject_type] ?? null : $ledger->entry_id }}
                                                                </td>
                                                                <td
                                                                    style="text-align: left; overflow-wrap: break-word; word-break: break-word; vertical-align: top !important;">
                                                                    {{ $ledger->notes }}</td>
                                                                <td class="text-right">
                                                                    {{ number_format($ledger->debit, 0) }}</td>
                                                                <td class="text-right">
                                                                    {{ number_format($ledger->credit, 0) }}</td>
                                                                <td class="text-right">
                                                                    {{ $cb > 0 ? $cb : '(' . -$cb . ')' }}</td>
                                                            </tr>
                                                        @endif
                                                    @endforeach

                                                    @php
                                                        $grand_debit_total += $uwq->debit;
                                                        $grand_credit_total += $uwq->credit;
                                                        $ucb = $uwq->debit - $uwq->credit;
                                                        $ucb_cls = 'bg-danger';
                                                        if ($ucb < 0) {
                                                            $ucb = '(' . number_format(-$ucb, 0) . ')';
                                                            $ucb_cls = 'bg-success';
                                                        } else {
                                                            $ucb = number_format($ucb, 0);
                                                        }

                                                        if ($ucb == 0) {
                                                            $ucb_cls = 'bg-transparent';
                                                        }
                                                    @endphp
                                                    <tr>
                                                        <th colspan="5" class="text-right py-1">{{ $uwq->unit }} -
                                                            Total</th>
                                                        <th class="text-right py-1">{{ number_format($uwq->debit, 0) }}
                                                        </th>
                                                        <th class="text-right py-1">{{ number_format($uwq->credit, 0) }}
                                                        </th>
                                                        <th class="text-right py-1 {{ $ucb_cls }}">
                                                            {{ $ucb }}</th>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            @php
                                                $gcb = $grand_debit_total - $grand_credit_total;
                                                $gcb_cls_red = 'bg-danger';
                                                $ucb_cls_green = '';
                                                if ($gcb < 0) {
                                                    $gcb_cls_red = '';
                                                    $ucb_cls_green = 'bg-success';
                                                }
                                                if ($gcb === 0) {
                                                    $gcb_cls_red = '';
                                                }
                                            @endphp
                                            <tfoot>
                                                <tr>
                                                    <th colspan="5" class="text-right py-1">Grand Total</th>
                                                    <th class="text-right py-1 bg-aliceblue">
                                                        {{ number_format($grand_debit_total, 0) }}</th>
                                                    <th class="text-right py-1 bg-aliceblue">
                                                        {{ number_format($grand_credit_total, 0) }}</th>
                                                    <th class="text-right py-1"></th>
                                                </tr>
                                                <tr>
                                                    <th colspan="5" class="text-right py-1">Grand Closing Balance</th>
                                                    <th class="text-right py-1 {{ $gcb_cls_red }}">
                                                        {{ $gcb > 0 ? number_format($gcb, 0) : '' }}</th>
                                                    <th class="text-right py-1 {{ $ucb_cls_green }}">
                                                        {{ $gcb < 0 ? number_format(-$gcb, 0) : '' }}</th>
                                                    <th class="text-right py-1"></th>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection

    @section('page-script')
        <script src="https://unpkg.com/xlsx/dist/xlsx.full.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.0/jspdf.plugin.autotable.min.js"></script>

        <script type="text/javascript">
            $(document).ready(function() {
                $('body').addClass('sidebar-main');
                $('#table_data').DataTable({
                    dom: 'Bfrtip',
                    buttons: [
                        'copyHtml5',
                        'excelHtml5',
                        'csvHtml5',
                        'pdfHtml5'
                    ],
                    searching: false,
                    paging: false,
                    info: false
                });
            });

            $("#excel_export").click(function(e) {
                var fileName = "Buyer Ledger";
                var fileType = "xlsx";
                var table_obj = document.getElementById("exportable_table");
                var wb = XLSX.utils.table_to_book(table_obj, {
                    sheet: "Sheet JS"
                });
                return XLSX.writeFile(wb, null || fileName + "." + (fileType || "xlsx"));
            });

            $("#pdf_export").click(function(e) {
                e.preventDefault();

                // Blade variables
                var supplier = @json($selected_supplier ?? '');
                var units = @json($get_units ?? '');
                var fromDate = @json(date('M d, Y', strtotime($from_date ?? now())));
                var toDate = @json(date('M d, Y', strtotime($to_date ?? now())));

                // Initialize jsPDF
                const {
                    jsPDF
                } = window.jspdf;
                const doc = new jsPDF('p', 'pt', 'a4'); // landscape, points, A4

                // === Custom Header ===
                doc.setFontSize(14);
                doc.text(`Ledger of ${supplier} | Units: ${units}`, doc.internal.pageSize.getWidth() / 2, 30, {
                    align: "center"
                });

                doc.setFontSize(11);
                doc.text(`${fromDate} to ${toDate}`, doc.internal.pageSize.getWidth() / 2, 50, {
                    align: "center"
                });

                // Add spacing before table
                let startY = 70;

                // === Export Table ===
                doc.autoTable({
                    html: '#table_data', // your table
                    startY: startY,
                    theme: 'grid',
                    styles: {
                        fontSize: 8
                    },
                    headStyles: {
                        fillColor: [41, 128, 185]
                    }, // blue header
                });

                // Save PDF
                doc.save(`Ledger_of_${supplier}.pdf`);
            });


            $(document).on('click', '#printBtn', function() {
                var base_url = window.location.origin;
                var print = new SimplePrint({
                    styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url +
                        "/assets/css/print/finance/journal.css"
                    ],
                });

                print.render(document.getElementById("printArea"));
            });

            function getShortDetails(element) {
                $.dialog({
                    title: (element.attr('data-entry-type')) + " Voucher #" + (element.attr('data-code')),
                    content: "url:{{ url('accounting/entries') }}/" + (element.attr('data-id')) + "?short-details",
                    animation: 'scale',
                    columnClass: 'col-md-12',
                    closeAnimation: 'scale',
                    backgroundDismiss: true
                });
            }

            function ShowTransactionSource(id) {
                $.dialog({
                    title: 'Transaction Source',
                    content: 'url:{{ url('accounting/entries') }}/' + id + '?source',
                    animation: 'scale',
                    columnClass: 'medium',
                    closeAnimation: 'scale',
                    backgroundDismiss: true,
                });
            }

            function getSelectedValues() {
                // Get the select element
                var select = document.getElementById('unit_id');
                // Get all selected options
                var selectedOptions = Array.from(select.selectedOptions);
                // Map the selected options to an array of their values
                var selectedValues = selectedOptions.map(option => option.value);
                // Display the selected values
                $("#unit_ids").val(selectedValues.join(','));
            };
        </script>
    @endsection
