@extends('accounting.backend.layouts.master-layout')
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li>
                    <a href="#">PMS</a>
                </li>
                <li class="active">GRN Expense</li>
                <li class="top-nav-btn">
                    
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="page-content">
            <div class="card mb-3">
                <div class="card-header py-2">
                    <h3 class="card-title mb-0 font-weight-bold">GRN Expense Processed List</h3>
                </div>
                <!-- JNL-241019-0158 -->
                <div class="card-body">                    
                    <form method="get" action="{{ url('accounting/check-grn-expense-process') }}">
                        <div class="form-group row">
                            <div class="col-lg-2">
                                <label>GRN Number</label>
                                <input type="text" class="form-control" name="grn" value="{{ request()->has('grn') ? request()->grn : '' }}">
                            </div>
                            <div class="col-lg-2">
                                <label>PO Number</label>
                                <input type="text" class="form-control" name="po" value="{{ request()->has('po') ? request()->po : '' }}">
                            </div>
                            <div class="col-lg-2">
                                <label>Grn Date</label>
                                <input type="date" class="form-control" name="grn_date" value="{{ request()->has('grn_date') ? request()->grn_date : '' }}">
                            </div>
                            <div class="col-lg-1">
                                <label>.</label>
                                <button class="btn btn-primary btn-sm">Search</button>
                            </div>
                        </div>
                    </form>
                            
                    <!-- "jcode": "JNL-241116-0195",
                    "created_at": "2024-11-28 13:15:20",
                    "date": "2024-11-16",
                    "time": "17:57:44",
                    "amount": "4500",
                    "debit_credit": "D",
                    "group_code": "5010103",
                    "group": "Factory overhead",
                    "code": "501010362",
                    "name": "Machine Maintenance" -->
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Sl</th>
                                <th>Journal</th>
                                <th>Input Date</th>
                                <th>GRN/Journal Date</th>
                                <th>Product</th>
                                <th>Inventory ID</th>
                                <th>Expense ID</th>
                                <th>GRN Stage</th>
                                <th>Current HIT</th>
                                <th>Debit</th>
                                <th>Credit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($qry as $k => $ftc)
                            <tr>
                                <td class="text-center">{{ $k+1 }}</td>
                                <td class="text-center">
                                    <a href="javascript:" onclick="getShortDetails($(this));" data-entry-type="{{ $ftc->entry_type }}" data-code="{{ $ftc->jcode }}" data-id="{{ $ftc->entry_id }}">
                                        {{ $ftc->jcode }}
                                    </a>
                                </td>
                                <td class="text-center">{{ $ftc->created_at }}</td>
                                <td class="text-center">{{ $ftc->date.' '.$ftc->time }}</td>
                                <td>
                                    <a target="_blank" href="{{ url('pms/product-management/product/'. $ftc->product_id .'/edit') }}">{{ $ftc->product }}</a>
                                </td>
                                <td>
                                    [{{ $ftc->inv_acc_group_code }}] {{ $ftc->inv_acc_group_name }}<br>
                                    -- [{{ $ftc->p_inv_acc_code }}] {{ $ftc->p_inv_acc }}
                                </td>
                                <td>
                                    [{{ $ftc->exp_acc_group_code }}] {{ $ftc->exp_acc_group_name }}<br>
                                    -- [{{ $ftc->p_exp_acc_code }}] {{ $ftc->p_exp_acc }}
                                </td>
                                <td>
                                    <a href="javascript:" onclick="getGrnStage('{{ $ftc->stock_in_id }}', '{{ $ftc->product }}', '[{{ $ftc->inv_acc_group_code }}] {{ $ftc->inv_acc_group_name }}<br>-- [{{ $ftc->p_inv_acc_code }}] {{ $ftc->p_inv_acc }}')">View</a>
                                </td>
                                <td>
                                    @if($ftc->debit_credit == "C")
                                        @if($ftc->p_inv_acc_code != $ftc->code)
                                            <label class="text-danger">
                                                [{{ $ftc->group_code }}] {{ $ftc->group }}<br>
                                                -- [{{ $ftc->code }}] {{ $ftc->name }}
                                            </label>
                                        @else
                                            <label class="text-success">
                                                [{{ $ftc->group_code }}] {{ $ftc->group }}<br>
                                                -- [{{ $ftc->code }}] {{ $ftc->name }}
                                            </label>
                                        @endif
                                    @endif

                                    @if($ftc->debit_credit == "D")
                                        @if($ftc->p_exp_acc_code != $ftc->code)
                                            <label class="text-danger">
                                                [{{ $ftc->group_code }}] {{ $ftc->group }}<br>
                                                -- [{{ $ftc->code }}] {{ $ftc->name }}
                                            </label>
                                        @else
                                            <label class="text-success">
                                                [{{ $ftc->group_code }}] {{ $ftc->group }}<br>
                                                -- [{{ $ftc->code }}] {{ $ftc->name }}
                                            </label>
                                        @endif
                                    @endif
                                    <br>
                                    <small>GRN: {{ $ftc->grn_no }}<br>PO: {{ $ftc->po_no }} [{{ $ftc->po_id }}]</small>
                                </td>
                                <td class="text-right">{{ $ftc->debit_credit == "D" ? $ftc->amount : '' }}</td>
                                <td class="text-right">{{ $ftc->debit_credit == "C" ? $ftc->amount : '' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{ $qry->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
@include('yajra.js')
<script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
<script type="text/javascript">
    function getShortDetails(element) {
        $.dialog({
            title: (element.attr('data-entry-type'))+" Voucher #"+(element.attr('data-code')),
            content: "url:{{ url('accounting/entries') }}/"+(element.attr('data-id'))+"?short-details",
            animation: 'scale',
            columnClass: 'col-md-12',
            closeAnimation: 'scale',
            backgroundDismiss: true
        });
    }

    function getGrnStage(val, item, inv_head){
        console.log(item);
        $.dialog({
            title: item+'<br><br>Curent Inventory Head::<br><small style="font-size: 15px;">'+inv_head+'</small>',
            content: "url:{{ url('accounting/check-grn-expense-process') }}?sd="+val,
            animation: 'scale',
            columnClass: 'col-md-12',
            closeAnimation: 'scale',
            backgroundDismiss: true
        });
    }

    $(document).on('click','#printBtn',function()
    {
        var base_url = window.location.origin;
        var print = new SimplePrint({
            styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/finance/journal.css"],
        });

        print.render(document.getElementById("printArea"));
    });
</script>
@include('accounting.backend.pages.approval-scripts')
@endsection