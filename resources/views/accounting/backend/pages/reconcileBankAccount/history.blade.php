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
                <li class="active">{{__($title)}} </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-2 p-3" style="padding-bottom: 0 !important;">
                <form action="{{ url('accounting/bank-reconciliation-history') }}" method="get" accept-charset="utf-8">
                    <div class="row mb-3">
                        <div class="col-md-5">
                            <label for="bank_account_id"><strong>Bank Account</strong></label>
                            <select name="bank_account_id" id="bank_account_id" class="form-control rounded">
                                <option value="0">Choose Bank Account</option>
                                @foreach($bankAccounts as $key => $bankAccount)
                                <option value="{{ $bankAccount->id }}" {{ request()->get('bank_account_id') == $bankAccount->id ? 'selected' : '' }}>{{ $bankAccount->name }} ({{$bankAccount->number}})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="from"><strong>Reconcile Date From</strong></label>
                            <input type="date" name="from" id="from" value="{{ request()->get('from') }}" class="form-control">
                        </div>
                        <div class="col-md-2">
                            <label for="to"><strong>Reconcile Date To</strong></label>
                            <input type="date" name="to" id="to" value="{{ request()->get('to') }}" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <div class="row">
                                <div class="col-md-6 pt-1">
                                    <button type="submit" class="mt-4 btn btn-block btn-success"><i class="la la-search"></i>&nbsp;Search</button>
                                </div>
                                <div class="col-md-6 pt-1">
                                    <button type="submit" class="mt-4 btn btn-block btn-danger"><i class="la la-times"></i>&nbsp;Reset</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="row">
                    <div class="col-md-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                   <th colspan="5" class="text-center">Transaction Information</th>
                                   <th colspan="3" class="text-center">Transaction Amount</th>
                                   <th colspan="3" class="text-center">Reconciliation</th>
                               </tr>
                                <tr>
                                   <th style="width: 7.5%">{{__('Date')}}</th>
                                   <th style="width: 10%">{{__('Receipt Number')}}</th>
                                   <th style="width: 5%">{{__('Type')}}</th>
                                   <th style="width: 10%">{{__('Source')}}</th>
                                   <th style="width: 15%">{{__('Narration')}}</th>
                                   <th style="width: 5%">{{__('Currency')}}</th>
                                   <th style="width: 7.5%">{{__('Debit')}}</th>
                                   <th style="width: 7.5%">{{__('Credit')}}</th>
                                   <th style="width: 7.5%">{{__('Date')}}</th>
                                   <th style="width: 15%">{{__('By')}}</th>
                                   <th style="width: 10%">{{__('At')}}</th>
                               </tr>
                           </thead>
                           <tbody>
                            @if(isset($entryItems[0]))
                            @foreach($entryItems as $key => $item)
                            <tr>
                                <td>{{ $item->entry->date }}</td>
                                <td>{{ $item->entry->number }}</td>
                                <td class="text-center">
                                    {{ $item->entry->entryType ? $item->entry->entryType->name : '' }}
                                </td>
                                <td class="text-center">
                                    {{ $item->entry->purchaseOrder ? ucwords(str_replace('-', ' ', $item->entry->purchaseOrder->type)) : '' }}
                                </td>
                                <td>{{ $item->narration }}</td>
                                <td class="text-center">{{ $item->entry->exchangeRate->currency->code }}</td>
                                <td class="text-right debit">
                                    {{ $item->debit_credit == 'D' ? $item->amount : '' }}
                                </td>
                                <td class="text-right credit">
                                    {{ $item->debit_credit == 'C' ? $item->amount : '' }}
                                </td>
                                <td class="text-center">
                                    {{ $item->reconciliation_date }}
                                </td>
                                <td class="text-center">
                                    {{ isset(\App\User::find($item->updated_by)->name) ? \App\User::find($item->updated_by)->name.' ('.\App\User::find($item->updated_by)->phone.')' : '' }}
                                </td>
                                <td>{{ date('Y-m-d g:i a', strtotime($item->updated_at)) }}</td>
                            </tr>
                            @endforeach
                            @endif
                            <tr>
                                <td colspan="6" class="text-right"><strong>Total:</strong></td>
                                <td class="text-right"><strong id="total-debit">{{ $entryItems->where('debit_credit', 'D')->sum('amount') }}</strong></td>
                                <td class="text-right"><strong id="total-credit">{{ $entryItems->where('debit_credit', 'C')->sum('amount') }}</strong></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                           </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script type="text/javascript">
    
</script>
@endsection