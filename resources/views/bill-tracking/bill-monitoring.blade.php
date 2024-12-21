@extends('bill-tracking.layout')
@section('title', 'Bill Recieve')
@push('css')
<style type="text/css">
    .form-card-details {
            max-height: calc(100vh - 30px); overflow-y: auto;
        }
</style>
<link href="{{ asset('css/vuetify.min.css') }}" rel="stylesheet">
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Bill Booking</a>
                </li>
                <li>
                    <a href="#">Bill Monitoring</a>
                </li>
            </ul>
        </div>
        <div class="card card-info">
            <div class="card-header">
                <h3 class="card-title mb-0">Bill Monitoring</h3>
            </div>
            <div class="card-body">
                <form method="get">
                    <div class="row">
                        <div class="col-lg-2">
                            <label class="font-weight-bold">Unit</label><br>
                            <select class="form-control" name="unit">
                                <option value="">Select</option>
                                @foreach($units as $unit)
                                <option value="{{ $unit->hr_unit_id }}" @if(request()->has('unit') && request()->unit == $unit->hr_unit_id) selected @endif>{{ $unit->hr_unit_short_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-2">
                            <label class="font-weight-bold">Bill Type</label><br>
                            <select class="form-control" name="bill_type">
                                <option value="">Select</option>
                                @foreach($billType as $bill_type)
                                <option value="{{ $bill_type->id }}" @if(request()->has('bill_type') && request()->bill_type == $bill_type->id) selected @endif>{{ $bill_type->bill_type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-1">
                            <label class="font-weight-bold">Invoice No</label><br>
                            <input type="text" class="form-control" name="invoice" value="{{ request()->has('invoice') ? request()->invoice : '' }}">
                        </div>
                        <div class="col-lg-1">
                            <label class="font-weight-bold">Bill Date From</label><br>
                            <input type="date" class="form-control" name="bill_date_from" value="{{ request()->has('bill_date_from') ? request()->bill_date_from : '' }}">
                        </div>
                        <div class="col-lg-1">
                            <label class="font-weight-bold">Bill Date To</label><br>
                            <input type="date" class="form-control" name="bill_date_to" value="{{ request()->has('bill_date_to') ? request()->bill_date_to : '' }}">
                        </div>
                        <div class="col-lg-1">
                            <label class="font-weight-bold">Bill EntryDate From</label><br>
                            <input type="date" class="form-control" name="bill_entry_from" value="{{ request()->has('bill_entry_from') ? request()->bill_entry_from : '' }}">
                        </div>
                        <div class="col-lg-1">
                            <label class="font-weight-bold">Bill EntryDate To</label><br>
                            <input type="date" class="form-control" name="bill_entry_to" value="{{ request()->has('bill_entry_to') ? request()->bill_entry_to : '' }}">
                        </div>
                        <div class="col-lg-1">
                            <label class="font-weight-bold">Status</label><br>
                            <select class="form-control" name="status">
                                <option value="">Select</option>
                                <option value="9" @if(request()->has('status') && request()->status == 9) selected @endif>Payable</option>
                                <option value="16" @if(request()->has('status') && request()->status == 16) selected @endif>Paid</option>
                            </select>
                        </div>
                        <div class="col-lg-2"><br>
                            <button class="btn btn-sm btn-primary">Search</button>
                            <a href="{{ url('accounting/bill-monitoring') }}" class="btn btn-danger btn-sm">Reset</a>
                        </div>
                    </div>
                </form>
                

                <div class="row">
                    <div class="col-lg-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Unit</th>
                                    <th>Bill Type</th>
                                    <th>Invoice</th>
                                    <th>Reference</th>
                                    <th>Bill Date</th>
                                    <th>Entry Date</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Supplier</th>
                                    <th>Actual A/C Head</th>
                                    <th>Payable Journal</th>
                                    <th>Payment Journal</th>
                                </tr>
                            </thead>
                            <tbody>
                            @php $sl = 1; @endphp
                            @foreach($qry as $ftc)
                                <tr>
                                    <td>{{ $sl++ }}</td>
                                    <td>{{ $ftc->unit->hr_unit_short_name }}</td>
                                    <td>{{ $ftc->bill->bill_type }} {{ $ftc->bill->tr_bill_type ? $ftc->bill->tr_bill_type : '' }} </td>
                                    <td>{{ $ftc->invoice_no }}</td>
                                    <td>{{ $ftc->code }}</td>
                                    <td>{{ $ftc->bill_of_date }}</td>
                                    <td>{{ $ftc->created_at }}</td>
                                    <td class="text-right">{{ $ftc->amount }}</td>
                                    <td>
                                    @if($ftc->status == 9)
                                        <label class="badge badge-warning">Payable</label>     
                                    @elseif($ftc->status == 16)
                                        <label class="badge badge-success">Paid</label>    
                                    @endif
                                    </td>
                                    <td>
                                    @if($ftc->supplier)
                                        {{ @$ftc->supplier->vehicle_no }}
                                        {{ @$ftc->supplier->ship_company_name }}
                                        {{ @$ftc->supplier->sup_name }}
                                        {{ @$ftc->supplier->name }}
                                        @if(@$ftc->supplier->payable_account_id == 181) <br>
                                            [3020103] Trade payables- Local
                                        @endif
                                    @endif
                                    </td>
                                    <td>[{{ $ftc->bill->acc_head->code }}] {{ $ftc->bill->acc_head->name }}</td>
                                    <td>
                                    @if(count($ftc->entries) > 0)
                                        @foreach($ftc->entries as $entry)
                                            @if($entry->subject_type == 'Bill Payable')
                                                {{ $entry->code }}<br>
                                                @if(count($entry->items) > 0)
                                                    @foreach($entry->items as $item)
                                                        @if($item->debit_credit == 'D')
                                                            @if($ftc->bill->acc_head->code != $item->chartOfAccount->code)
                                                                <label class="text-danger">
                                                                    [DR] [{{ $item->chartOfAccount->code}}] {{ $item->chartOfAccount->name}}
                                                                </label>
                                                            @else
                                                                <label class="text-success">
                                                                    [DR] [{{ $item->chartOfAccount->code}}] {{ $item->chartOfAccount->name}}
                                                                </label>
                                                            @endif
                                                        @elseif($item->debit_credit == 'C') <br>
                                                            @if($ftc->supplier && @$ftc->supplier->payable_account_id == $item->chartOfAccount->id)
                                                                <label class="text-success">
                                                                    [CR] [{{ $item->chartOfAccount->code}}] {{ $item->chartOfAccount->name}}
                                                                </label>
                                                            @else
                                                                <label class="text-danger">
                                                                    [CR] [{{ $item->chartOfAccount->code}}] {{ $item->chartOfAccount->name}}
                                                                </label>
                                                            @endif
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @endif
                                        @endforeach
                                    @endif
                                    </td>
                                    <td>
                                    @if(count($ftc->entries) > 0)
                                        @foreach($ftc->entries as $entry2)
                                            @if($entry2->subject_type == 'Bill Settlement')
                                                {{ $entry2->code }}<br>
                                                @if(count($entry2->items) > 0)
                                                    @foreach($entry2->items as $item2)
                                                        @if($item2->debit_credit == 'D')
                                                            [DR] [{{ $item2->chartOfAccount->code}}] {{ $item2->chartOfAccount->name}}
                                                        @elseif($item2->debit_credit == 'C') <br>
                                                            [CR] [{{ $item2->chartOfAccount->code}}] {{ $item2->chartOfAccount->name}}
                                                        @endif
                                                    @endforeach
                                                @endif
                                            @endif
                                        @endforeach
                                    @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                        {{ $qry->links() }}
                    </div>
                </div>
            </div>
        </div>
        <!-- <bill-monitoring  :attributes="{{ json_encode($qry) }}"> -->
        
    </div>
</div>
@endsection

@push('js')
<script type="text/javascript">
    $(document).ready(function(){
        $('body').addClass('sidebar-main');
    });
</script>
@endpush