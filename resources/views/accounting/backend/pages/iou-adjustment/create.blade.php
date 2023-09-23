@extends('accounting.backend.layouts.master-layout')

@section('title', config('app.name', 'laravel'). ' | '.$title)

@section('main-content')
<!-- WRAPPER CONTENT ----------------------------------------------------------------------------->
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  url('accounting') }}">{{ __('Home') }}</a>
                </li>
                <li class="active">Accounts</li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    <a href="{{url('accounting/iou-adjustment')}}" class="btn btn-danger btn-sm"><i class="las la-arrow-left"></i> Back</a>
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-3">
                <div class="panel-boby p-3">
                    <form id="store_or_update_form">
                        <input type="hidden" value="{{$iou_data->id}}" name="update_id" id="update_id" class="form-control">
                        <input type="hidden" name="total_rcvd_amount" value="{{$iou_data->total_rcvd_amount}}">
                        <input type="hidden" name="total_aj_amount" id="total_aj_amount">
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-borderless table-sm">
                                    <tbody>
                                        <tr>
                                            <td width="10%"><b>IOU Reference</b></td>
                                            <td width="50%"><b>:</b>{{$iou_data->iou_code}}</td>
                                            <td width="30%" class="text-right"><b>IOU Date:</b></td>
                                            <td width="10%" class="text-right">{{date('d-M-Y',strtotime($iou_data->iou_date))}}</td>
                                        </tr>
                                        <tr>
                                            <td><b>Received By</b></td>
                                            <td><b>:</b>{{$iou_data->receiver->name.' ('.$iou_data->receiver->associate_id.')'}}</td>
                                            <td class="text-right"><b>Payment Type:</b></td>
                                            <td class="text-right">{{ucfirst(str_replace('-',' ',$iou_data->payment_type))}}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                {{-- <div class="form-group has-float-label has-required">
                                    <label for="iou_date">IOU Reference</label>
                                    <input type="text" value="{{$iou_data->iou_code}}" class="form-control bg-white" readonly>

                                    <input type="hidden" name="total_rcvd_amount" value="{{$iou_data->total_rcvd_amount}}">
                                </div> --}}
                            </div>


                            <div class="col-md-12">
                                <table class="table table-bordered table-sm">
                                    <thead>
                                        <th class="text-center bg-primary text-white">SL</th>
                                        <th class="text-center bg-primary text-white">IJO</th>
                                        <th class="text-center bg-primary text-white">Adjustment Amount (BDT)</th>
                                        <th class="text-center bg-primary text-white">Check</th>
                                    </thead>
                                    <tbody>
                                        @if (!$iou_data->po->isEmpty())
                                            @php
                                                $total_adjustment_amount = 0;
                                            @endphp
                                            @foreach ($iou_data->po as $key => $value)
                                                @php
                                                    $adjustment_amount = isset($po_amount[$value->id]) ? ($po_amount[$value->id] - ($value->pivot->aj_amount ?? 0)) : 0;
                                                    $total_adjustment_amount += $adjustment_amount;
                                                @endphp
                                                <tr>
                                                    <td class="text-center">{{$key+1}}</td>
                                                    <td>
                                                        <b>Reference No.:</b> {{$value->reference_no}}<br>
                                                        <b>Amount:</b> {{$value->pivot->amount}}<br>
                                                        <b>Due Amount:</b> {{($value->pivot->amount - ($value->pivot->aj_amount ?? 0))}}<br>
                                                        @if($value->pivot->aj_amount > 0) <b>Adjusted Balance:</b> {{$value->pivot->aj_amount}}@endif
                                                    </td>
                                                    <td class="text-right">
                                                        {{$adjustment_amount}}
                                                        <input type="hidden" name="iou_po[{{$key}}][id]" id="iou_po_{{$key}}_id" value="{{$value->pivot->id}}">
                                                        <input type="hidden" name="iou_po[{{$key}}][po_id]" id="iou_po_{{$key}}_po_id" value="{{$value->id}}">
                                                        <input type="hidden" name="iou_po[{{$key}}][aj_old_amount]" id="iou_po_{{$key}}_aj_old_amount" value="{{$value->pivot->aj_amount}}">
                                                        <input type="hidden" name="iou_po[{{$key}}][aj_amount]" id="iou_po_{{$key}}_aj_amount" value="{{$adjustment_amount}}">
                                                    </td>
                                                    <td class="text-center">
                                                        @if($adjustment_amount > 0)
                                                        <div class="custom-control custom-checkbox custom-control-inline move-checkbox" style="margin-left: 10px;">
                                                            <input type="checkbox" class="custom-control-input" onclick="calculateTotal()" data-aj_amount="{{$adjustment_amount}}" id="iou_po_{{$key}}_po_check" name="iou_po[{{$key}}][po_check]" />
                                                            <label class="custom-control-label" for="iou_po_{{$key}}_po_check"></label>
                                                        </div>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <tr>
                                                <td></td>
                                                <td class="text-left"><b>Total IOU Amount: {{$iou_data->total_amount}}</b></td>
                                                <td class="text-right">
                                                    <b>Total Adjustment Amount: </b><b class="total_aj_amount">0.00</b>
                                                </td>
                                                <td></td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>


                            <div class="col-md-12 mt-5 text-right">
                                <button type="button" class="btn btn-primary rounded" id="save-btn" onclick="store_data()"><i class="fa fa-floppy-o"></i> Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script>

function calculateTotal()
{
    let total_amount = 0;
    $('.custom-control-input').each(function() {
        if ($(this).is(':checked')) {
            total_amount += $(this).data('aj_amount');
        }
    });
    $('#total_aj_amount').val(parseFloat(total_amount).toFixed(2));
    $('.total_aj_amount').text(parseFloat(total_amount).toFixed(2));
}
function store_data(){
    let flag = true;

    if($('#total_aj_amount').val() > 0)
    {

        let form = document.getElementById('store_or_update_form');
        let formData = new FormData(form);
        let url = "{{url('accounting/iou-adjustment')}}";
        $.ajax({
            url: url,
            type: "POST",
            data: formData,
            dataType: "JSON",
            contentType: false,
            processData: false,
            cache: false,
            beforeSend: function(){
                $('#save-btn i').removeClass('fa-floppy-o');
                $('#save-btn i').addClass('fa-spinner fa-spin');
            },
            complete: function(){
                $('#save-btn i').removeClass('fa-spinner fa-spin');
                $('#save-btn i').addClass('fa-floppy-o');
            },
            success: function (data) {
                $.notify(data.message,data.status);
                if (data.status == 'success') {
                    window.location.replace("{{ url('accounting/iou-adjustment') }}");
                }

            },
            error: function (xhr, ajaxOption, thrownError) {
                console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
            }
        });
    }else{
        $.notify("Total Adjustment Value Must Be Greater Than 0!","error");
    }






}
</script>
@endsection

