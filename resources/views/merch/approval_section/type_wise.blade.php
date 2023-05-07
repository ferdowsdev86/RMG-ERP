@extends('merch.layout')
@section('title', 'Approval Process')
@push('css')
<style type="text/css">
     <style type="text/css">
        input[type=date]{
            position: relative;
        }
        input[type="date"]::-webkit-inner-spin-button,
        input[type="date"]::-webkit-calendar-picker-indicator {
            position: absolute;
            right:0;
            -webkit-appearance: none;
        }
        .table td {
            padding: 3px 5px;
        }
        table.table-head th{
            top: -1px;
            z-index: 10;
            vertical-align: middle !important;
        }
        .table th {
            padding: .5rem;
            vertical-align: middle !important;
        }
        .btn-primary.disabled, .btn-primary:disabled {
            color: #fff;
            background-color: #595f65;
            border-color: #53595f;
            background: #6c757d;
        }
      .iq-accordion-block{: ;
        padding: 10px 0;
      }
      .eligible-data .disburse-button{
        display: none;

      }
      .notifyjs-wrapper {
        z-index: 10000!important;
      }
    .iq-card-header, .color-bar{
        display: none !important;
    }
    .requesting-section p{
        font-size: 12px;
    }
    #html-2-pdfwrapper .table-head {
        height: 450px;
        overflow: auto;
    }
    </style>
@endpush
@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{ url('/merchandising') }}"> Merchandising </a>
                </li> 
                <li>
                    <a href="{{ url('/merch/approval-section') }}"> Approval </a>
                </li>
                <li class="active">{{ $type }}</li>
                <li class="top-nav-btn">
                    <div id="unit-summery" class="inline"></div>
                    <button type="button" class="btn btn-sm btn-primary hidden-print print-hidden eligible-print" onclick="printDiv('print-section')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="display:none"><i class="las la-print"></i> </button>
                    
                </li>
            </ul><!-- /.breadcrumb --> 
        </div>
        
        <div class="row">
            <div class="col">
              <div class="iq-card">
                    <div class="iq-card-body">
                        <div class="approval-result" id="result-data">
                            <form id="process-action" action='{{url("merch/approval-section/process/$type")}}' method="get"> 
                                @csrf
                                <div id="print-section">
                                    <div id="print-section">
                                        <table id="increment-table" class="table table-head table-hover" style="width:100%;border:1px solid #ccc;font-size:9px;position: relative;" cellpadding="2" cellspacing="0" border="1" align="center">
                                            <thead>
                                                <tr>
                                                    <th>SL</th>
                                                    @if($type == 'block_pi')
                                                    <th>PI No</th>
                                                    <th>Buyer</th>
                                                    <th>Supplier</th>
                                                    <th>PI Qty</th>
                                                    <th>PI Value</th>
                                                    <th>Created By</th>
                                                    @endif
                                                    <th>&nbsp;</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $i = 0; $checkerConut = 0; @endphp
                                                @foreach($getData as $value)
                                                <tr id="row-{{ $value->id }}">
                                                    <td>{{ ++$i }}</td>
                                                    @if($type == 'block_pi')
                                                    @php 
                                                        $id = $value->subject->id;
                                                        $name = $value->subject->pi_no;
                                                        $info = "Are you sure you want to reject this PI - $name";
                                                    @endphp
                                                    <td><a target="_blank" href='{{ url("merch/proforma_invoice/pi_report/$id") }}' class="select-group process-action">{{ $value->subject->pi_no }}</a> </td>
                                                    
                                                    <td> {{ $getBuyer[$value->subject->mr_buyer_b_id]->b_name }} </td>
                                                    <td> {{ $getSupplier[$value->subject->mr_supplier_sup_id]->sup_name }} </td>
                                                    <td>{{ $value->subject->total_pi_qty }}</td>
                                                    <td>{{ $value->subject->total_pi_value }}</td>
                                                    <td>{{ $users[$value->subject->created_by]??'' }}</td>
                                                    @endif
                                                    <td>
                                                        <div class="action-section" style="position: relative">
                                                            <button type="button" class="btn btn-primary btn-sm audit-pass" data-status="1" data-id="{{ $value->id}}" data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-check"></i></button>
                                                            &nbsp; &nbsp; 
                                                            <button type="button" class="btn btn-danger btn-sm audit-fail" data-status="1" data-id="{{ $value->id}}" data-type="reject" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-times"></i></button>
                                                        </div> 
                                                    </td>
                                                </tr>
                                                @endforeach
                                                @if($i == 0)
                                                <tr><td colspan="8" class="text-center">No Data found!</td></tr>
                                                @endif
                                            </tbody>
                                        </table>
                                    </div> 
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>
@push('js')
<script type="text/javascript"> 
    $(document).on('click','.audit-pass, .audit-fail', function(e) {
        e.preventDefault();
        var type = $(this).data('type');
        var flag = 0;
        if(type == 'reject'){
            var isOk = confirm("Are you sure you want to reject this data?");
            if (!isOk) {
                flag = 1;
            }
        }
        if(flag == 0){
            $('.app-loader').show();
            var id = $(this).data('id');
            var url = $("#process-action").attr("action");
            $.ajax({
                type: "POST",
                url: url,
                data : {
                    id: id,
                    type: type,
                    comment: ''
                },
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
                success: function(res)
                {
                    $.notify(res.message,res.type);
                    if(res.type === 'success'){
                        window.location.reload();
                    }
                    $('.app-loader').hide();
                    
                },
                error: function (reject) {
                    console.log(reject)
                }
            });
        }


    });
</script>
@endpush

@endsection
