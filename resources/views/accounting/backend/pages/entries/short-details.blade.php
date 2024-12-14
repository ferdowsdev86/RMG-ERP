<div style="overflow: hidden" id="printArea">

    <div class="row" style="overflow: hidden">
        <div class="col-md-12 p-3">
            <div class="export-table" style="padding-left: 10px;">
                <table class="table table-borderless table-sm show-print" style="width: 100%;">
                    <tbody>
                        <tr>
                            <td style="text-align: center;padding-bottom:15px;">
                                <h5 style="font-weight:bold;">{{ entryUnits($entry) }}</h5>
                                <p style="font-weight:bold;">{{isset($entry->items[0]->costCentre->unit->hr_unit_address) ? $entry->items[0]->costCentre->unit->hr_unit_address : ''}}</p>
                                <span style="border: 2px solid black;border-radius:5px;padding:5px 10px;font-weight:bold;font-size:14pt;">{{ $entry->entryType->name }} Voucher</span>

                            </td>
                        </tr>
                    </tbody>
                </table>
                <table class="table table-borderless table-sm show-print" style="width: 100%;">
                    <tbody>
                        <tr>
                            <td style="text-align: left;"><b>Code: </b>{{ $entry->code }}</td>
                            @if($entry->number != $entry->code)
                            <td style="width: 15%;border-top: none !important">Reference:
                                @if($entry->number != $entry->code)
                               {{ $entry->number }}
                               @endif
                            </td>
                            @endif
                            <td style="text-align: right;"><b>Date: </b>{{ $entry->date }}</td>
                        </tr>
                    </tbody>
                </table>
                @if(auth()->user()->can('Voucher Edit'))
                <a style="position: absolute; right: 40px;" href='{{ url("accounting/entries/$entry->id/edit?type=manual") }}' class="btn btn-sm btn-outline-primary"><i class="fa fa-edit"></i></a>
                @endif
                <table class="table mb-0 hidden-print" style="width: 100%;">
                    <tbody>
                        <tr>
                            <td style="width: 15%;border-top: none !important">Code:</td>
                            @if($entry->number != $entry->code)
                            <td style="width: 15%;border-top: none !important">Reference:</td>
                            @endif
                            <td style="width: 10%;border-top: none !important">Date:</td>
                            <td style="width: 15%;border-top: none !important">Unit:</td>
                            <td style="width: 30%;border-top: none !important">Fiscal Year:</td>
                            <td style="width: 20%;border-top: none !important">Status: 
                            </td>
                        </tr>
                        <tr>
                            <td style="width: 15%;border-top: none !important">
                                <strong>{{ $entry->code }}</strong>
                            </td>
                            @if($entry->number != $entry->code)
                            <td style="width: 15%;border-top: none !important">
                                <strong>{{ $entry->number }}</strong>
                            </td>
                            @endif
                            <td style="width: 10%;border-top: none !important">
                                <strong>{{ $entry->date }}</strong>
                            </td>
                            <td style="width: 15%;border-top: none !important">
                                <strong>{{ entryUnits($entry) }}</strong>
                            </td>
                            <td style="width: 30%;border-top: none !important">
                                <strong>{{ isset($entry->fiscalYear->title)?$entry->fiscalYear->title:'' }}&nbsp;|&nbsp;{{ date('d-M-y', strtotime($entry->fiscalYear->start)).' to '.date('d-M-y', strtotime($entry->fiscalYear->end)) }})</strong>
                            </td>
                            <td style="width: 20%;border-top: none !important">
                                <strong>
                                    @include('accounting.backend.pages.approval-stage',[
                                        'object' => $entry
                                    ])
                                </strong>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <table class="table table-bordered journal-table"  style="width: 100%;">
                    <tbody>
                        <tr>
                            <td style="width: 15%;text-align:center;"><strong>Cost Center</strong></td>
                            @if(collect($entry->items)->where('sub_cost_center_id','>',0)->count() > 0)
                            <td style="width: 15%;text-align:center;"><strong>Sub Cost Center</strong></td>
                            @endif
                            <td style="width: 15%;text-align:center;"><strong>Group</strong></td>
                            <td style="width: 20%;text-align:center;"><strong>Ledger</strong></td>
                            <td style="width: 10%;text-align:center;"><strong>Currency</strong></td>
                            @if(!$same)
                            <td style="width: 10%;text-align:center;"><strong>Debit</strong></td>
                            <td style="width: 10%;text-align:center;"><strong>Credit</strong></td>
                            @endif
                            <td style="width: 10%;text-align:center;"><strong>Debit ({{ $systemCurrency->code }})</strong></td>
                            <td style="width: 10%;text-align:center;"><strong>Credit ({{ $systemCurrency->code }})</strong></td>
                        </tr>
                        @if($entry->items->count() > 0)
                        @foreach($entry->items as $key => $item)
                        <tr>
                            <td>{{ $item->costCentre ? '['.$item->costCentre->code.'] '.$item->costCentre->name : '' }}</td>
                            @if(collect($entry->items)->where('sub_cost_center_id','>',0)->count() > 0)
                            <td>{{ $item->subCostCenter ? '['.$item->subCostCenter->code.'] '.$item->subCostCenter->name : '' }}</td>
                            @endif
                            <td>{{ $item->chartOfAccount ? '['.$item->chartOfAccount->accountGroup->code.'] '.$item->chartOfAccount->accountGroup->name : '' }}</td>
                            <td>
                                @if($entry->show_json_data == 1)
                                <a class="text-primary" style="cursor: pointer" onclick="ShowTransactionSource('{{ $item->id }}')">
                                    {{ isset($item->chartOfAccount) ? '['.$item->chartOfAccount->code.'] '.$item->chartOfAccount->name : '' }}
                                </a>
                                @elseif(transactionSource($item))
                                    <a class="text-primary" style="cursor: pointer" onclick="ShowTransactionSource('{{ $item->id }}')">
                                        {{ isset($item->chartOfAccount) ? '['.$item->chartOfAccount->code.'] '.$item->chartOfAccount->name : '' }}
                                    </a>
                                @else
                                    {{ isset($item->chartOfAccount) ? '['.$item->chartOfAccount->code.'] '.$item->chartOfAccount->name : '' }}
                                @endif
                                @if($entry->show_json_data == 1)
                                    <br>{{$item->narration}}
                                @else
                                {!! transactionVendor($item) ? transactionVendor($item) : '' !!}
                                @endif
                            </td>
                            <td class="text-center" style="text-align: center;">{{ $currency }}</td>
                            @if(!$same)
                            <td class="text-right" style="text-align: right;">{{ $item->debit_credit == "D" ? systemMoneyFormat($item->amount) : '' }}</td>
                            <td class="text-right" style="text-align: right;">{{ $item->debit_credit == "C" ? systemMoneyFormat($item->amount) : '' }}</td>
                            @endif
                            <td class="text-right" style="text-align: right;">{{ $item->debit_credit == "D" ? systemMoneyFormat($item->amount*$exchangeRate) : '' }}</td>
                            <td class="text-right" style="text-align: right;">{{ $item->debit_credit == "C" ? systemMoneyFormat($item->amount*$exchangeRate) : '' }}</td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                    @php
                        $total_debit = $entry->items->where('debit_credit', 'D')->sum('amount');
                        $total_credit = $entry->items->where('debit_credit', 'C')->sum('amount');

                        $d_deference = (float)number_format($total_credit,2,'.','') > (float)number_format($total_debit,2,'.','') ? ((float)number_format($total_credit,2,'.','')-(float)number_format($total_debit,2,'.','')) : 0;
                        $c_deference =(float)number_format($total_debit,2,'.','') > (float)number_format($total_credit,2,'.','') ? ((float)number_format($total_debit,2,'.','')-(float)number_format($total_credit,2,'.','')) : 0;
                    @endphp
                    <tfoot>
                        <tr>

                            <td colspan="{{ collect($entry->items)->where('sub_cost_center_id','>',0)->count() > 0 ? '5' : '4'}}">
                               <strong>Total</strong>
                            </td>
                            @if(!$same)
                            <td style="font-weight: bold;text-align: right;" class="text-right total-debit {{ $d_deference > 0 || $c_deference > 0 ? 'bg-danger' : 'bg-success' }}">
                                {{ systemMoneyFormat($total_debit) }}
                            </td>
                            <td style="font-weight: bold;text-align: right;" class="text-right total-credit {{ $d_deference > 0 || $c_deference > 0 ? 'bg-danger' : 'bg-success' }}">
                                {{ systemMoneyFormat($total_credit) }}
                            </td>
                            @endif
                            <td style="font-weight: bold;text-align: right;" class="text-right total-debit {{ $d_deference > 0 || $c_deference > 0 ? 'bg-danger' : 'bg-success' }}">
                                {{ systemMoneyFormat($total_debit*$exchangeRate) }}
                            </td>
                            <td style="font-weight: bold;text-align: right;" class="text-right total-credit {{ $d_deference > 0 || $c_deference > 0 ? 'bg-danger' : 'bg-success' }}">
                                {{ systemMoneyFormat($total_credit*$exchangeRate) }}
                            </td>
                        </tr>
                        @if($d_deference > 0 || $c_deference > 0)
                        <tr>
                            <td colspan="{{ collect($entry->items)->where('sub_cost_center_id','>',0)->count() > 0 ? '5' : '4'}}">
                                <h5><strong>Difference</strong></h5>
                            </td>
                            @if(!$same)
                            <td style="font-weight: bold;text-align: right;" class="text-right debit-difference">
                                {{ $d_deference > 0 ? systemMoneyFormat($d_deference) : '' }}
                            </td>
                            <td style="font-weight: bold;text-align: right;" class="text-right credit-difference">
                                {{ $c_deference > 0 ? systemMoneyFormat($c_deference) : '' }}
                            </td>
                            @endif
                            <td style="font-weight: bold;text-align: right;" class="text-right debit-difference">
                                {{ $d_deference > 0 ? systemMoneyFormat($d_deference*$exchangeRate) : '' }}
                            </td>
                            <td style="font-weight: bold;text-align: right;" class="text-right credit-difference">
                                {{ $c_deference > 0 ? systemMoneyFormat($c_deference*$exchangeRate) : '' }}
                            </td>
                        </tr>
                        @endif
                    </tfoot>
                </table>

                <p class="mb-2" style="margin-top: 0;"> <strong>In words ({{ $entry->exchangeRate->currency->code }}):</strong>{{ inWordBn($entry->debit, true, $entry->exchangeRate->currency->name, $entry->exchangeRate->currency->hundreds) }} only.</p>

                @if(!$same)
                <p class="mb-2" style="margin-top: 0;"> <strong>In words ({{ $systemCurrency->code }}): </strong>{{ inWordBn($entry->debit*$exchangeRate, true, $systemCurrency->name, $systemCurrency->hundreds) }} only.</p>
                @endif


                <p style="margin-top: 0;"><strong>Narration: </strong>{{ $entry->notes }}</p>

                <table class="table" style="margin-top: 200px;">
                    <tbody>
                        <tr>
                            <td style="width: 25%;border-top: none !important;vertical-align: bottom;" class="text-center pl-4 pr-4">
                                <p style="height: 25px;">{!! $entry->preparedBy ? $entry->preparedBy->name : '&nbsp;' !!}</p>
                                <hr class="mt-0 pt-0 mb-0 pb-0" style="border-top: 2px solid black">
                                <p><b>Prepared by</b></p>
                            </td>
                            <td style="width: 25%;border-top: none !important;vertical-align: bottom;" class="text-center pl-4 pr-4">
                                <p style="height: 25px;"></p>
                                <hr class="mt-0 pt-0 mb-0 pb-0" style="border-top: 2px solid black">
                                <p><b>Checked By</b></p>
                            </td>
                            <td style="width: 25%;border-top: none !important;vertical-align: bottom;" class="text-center pl-4 pr-4">
                                <p style="height: 25px;"></p>
                                <hr class="mt-0 pt-0 mb-0 pb-0" style="border-top: 2px solid black">
                                <p><b>Received By</b></p>
                            </td>
                            <td style="width: 25%;border-top: none !important;vertical-align: bottom;" class="text-center pl-4 pr-4">
                                <p style="height: 25px;"></p>
                                <hr class="mt-0 pt-0 mb-0 pb-0" style="border-top: 2px solid black">
                                <p><b>Approved by</b></p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="row hidden-print">
                <div class="col-md-8 pl-3">
                    <div class="row">
                        <div class="col-md-3">
                            <button type="button" class="btn btn-sm btn-block btn-success btn-block report-button py-2" id="printBtn"><i class="la la-print"></i>&nbsp;Print</button>
                            {{-- <a class="btn btn-sm btn-block btn-success btn-block report-button py-2" href="{{ url('accounting/entries/'.$entry->id.'?print') }}" target="_blank"><i class="la la-print"></i>&nbsp;Print</a> --}}
                        </div>
                        <div class="col-md-9 pl-1">
                            @can('entry-report-xls-file')
                                @include('accounting.backend.pages.reports.buttons', [
                                    'title' => $title,
                                    'url' => url('accounting/entries/'.$entry->id),
                                    'searchHide' => true,
                                    'clearHide' => true,
                                ])
                            @endcan
                        </div>
                    </div>
                </div>
             </div>
        </div>
    </div>
</div>
