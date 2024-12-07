@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
.col-form-label{
    font-size: 14px;
    font-weight: 600;
}
.select2-container--default .select2-results__option[aria-disabled=true] {
    color: #000 !important;
    font-weight:  bold !important;
}
.select2-container{
    width:  100% !important;
}
tr td{
    padding: 10px 3px 10px 3px !important;
}
.with-po, .d-none{
    display: none;
}
.p-rel{
    position: relative;
}
.p-abs{
    position: absolute;
}
.t--10{
    top: -10px;
}
.l-12{
    left: 12px;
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
            <div class="card card-info mt-3">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title w-50 float-left mb-0"><i class="fa fa-industry"></i> {{ $unit->hr_unit_name }}</h3>
                </div>
                <div class="card-boby p-3">
                    <form action="{{ route('accounting.entries.update', $entry->id) }}?type={{ request()->get('type')  }}" method="post" accept-charset="utf-8" class="entry-form">
                    @csrf
                    @method('PUT')
                        <div class="row pr-3">
                            <div class="col-md-2">
                                <label for="code"><strong>{{ __('Code') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="code" id="code" value="{{ $entry->code }}" readonly class="form-control rounded">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label for="number"><strong>{{ __('Receipt Number') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="text" name="number" id="number" value="{{ old('number', $entry->number) }}" class="form-control rounded">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label for="unit_id"><strong>{{ __('Unit') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="unit_id" id="unit_id" class="form-control rounded">
                                        @foreach($units as $gUnit)
                                        <option value="{{ $gUnit->hr_unit_id }}" @if($unit->hr_unit_id == $gUnit->hr_unit_id) selected @endif>{{ $gUnit->hr_unit_short_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label for="date"><strong>{{ __('Date') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <input type="date" name="date" id="date" value="{{ old('date', $entry->date) }}" min="{{ $fiscalYear->start }}" max="{{ $fiscalYear->end }}" class="form-control rounded">
                                </div>
                            </div>
                            {{-- <div class="col-md-2">
                                <label for="tag_id"><strong>{{ __('Tag') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="tag_id" id="tag_id" class="form-control rounded">
                                        @if(isset($tags[0]))
                                        @foreach($tags as $key => $tag)
                                        <option value="{{ $tag->id }}" {{ $tag->id == $entry->tag_id ? 'selected' : '' }}>{{ $tag->title }}</option>
                                        @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div> --}}
                            <div class="col-md-4">
                                <label for="fiscal_year_id"><strong>{{ __('Fiscal Year') }}:<span class="text-danger">&nbsp;*</span></strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <select name="fiscal_year_id" id="fiscal_year_id" class="form-control rounded">
                                        <option value="{{ $entry->fiscalYear->id }}">{{ $entry->fiscalYear->title }}&nbsp;|&nbsp;{{ date('d-M-y', strtotime($entry->fiscalYear->start)).' to '.date('d-M-y', strtotime($entry->fiscalYear->end)) }})</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th width="300">Cost Centre</th>
                                            <th width="300">Sub Cost Centre</th>
                                            <th>Ledger</th>
                                            <th width="200"></th>
                                            <th width="200">Debit</th>
                                            <th width="200">Credit</th>
                                            {{--
                                            <th style="width: 10%">Narration</th>
                                            <th style="width: 10%">Balance</th>
                                            --}}
                                            <th width="30">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="entries">
                                        @if($entry->items->count() > 0)
                                        @foreach($entry->items as $key => $item)
                                        @php
                                            
                                        @endphp
                                        <tr>
                                            <td>
                                               <select name="cost_centre_id[]" class="form-control cost_centre_id select2 select-cost-centre" data-selected-cost-centre="{{ $item->cost_centre_id }}">
                                                    {!! $costCentres !!} {!! $mdSirCostCentres !!}
                                               </select>
                                            </td>
                                            <td>
                                                <select name="sub_cost_center_id[]" class="form-control sub_cost_center_id">
                                                    <option value="">Select</option>
                                                    @foreach($subCostCentres as $subCostCentre)
                                                        <option value="{{ $subCostCentre->id }}" @if($subCostCentre->id == $item->sub_cost_center_id) selected @endif>[{{ $subCostCentre->code }}] {{ $subCostCentre->name }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select name="chart_of_account_id[]" class="form-control chart_of_account_id select2 select-account" data-selected-account="{{ $item->chart_of_account_id }}" onchange="Entries()">{!! $chartOfAccountsOptions !!}</select>
                                            </td>
                                            <td>
                                                <div class='vehicle-data d-none p-rel all-data-hide'>
                                                    <select name="vehicle_id[]" class="form-control vehicles select2">
                                                        <option value="">Select</option>
                                                    @foreach($vehicles as $vehicle)
                                                        <option value="{{ $vehicle->id }}">{{ $vehicle->name }}</option>
                                                    @endforeach
                                                    </select>
                                                    <label class='p-abs t--10 l-12 bg-white'>Vehicle No <span class='text-red'>*</span></label>
                                                </div>
                                                <div class='fcl-customer-data d-none p-rel all-data-hide'>
                                                    <select name="fcl_customer_id[]" class="form-control select2">
                                                        <option value="">Select</option>
                                                    @foreach($fcl_customers as $fcl_customer)
                                                        <option value="{{ $fcl_customer->id }}">{{ $fcl_customer->name }}</option>
                                                    @endforeach
                                                    </select>
                                                    <label class='p-abs t--10 l-12 bg-white'>FCL Customers</label>
                                                </div>

                                                <div class='electric-meter-data d-none p-rel all-data-hide'>
                                                    <select name="electric_meter_id[]" class="form-control select2">
                                                        <option value="">Select</option>
                                                    @foreach($utilities as $electric_meter)
                                                        @if($electric_meter->utility_type == 'electric')
                                                        <option value="{{ $electric_meter->id }}">{{ $electric_meter->name }} [{{ $electric_meter->meter_no }}]</option>
                                                        @endif
                                                    @endforeach
                                                    </select>
                                                    <label class='p-abs t--10 l-12 bg-white'>Electric Meters</label>
                                                </div>
                                                <div class='wasa-meter-data d-none p-rel all-data-hide'>
                                                    <select name="wasa_meter_id[]" class="form-control select2">
                                                        <option value="">Select</option>
                                                    @foreach($utilities as $wasa_meter)
                                                        @if($wasa_meter->utility_type == 'wasa')
                                                        <option value="{{ $wasa_meter->id }}">{{ $wasa_meter->name }} [{{ $wasa_meter->meter_no }}]</option>
                                                        @endif
                                                    @endforeach
                                                    </select>
                                                    <label class='p-abs t--10 l-12 bg-white'>Wasa Meters</label>
                                                </div>
                                                <div class='gas-meter-data d-none p-rel all-data-hide'>
                                                    <select name="gas_meter_id[]" class="form-control select2">
                                                        <option value="">Select</option>
                                                    @foreach($utilities as $gas_meter)
                                                        @if($gas_meter->utility_type == 'gas')
                                                        <option value="{{ $gas_meter->id }}">{{ $gas_meter->name }} [{{ $gas_meter->meter_no }}]</option>
                                                        @endif
                                                    @endforeach
                                                    </select>
                                                    <label class='p-abs t--10 l-12 bg-white'>Gas Meters</label>
                                                </div>
                                            </td>
                                            <td>
                                                <input type="number" name="debit[]" class="form-control debit text-right" step="0.01" @if($item->debit_credit == "D") value="{{ $item->amount }}" @else value="0" @endif onchange="Entries()" onkeyup="Entries()" onclick="debitClicked($(this))">
                                            </td>
                                            <td>
                                                <input type="number" name="credit[]" class="form-control credit text-right" step="0.01" @if($item->debit_credit == "C") value="{{ $item->amount }}" @else value="0" @endif onchange="Entries()" onkeyup="Entries()" onclick="creditClicked($(this))">
                                            </td>
                                            {{-- <td>
                                                <input type="text" name="narration[]" class="form-control narration" value="{{ $item->narration }}">
                                            </td> --}}
                                            <td class="text-right closing-balance"></td>
                                            <td class="text-center">
                                                <a onclick="remove($(this))"><i class="text-danger la la-trash" style="transform: scale(2, 2)"></i></a>
                                            </td>
                                        </tr>
                                        @endforeach
                                        @endif
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4">
                                                <h5><strong>Total</strong></h5>
                                            </td>
                                            <td style="font-weight: bold;padding-right: 28px !important" class="text-right total-debit"></td>
                                            <td style="font-weight: bold;padding-right: 28px !important" class="text-right total-credit"></td>
                                            <td></td>
                                            <td class="text-center">
                                                <a onclick="add();"><i class="text-success las la-plus-circle" style="transform: scale(2, 2)"></i></a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4">
                                                <h5><strong>Difference</strong></h5>
                                            </td>
                                            <td style="font-weight: bold;padding-right: 28px !important" class="text-right debit-difference"></td>
                                            <td style="font-weight: bold;padding-right: 28px !important" class="text-right credit-difference"></td>
                                            <td></td>
                                            <td class="text-center">
                                                
                                            </td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        <!-- <div class="row mt-3">
                            <div class="col-md-12">
                                <label><strong>{{ __('IOU Adjustment Info') }}:</strong></label>
                                <div>
                                    <label for="" class="custom_text"></label>
                                    <input type="hidden" name="employee_id" id="inp_employee_id">
                                    <input type="hidden" name="iou_id" id="inp_iou_id">
                                </div>
                            </div>
                        </div> -->
                        <div class="row mt-3">
                            <div class="col-md-12">
                                <label for="notes"><strong>{{ __('Narration') }}:</strong></label>
                                <div class="input-group input-group-md mb-3 d-">
                                    <textarea name="notes" id="notes" class="form-control rounded">{{ old('notes', $entry->notes) }}</textarea>
                                </div>
                            </div>
                        </div>
                        @if(request()->has('type') && request()->query('type') == 'manual')
                        <input type="hidden" name="manual_edit" value="1">
                        @endif
                        <div class="row">
                            <div class="col-md-12 text-right">
                                <a class="btn btn-dark btn-md" href="{{ url('accounting/entries') }}"><i class="la la-times"></i>&nbsp;Cancel</a>
                                <button type="submit" class="btn btn-success btn-md btn-submit"><i class="la la-save"></i>&nbsp;Save Entry</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="iou_adjustment_modal" role="dialog" aria-labelledby="iou_adjustment_modal_label" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="iou_adjustment_modal_label">Employee IOU Adjustment</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="form-group row">
            <div class="col-lg-12">
                <select id="employee_id" class="form-control">
                    <option value="">Select</option>
                    @foreach($employees as $employee)
                    <option value="{{ $employee->id }}">{{ $employee->name.' ['.$employee->associate_id.']' }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="form-group row d-none">
            <div class="col-lg-12">
                <select id="iou_id" class="form-control"></select>
            </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary iou-selection">Select</button>
      </div>
    </div>
  </div>
</div>
@endsection
@section('page-script')
<script type="text/javascript">
    var utilities = <?=$utilities;?>;
    var electric_meters = "<option value=''>Select</option>";
    var wasa_meters = "<option value=''>Select</option>";
    var gas_meters = "<option value=''>Select</option>";
    $(utilities).each(function(){
        if(this.utility_type == 'electric'){
            electric_meters += "<option value='"+this.id+"'>"+this.name+' ['+this.meter_no+']</option>';
        }

        if(this.utility_type == 'wasa'){
            wasa_meters += "<option value='"+this.id+"'>"+this.name+' ['+this.meter_no+']</option>';
        }

        if(this.utility_type == 'gas'){
            gas_meters += "<option value='"+this.id+"'>"+this.name+' ['+this.meter_no+']</option>';
        }
        
    });

    var fcl_customers = <?=$fcl_customers;?>;
    var fcl_customer_data = "<option value=''>Select</option>";
    $(fcl_customers).each(function(){
        fcl_customer_data += "<option value='"+this.id+"'>"+this.name+"</option>";
    });

    var vehicles = <?=$vehicles;?>;
    var vehicleData = "<option value=''>Select</option>";
    $(vehicles).each(function(){
        vehicleData += "<option value='"+this.id+"'>"+this.vehicle_no+"</option>";
    });

    var ccs = <?=$subCostCentres;?>;
    var ccsData = "<option value=''>Select</option>";
    $(ccs).each(function(){
        ccsData += "<option value='"+this.id+"'>["+this.code+"] "+this.name+"</option>";
    });

    $(document).ready(function() {
        $.each($('.select-cost-centre'), function(index, val) {
            $(this).val($(this).attr('data-selected-cost-centre')).trigger('change');
        });

        $.each($('.select-account'), function(index, val) {
            $(this).val($(this).attr('data-selected-account')).trigger('change');
        });
    });

    Entries();
    function add() {
        $('.entries').append(`<tr>
            <td>
                <select name="cost_centre_id[]" class="form-control cost_centre_id select2">{!! $costCentres !!} {!! $mdSirCostCentres !!}</select>
            </td>
            <td>
                <select name="sub_cost_center_id[]" class="form-control sub_cost_center_id"></select>
            </td>
            <td>
                <select name="chart_of_account_id[]" class="form-control chart_of_account_id select2" onchange="Entries()">{!! $chartOfAccountsOptions !!}</select>
            </td>
            <td>
                <div class='vehicle-data d-none p-rel all-data-hide'>
                    <select name="vehicle_id[]" class="form-control vehicles select2">`+vehicleData+`</select>
                    <label class='p-abs t--10 l-12 bg-white'>Vehicle No <span class='text-red'>*</span></label>
                </div>
                <div class='fcl-customer-data d-none p-rel all-data-hide'>
                    <select name="fcl_customer_id[]" class="form-control select2">`+fcl_customer_data+`</select>
                    <label class='p-abs t--10 l-12 bg-white'>FCL Customers</label>
                </div>

                <div class='electric-meter-data d-none p-rel all-data-hide'>
                    <select name="electric_meter_id[]" class="form-control select2">`+electric_meters+`</select>
                    <label class='p-abs t--10 l-12 bg-white'>Electric Meters</label>
                </div>
                <div class='wasa-meter-data d-none p-rel all-data-hide'>
                    <select name="wasa_meter_id[]" class="form-control select2">`+wasa_meters+`</select>
                    <label class='p-abs t--10 l-12 bg-white'>Wasa Meters</label>
                </div>
                <div class='gas-meter-data d-none p-rel all-data-hide'>
                    <select name="gas_meter_id[]" class="form-control select2">`+gas_meters+`</select>
                    <label class='p-abs t--10 l-12 bg-white'>Gas Meters</label>
                </div>
            </td>
            <td>
                <input type="number" step="0.01" name="debit[]" class="form-control debit text-right" onchange="Entries()" onkeyup="Entries()" onclick="debitClicked($(this))" value="0">
            </td>
            <td>
                <input type="number" step="0.01" name="credit[]" class="form-control credit text-right" onchange="Entries()" onkeyup="Entries()" onclick="creditClicked($(this))" value="0">
            </td>
            <td class="text-center">
                '<a onclick="remove($(this))"><i class="text-danger la la-trash" style="transform: scale(2, 2)"></i></a>
            </td>
        </tr>`);

        var val = $('.entries tr:first').find(".cost_centre_id").val();
        $('.entries tr:last').find(".cost_centre_id").val(val);
        setTimeout(function(){
            $('.entries').not(':first').removeClass('select2').prop('disabled', true);
        }, 500);
        
        Entries();

        $(".cost_centre_id").change();
        $(".select2").select2();
    }

    function remove(element) {
        element.parent().parent().remove();
        Entries();
    }

    function Entries() {
        $('.cost_centre_id, .chart_of_account_id').select2();

        $.each($('.entries').find('tr'), function(index, tr) {
            $(this).find('.closing-balance').html($(this).find('.chart_of_account_id :selected').attr('data-closing-balance'));
        });

        calculation();
    }

    function debitClicked(element) {
        element.parent().parent().find('.credit').val(0);
        calculation();
    }

    function creditClicked(element) {
        element.parent().parent().find('.debit').val(0);
        calculation();
    }

    function calculation() {
        var total_debit = 0;
        var total_credit = 0;

        $.each($('.debit'), function(index, val) {
            total_debit += parseFloat($(this).val());
        });

        $.each($('.credit'), function(index, val) {
            total_credit += parseFloat($(this).val());
        });

        $('.total-debit').html(total_debit.toFixed(2));
        $('.total-credit').html(total_credit.toFixed(2));

        if(total_debit == total_credit){
            $('.total-debit').removeClass('bg-danger').addClass('bg-success');
            $('.total-credit').removeClass('bg-danger').addClass('bg-success');
            $('.debit-difference').html('-');
            $('.credit-difference').html('');
        }else{
            $('.total-debit').removeClass('bg-success').addClass('bg-danger');
            $('.total-credit').removeClass('bg-success').addClass('bg-danger');
            if(total_debit > total_credit){
                $('.debit-difference').html('');
                $('.credit-difference').html((total_debit-total_credit).toFixed(2));
            }else{
                $('.credit-difference').html('');
                $('.debit-difference').html((total_credit-total_debit).toFixed(2));
            }
        }
    }

    $(document).ready(function() {
        var form = $('.entry-form');
        var button = $('.btn-submit');
        content = button.html();
        form.on('submit', function(e){
            e.preventDefault();

            button.html('<i class="las la-spinner la-spin"></i>&nbsp;Please wait...').prop('disabled', true);
            $.confirm({
                title: 'Confirm!',
                content: '<hr class="pt-0 mt-0"><h5>Are you sure to update the transactions ?</h5>',
                buttons: {
                    no: {
                        text: '<i class="la la-times"></i>&nbsp;No',
                        btnClass: 'btn-red',
                        action: function(){
                            button.html(content).prop('disabled', false);
                        }
                    },
                    yes: {
                        text: '<i class="la la-check"></i>&nbsp;Yes',
                        btnClass: 'btn-blue',
                        action: function(){
                            $.ajax({
                              url: form.attr('action'),
                              type: form.attr('method'),
                              dataType: 'json',
                              data: form.serializeArray(),
                            })
                            .done(function(response) {
                                if(response.success){
                                    toastr.success(response.message);

                                    $('#number').val('');
                                    $('.debit').val(0);
                                    $('.credit').val(0);

                                    if(response.back){
                                        window.location = response.back;
                                    }
                                    // $.dialog({
                                    //     title: response.entry_type+" Voucher #"+response.code,
                                    //     content: "url:{{ url('accounting/entries') }}/"+response.id+"?short-details",
                                    //     animation: 'scale',
                                    //     columnClass: 'col-md-12',
                                    //     closeAnimation: 'scale',
                                    //     backgroundDismiss: true
                                    // });
                                }else{
                                    button.html(content).prop('disabled', false);
                                    toastr.error(response.message);
                                }
                            })
                            .fail(function(response) {
                              $.each(response.responseJSON.errors, function(index, error) {
                                   toastr.error(error[0]);
                              });

                              button.html(content).prop('disabled', false);
                            });
                        }
                    }
                }
            });

            // button.prop('disabled', true);
            // $.ajax({
            //     url: form.attr('action'),
            //     type: form.attr('method'),
            //     dataType: 'json',
            //     data: form.serializeArray(),
            // })
            // .done(function(response) {
            //     if(response.success){
            //         location.reload();
            //     }else{
            //         toastr.error(response.message);
            //     }

            //     button.prop('disabled', false);
            // })
            // .fail(function(response) {
            //     $.each(response.responseJSON.errors, function(index, error) {
            //         toastr.error(error[0]);
            //     });

            //     button.prop('disabled', false);
            // });
        });

        $(".cost_centre_id").change();
    });

    //new codes
    $(document).on("click", ".iou-selection", function(){
        //var iou_id = $("#iou_id :selected").val();
        //var iou_code = $("#iou_id :selected").data('code');
        var employee_id = $("#employee_id :selected").val();
        var employee_info = $("#employee_id :selected").text();
        var cont = employee_info;//+'<br>'+iou_code;
        $(".custom_text").html(cont);

        $("#inp_employee_id").val(employee_id);
        //$("#inp_iou_id").val(iou_id);

        //console.log(employee_info+', '+employee_id+', '+iou_code+', '+iou_id);
        $("#iou_adjustment_modal").modal('hide');
    });

    function iou_adjustment_check(){
        var adj_check = 0;
        $('.chart_of_account_id').each(function(){
            if($(":selected", this).val() == 229){
                adj_check++;
            }
        });

        if(adj_check == 0){
            $(".custom_text").html("N/A");
            $("#inp_employee_id").val('');
            $("#inp_iou_id").val('');
        }
    }

    $(document).on("change", ".chart_of_account_id", function(){
        //var vids = [362, 363, 364, 449, 494];
        var gas_meters = [467];
        var electric_meters = [460];
        var wasa_meters = [465];
        var trade_receivable_local = [931];
        var vids = [328,329,330,354,362,363,364,382,383,390,418,439,444,459,486,498];
        var req_f = [354,444];
        var val = parseFloat($("option:selected", this).val());
        var idn = $(this).parents('tr').find('.vehicles');
        var idn2 = $(this).parents('tr').find('.vehicle-data');
        var idn3 = $(this).parents('tr').find('.fcl-customer-data');
        var gas_cls = $(this).parents('tr').find('.gas-meter-data');
        var wasa_cls = $(this).parents('tr').find('.wasa-meter-data');
        var electric_cls = $(this).parents('tr').find('.electric-meter-data');
        var global_idn = $(this).parents('tr').find('.all-data-hide'); 
        if(vids.includes(val)){
            if(req_f.includes(val)){
                idn.prop('required', false);
            } else {
                idn.prop('required', true);
            }

            global_idn.addClass('d-none');
            idn2.removeClass('d-none');
        } else if(trade_receivable_local.includes(val)){
            global_idn.addClass('d-none');
            idn3.removeClass('d-none');
        }
        
        else if(gas_meters.includes(val)){
            global_idn.addClass('d-none');
            gas_cls.removeClass('d-none');
        } 
        
        else if(electric_meters.includes(val)){
            global_idn.addClass('d-none');
            electric_cls.removeClass('d-none');
        } 
        
        else if(wasa_meters.includes(val)){
            global_idn.addClass('d-none');
            wasa_cls.removeClass('d-none');
        } 
        
        else {
            idn.prop('required', false);
            global_idn.addClass('d-none');
        }

        // if(val == 229){
        //     $("#iou_adjustment_modal").modal('show');
        // } else {
        //     $("#iou_adjustment_modal").modal('hide');
        // }

        //iou_adjustment_check();
    });

    $(document).on("change", ".cost_centre_id", function(){
        var txt = $("option:selected", this).text();
        var val = $("option:selected", this).val();
        var idn = $(this).parents('tr').find('.sub_cost_center_id');        
        var str2 = "COMMON";
        if(txt.indexOf(str2) != -1){
            idn.html(ccsData);
        } else {
            idn.html('');
        }

        $(this).parents("tr").next("tr").find(".cost_centre_id").val(val).change();
    });

    $(document).on("change", ".sub_cost_center_id", function(){
        var val = $("option:selected", this).val();
        var idn = $(this).parents('tr');  
        idn.next("tr").find(".sub_cost_center_id").val(val).change();
    });

    $(document).on("change", "#unit_id", function(){
        var unit_id = $(":selected", this).val();
        window.location = "<?=url('accounting/entries/'.$entry->id.'/edit');?>?type=manual&unit="+unit_id;
    });
</script>
@endsection