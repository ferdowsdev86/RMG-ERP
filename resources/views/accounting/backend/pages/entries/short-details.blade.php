<div style="overflow: hidden">
    <div class="row" style="overflow: hidden">
        <div class="col-md-12 p-3">
            <hr class="pt-0 mt-0">
            <table class="table">
                <tbody>
                    <tr>
                        <td style="width: 20%;border-top: none !important">Code:</td>
                        <td style="width: 15%;border-top: none !important">Receipt Number:</td>
                        <td style="width: 15%;border-top: none !important">Date:</td>
                        <td style="width: 30%;border-top: none !important">Fiscal Year:</td>
                        <td style="width: 20%;border-top: none !important">Status:</td>
                    </tr>
                    <tr>
                        <td style="width: 20%;border-top: none !important">
                            <strong>{{ $entry->code }}</strong>
                        </td>
                        <td style="width: 15%;border-top: none !important">
                            <strong>{{ $entry->number }}</strong>
                        </td>
                        <td style="width: 15%;border-top: none !important">
                            <strong>{{ $entry->date }}</strong>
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

            <br>

            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <td style="width: 15%"><strong>Company</strong></td>
                        <td style="width: 15%"><strong>Cost Centre</strong></td>
                        <td style="width: 20%"><strong>Group</strong></td>
                        <td style="width: 22.5%"><strong>Ledger</strong></td>
                        <td style="width: 7.5%"><strong>Currency</strong></td>
                        <td style="width: 10%"><strong>Debit</strong></td>
                        <td style="width: 10%"><strong>Credit</strong></td>
                    </tr>
                    @if($entry->items->count() > 0)
                    @foreach($entry->items as $key => $item)
                    <tr>
                        <td>{{ $item->costCentre ? '['.$item->costCentre->company->code.'] '.$item->costCentre->company->name : '' }}</td>
                        <td>{{ $item->costCentre ? '['.$item->costCentre->code.'] '.$item->costCentre->name : '' }}</td>
                        <td>{{ $item->chartOfAccount ? '['.$item->chartOfAccount->accountGroup->code.'] '.$item->chartOfAccount->accountGroup->name : '' }}</td>
                        <td>{{ $item->chartOfAccount ? '['.$item->chartOfAccount->code.'] '.$item->chartOfAccount->name : '' }}</td>
                        <td class="text-center">{{ $currency }}</td>
                        <td class="text-right">{{ $item->debit_credit == "D" ? systemMoneyFormat($item->amount) : '' }}</td>
                        <td class="text-right">{{ $item->debit_credit == "C" ? systemMoneyFormat($item->amount) : '' }}</td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
                @php
                $total_debit = $entry->items->where('debit_credit', 'D')->sum('amount');
                $total_credit = $entry->items->where('debit_credit', 'C')->sum('amount');
                $d_deference = $total_credit > $total_debit ? ($total_credit-$total_debit) : 0;
                $c_deference = $total_debit > $total_credit ? ($total_debit-$total_credit) : 0;
                @endphp
                <tfoot>
                    <tr>
                        <td colspan="5">
                            <h5><strong>Total ({{ $currency }})</strong></h5>
                        </td>
                        <td style="font-weight: bold;" class="text-right total-debit {{ $d_deference > 0 || $c_deference > 0 ? 'bg-danger' : 'bg-success' }}">
                            {{ systemMoneyFormat($total_debit) }}
                        </td>
                        <td style="font-weight: bold;" class="text-right total-credit {{ $d_deference > 0 || $c_deference > 0 ? 'bg-danger' : 'bg-success' }}">
                            {{ systemMoneyFormat($total_credit) }}
                        </td>
                    </tr>
                    @if($d_deference > 0 || $c_deference > 0)
                    <tr>
                        <td colspan="4">
                            <h5><strong>Difference ({{ $currency }})</strong></h5>
                        </td>
                        <td style="font-weight: bold;" class="text-right debit-difference">
                            {{ $d_deference > 0 ? systemMoneyFormat($d_deference) : '' }}
                        </td>
                        <td style="font-weight: bold;" class="text-right credit-difference">
                            {{ $c_deference > 0 ? systemMoneyFormat($c_deference) : '' }}
                        </td>
                    </tr>
                    @endif

                    @if(!$same)
                        <tr>
                            <td colspan="5">
                                <h5><strong>Total ({{ $systemCurrency->code }})</strong></h5>
                            </td>
                            <td style="font-weight: bold;" class="text-right total-debit {{ $d_deference > 0 || $c_deference > 0 ? 'bg-danger' : 'bg-success' }}">
                                {{ systemMoneyFormat($total_debit*$exchangeRate) }}
                            </td>
                            <td style="font-weight: bold;" class="text-right total-credit {{ $d_deference > 0 || $c_deference > 0 ? 'bg-danger' : 'bg-success' }}">
                                {{ systemMoneyFormat($total_credit*$exchangeRate) }}
                            </td>
                        </tr>
                        @if($d_deference > 0 || $c_deference > 0)
                        <tr>
                            <td colspan="4">
                                <h5><strong>Difference ({{ $systemCurrency->code }})</strong></h5>
                            </td>
                            <td style="font-weight: bold;" class="text-right debit-difference">
                                {{ $d_deference > 0 ? systemMoneyFormat($d_deference*$exchangeRate) : '' }}
                            </td>
                            <td style="font-weight: bold;" class="text-right credit-difference">
                                {{ $c_deference > 0 ? systemMoneyFormat($c_deference*$exchangeRate) : '' }}
                            </td>
                        </tr>
                        @endif
                    @endif
                </tfoot>
            </table>

            <h6><strong>Narration</strong></h6>
            <p>{{ $entry->notes }}</p>

            <div class="row">
                <div class="col-md-8 pl-3">
                    <div class="row">
                        <div class="col-md-3 pt-2">
                            <a class="btn btn-sm btn-block btn-success mt-1" href="{{ url('accounting/entries/'.$entry->id.'?print') }}" target="_blank"><i class="la la-print"></i>&nbsp;Print</a>
                        </div>
                        <div class="col-md-9">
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