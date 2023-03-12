@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
</style>
@endsection
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li><a href="#">PMS</a></li>
                <li class="active">Accounts</li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    <a href="javascript:history.back()" class="btn btn-danger btn-sm"><i class="las la-arrow-left"></i> Back</a>
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-3">
                <div class="panel-boby p-3">
                    <div class="row export-table">
                        <div class="col-md-12">
                            <div class="row pr-3 pl-2">
                                
                                <table class="table">
                                    <tbody>
                                        <tr>
                                            @if(isset($entry->purchaseOrder->id))
                                            <td style="width:  20%;border-top: none !important">Supplier:</td>
                                            <td style="width:  30%;border-top: none !important" colspan="2">Purchase Order:</td>
                                            @endif
                                            <td style="width:  30%;border-top: none !important">Type:</td>
                                            <td style="width:  20%;border-top: none !important">
                                                @if($entry->is_advance == 1)
                                                    Advance Category:
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            @if(isset($entry->purchaseOrder->id))
                                            <td style="width:  20%;border-top: none !important">
                                                <strong>{{ $entry->purchaseOrder->purchaseOrder->relQuotation->relSuppliers->name.' ('.$entry->purchaseOrder->purchaseOrder->relQuotation->relSuppliers->phone.')' }}</strong>
                                            </td>
                                            <td style="width:  30%;border-top: none !important" colspan="2">
                                                <strong>{{ $entry->purchaseOrder->purchaseOrder->reference_no.' ('.date('Y-m-d', strtotime($entry->purchaseOrder->purchaseOrder->po_date)).')' }}</strong>
                                            </td>
                                            @endif
                                            <td style="width:  30%;border-top: none !important">
                                                <strong>{{ $entry->entryType ? $entry->entryType->name : '' }} @if(isset($entry->purchaseOrder->type)) ({{ ucwords(str_replace('-', ' ', $entry->purchaseOrder->type)) }}) @endif</strong>
                                            </td>
                                            <td style="width:  20%;border-top: none !important">
                                                @if($entry->is_advance == 1)
                                                <strong>{{ $entry->advanceCategory ? '['.$entry->advanceCategory->code.'] '.$entry->advanceCategory->name : '' }}</strong>
                                                @endif
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                                <table class="table">
                                    <tbody>
                                        <tr>
                                            <td style="width: 20%;border-top: none !important">Code:</td>
                                            <td style="width: 15%;border-top: none !important">Receipt Number:</td>
                                            <td style="width: 15%;border-top: none !important">Date:</td>
                                            {{-- <td style="width: 5%;border-top: none !important">Tag:</td> --}}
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
                                            {{-- <td style="width: 5%;border-top: none !important">
                                                <strong>{{ $entry->tag ? $entry->tag->title : '' }}</strong>
                                            </td> --}}
                                            <td style="width: 30%;border-top: none !important">
                                                <strong>{{ isset($entry->fiscalYear->title)?$entry->fiscalYear->title:'' }}&nbsp;|&nbsp;{{ date('d-M-y', strtotime($entry->fiscalYear->start)).' to '.date('d-M-y', strtotime($entry->fiscalYear->end)) }})</strong>
                                            </td>
                                            <td style="width: 20%;border-top: none !important">
                                                @include('accounting.backend.pages.approval-stage',[
                                                    'object' => $entry
                                                ])
                                            </td>   
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <table class="table table-hover table-bordered">
                                        <thead>
                                            <tr>
                                                <th style="width: 10%">Company</th>
                                                <th style="width: 15%">Cost Centre</th>
                                                <th style="width: 17.5%">Group</th>
                                                <th style="width: 25%">Ledger</th>
                                                <th style="width: 7.5%">Currency</th>
                                                <th style="width: 12.5%">Debit</th>
                                                <th style="width: 12.5%">Credit</th>
                                                {{-- <th style="width: 20%">Narration</th> --}}
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if($entry->items->count() > 0)
                                            @foreach($entry->items as $key => $item)
                                            <tr>
                                                <td>{{ isset($item->costCentre) ? '['.$item->costCentre->company->code.'] '.$item->costCentre->company->name : '' }}</td>
                                                <td>{{ isset($item->costCentre) ? '['.$item->costCentre->code.'] '.$item->costCentre->name : '' }}</td>
                                                <td>{{ isset($item->chartOfAccount) ? '['.$item->chartOfAccount->accountGroup->code.'] '.$item->chartOfAccount->accountGroup->name : '' }}</td>
                                                <td>{{ isset($item->chartOfAccount) ? '['.$item->chartOfAccount->code.'] '.$item->chartOfAccount->name : '' }}</td>
                                                <td class="text-center">{{ $currency }}</td>
                                                <td class="text-right">{{ $item->debit_credit == "D" ? systemMoneyFormat($item->amount) : '' }}</td>
                                                <td class="text-right">{{ $item->debit_credit == "C" ? systemMoneyFormat($item->amount) : '' }}</td>
                                                {{-- <td>{{ $item->narration }}</td> --}}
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
                                                    <h5><strong>Total ({{ $entry->exchangeRate->currency->code }})</strong></h5>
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
                                                <td colspan="5">
                                                    <h5><strong>Difference ({{ $entry->exchangeRate->currency->code }})</strong></h5>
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
                                                <td colspan="5">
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
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-md-12">
                                    <table>
                                        <tbody>
                                            <tr>
                                                <td><strong>Narration:</strong></td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <p>{{ $entry->notes }}</p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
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
                        {{-- <div class="col-md-4 pt-2 text-right">
                         @can('entry-edit')
                         <a class="btn btn-success btn-sm btn-submit" href="{{ url('accounting/entries/'.$entry->id.'/edit') }}"><i class="la la-edit"></i>&nbsp;Edit Entry</a>
                         @endcan
                        </div> --}}
                 </div>
             </div>
         </div>
     </div>
 </div>
</div>
@endsection
