@extends('merch.layout')
@section('title', 'TNA Report Two')

@push('css')
<style type="text/css">
.error{border: 0 !important;}
.relative{
    position: relative;
}
.absolute{
    position: absolute;
}
.order-title{
    width: 280px;
    background: #333;
    color: white;
    text-align: center;
    margin: 0 auto;
    border-radius: 5px;
    border: 5px solid white;
    box-shadow: 0 0px 2px rgba(0,0,0,0.5);
}
.line{
    background-color: #333;
}
.line_one::before{
    content: '';
    height: 2px;
    display: block;
    width: 98%;
    border: 2px dashed #cdc5c5;
    position: absolute;
    top: 15px;
    left: 0;
    z-index: 1;
}
.line_three::before{
    content: '';
    height: 2px;
    display: block;
    width: 97%;
    border: 2px dashed #cdc5c5;
    position: absolute;
    top: 15px;
    left: 0%;
    z-index: 1;
    margin-left: 15px;
}
.line_five::before{
    content: '';
    height: 2px;
    display: block;
    width: 98%;
    border: 2px dashed #cdc5c5;
    position: absolute;
    top: 15px;
    left: 0%;
    z-index: 1;
    margin-left: 15px;
}
.line_two::before{
    content: '';
    height: 134px;
    display: block;
    width: 2px;
    border: 2px dashed #cdc5c5;
    position: absolute;
    top: 0px;
    left: 15px;
    z-index: 1;
    transform: rotateY(-180deg);
}
.line_four::before{
    content: '';
    height: 134px;
    display: block;
    width: 2px;
    border: 2px dashed #cdc5c5;
    position: absolute;
    top: 0px;
    left: 15px;
    z-index: 1;
    transform: rotateY(-180deg);
}
.hline{
    height: 30px;
    width: 100%;
}
.vline{
    width: 35px;
    height: 130px !important;
    position: absolute;
}
.mt-100{
    margin-top: 100px;
}
.mb-100{
    margin-bottom: 100px;
}
.line_one{border-radius: 5px 5px 0 5px;}
.line_three{border-radius: 5px 0 5px 0;}
.line_five{border-radius: 0 5px 5px 5px;}
.line_two{
    top: 15px;
    right: 0;
}
.line_four{
    top: 145px;
    left: 0;
}
/************* Start :: Light Box **************/
.light-box{
    position: absolute;
    top: -55px;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.bulb{
    width: 35px;
    height: 35px;
    border-radius: 50%;
    border: 5px solid #fff;
    box-shadow: 0 0px 3px rgba(0,0,0,0.5);
}
.handle{
    width: 5px;
    height: 25px;
    background: #333;
}
ul.color-bar {
    list-style: none;
    display: flex;
    height: auto;
    padding: 10px;
    margin: 5px auto;
    justify-content: center !important;
}

.color-bar li {
    display: contents !important;
    height: 30px !important;
    margin-bottom: 5px;
    display: flex;
    justify-content: center;
    align-items: center;
}

span.color-label {
    width: 40px;
    display: block;
    height: 30px !important;
    float: left;
    margin: 0 5px;
    border-radius: 50%;
    cursor: pointer;
}
.color-bar li .bg-success:hover,.bg-success.active{
    box-shadow: 0 0 5px 5px rgba(49, 192, 44, 1);
}
.color-bar li .bg-warning:hover,.bg-warning.active{
    box-shadow: 0 0 5px 5px rgba(252, 158, 91, 1);
}
.color-bar li .bg-danger:hover,.bg-danger.active{
    box-shadow: 0 0 5px 5px rgba(242, 99, 97, 1);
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
                    <a href="#"> Merchandising </a>
                </li>
                <li>
                    <a href="#"> Time & Action </a>
                </li>

                <li class="active">TNA Report Two</li>

                <li class="top-nav-btn">
                    <div id="unit-summery" class="inline"></div>
                    <button type="button" class="btn btn-sm btn-primary hidden-print print-hidden eligible-print" onclick="printDiv('print-section')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="display:none"><i class="las la-print"></i> </button>
                    <a class="btn view no-padding clear-filter" href="{{ url('merch/time_action/report_two') }}" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
                        <i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
                    </a>

                    <a class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter" onclick="$('#right_modal_navbar').modal('show')">
                        <i class="fa fa-filter"></i>
                    </a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>


        <div class="page-content">
            <div class="panel panel-info pb-5">
                <div class="panel-body pb-5" id="panel-body-section">
                    
                </div>
            </div>
        </div>
    </div>
</div>
@include('merch.time_action.modal')
<div class="modal right fade" id="right_modal_navbar" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
    <div class="modal-dialog modal-lg navbar-modal" role="document" >
        <div class="modal-content">
            <div class="modal-header fixed-head">
                <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                    <i class="las la-chevron-left"></i>
                </a>
                <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"> &nbsp; </h5>
            </div>
            <form id="filterForm">
                <div class="modal-body" style="margin-top: 45px;">
                    @csrf
                    <div class="form-group has-float-label select-search-group" data-select2-id="3">
                        <select name="style" id="style" class="form-control capitalize select-search select2-hidden-accessible"
                        data-select2-id="style" tabindex="-1" aria-hidden="true">
                        <option value="">Select Please </option>
                        @if (!empty($styles))
                            @foreach ($styles as $stl_id => $stl_no)
                            <option value="{{$stl_id}}">{{$stl_no}}</option>
                            @endforeach
                        @endif
                        </select>
                        <label for="style">style</label>
                    </div>
                    <div class="form-group has-float-label select-search-group" data-select2-id="3">
                        <select name="buyer" id="buyer" class="form-control capitalize select-search select2-hidden-accessible"
                        data-select2-id="buyer" tabindex="-1" aria-hidden="true">
                        <option value="">Select Please </option>
                        @if (!empty($buyers))
                            @foreach ($buyers as $b_id => $b_name)
                            <option value="{{$b_id}}">{{$b_name}}</option>
                            @endforeach
                        @endif
                        </select>
                        <label for="buyer">buyer</label>
                    </div>
                    <div class="form-group has-float-label select-search-group" data-select2-id="3">
                        <select name="order" id="order" class="form-control capitalize select-search select2-hidden-accessible"
                        data-select2-id="order" tabindex="-1" aria-hidden="true">
                        <option value="">Select Please </option>
                        @if (!empty($orders))
                            @foreach ($orders as $order_id => $order_code)
                            <option value="{{$order_id}}">{{$order_code}}</option>
                            @endforeach
                        @endif
                        </select>
                        <label for="order">Order</label>
                    </div>

                </div>

                <div class="modal-footer">
                    <div class="form-group">
                      <button class="btn btn-primary nextBtn btn-lg pull-right filterBtnSubmit" onClick="advFilter()" type="button" ><i class="fa fa-filter"></i> Filter</button>
                    </div>
                  </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('js')
<script type="text/javascript">
 $(document).on('change','#status',function(){
    $('#tna_action_update_form #date_change').val('').trigger('change');
    if($(this).val() == 1)
    {
        $('.new_date_section,.new_date,.comment').addClass('d-none');
        $('.actual_date').removeClass('d-none');
    }else{
        $('.new_date_section,.comment').removeClass('d-none');
        $('.actual_date').addClass('d-none');
    }
});
$(document).on('change','#date_change',function(){
    if($(this).val() == 1)
    {
        $('.new_date,.comment').removeClass('d-none');
    }else{
        $('.new_date').addClass('d-none');
    }
});
advFilter();
function advFilter()
{
    $("#panel-body-section").html(loaderContent);
    var data = $("#filterForm").serialize() + '&' + $("#formReport").serialize();
    $.ajax({
        url: "{{ url('merch/time_action/report_two_data') }}",
        type: "POST",
        data: data,
        success: function(response){
            $("#panel-body-section").empty().html(response);
            $('#right_modal_navbar').modal('hide');
        }
    });
}

function updateTnaActionData()
{
    if($('#status').val())
    {
        if($('#status').val() == 2 && $('#date_change').val() == '')
        {
            $.notify('Please select date change','error');
        }else{
            let form = document.getElementById('tna_action_update_form');
            let formData = new FormData(form);
            $.ajax({
                url: "{{url('merch/time_action/update_tna_action_data')}}",
                type: "POST",
                data: formData,
                dataType: "JSON",
                contentType: false,
                processData: false,
                cache: false,
                success: function (data) {
                    $('#tna_action_update_form').find('.is-invalid').removeClass('is-invalid');
                    $('#tna_action_update_form').find('.error').remove();
                    if (data.status == false) {
                        $.each(data.errors, function (key, value){
                            var key = key.split('.').join('_');
                            $('#tna_action_update_form input#' + key).addClass('is-invalid');
                            $('#tna_action_update_form textarea#' + key).addClass('is-invalid');
                            $('#tna_action_update_form select#' + key).parent().addClass('is-invalid');
                            if(key == 'code'){
                                $('#tna_action_update_form #' + key).parents('.form-group').append(
                                '<small class="error text-danger">' + value + '</small>');
                            }else{
                                $('#tna_action_update_form #' + key).parent().append(
                                '<small class="error text-danger">' + value + '</small>');
                            }
                        });
                    } else {
                        $.notify(data.msg,data.status);
                        if (data.status == 'success') {
                            advFilter();
                            $('#tna_action_update_modal').modal('hide');
                        }
                    }
                },
                error: function (xhr, ajaxOption, thrownError) {
                    console.log(thrownError + '\r\n' + xhr.statusText + '\r\n' + xhr.responseText);
                }
            });
        }
        
    }else{
        $.notify('Please select stage complete','error');
    }
    
}

function toggleLightActiveInactive(type)
{
    $('.bulb').removeClass('active');
    if($('.color-bar li span.bg-'+type).hasClass('active')){
        $('.color-bar li span').removeClass('active');
        // $('.bulb.bg-'+type).removeClass('active');
    }else{
        $('.color-bar li span').removeClass('active');
        $('.color-bar li span.bg-'+type).addClass('active');
        $('.bulb.bg-'+type).addClass('active');
    }
}
function showTnaActionModal(tna_data,template_data)
{
    const tna = JSON.parse(tna_data);
    const template = JSON.parse(template_data);
    const library_type = [3,4,5,6,7,8]
    let msg = '';
    let html = '';
    $('#tna_action_update_form')[0].reset();
    $('#tna_action_update_form #update_id').val('');
    $('#tna_action_update_form #status').val('').trigger('change');
    $('#tna_action_update_form #date_change').val('').trigger('change');
    $('#tna_action_update_form').find('.is-invalid').removeClass('is-invalid');
    $('#tna_action_update_form').find('.error').remove();
    $('#tna_action_update_form #information-section').empty();
    $('#tna_action_update_form .section_hide,#tna_action_update_form .actual_date,#tna_action_update_form .new_date_section,#tna_action_update_form .new_date,#tna_action_update_form .comment').addClass('d-none');
    $('#tna_action_update_form #update_id').val(template.action_id);
    $('#tna_action_update_form #target_date').val(template.action_status == 2 ? template.actual_date : template.stage_date);
    $('#tna_action_update_form #actual_date').val(template.actual_date);
    $('#tna_action_update_form #comment').val(template.remarks);
    if(template.type == 2)
    {
        if(template.action_status == 0)
        {
            msg = '<h4 class="text-center font-weight-bolder">Order costing not done yet.</h4>';
        }else if(template.action_status == 1)
        {
            msg = '<h4 class="text-success text-center font-weight-bolder">Order costing done.</h4>';
        }
        html += msg;
        $('#tna_action_update_form #information-section').html(html);
    }
    if(library_type.includes(parseFloat(template.type))){ // '5'='Fabric Ship', '6'='Fabric Inhouse'
        if(template.action_status == 0 && template.late_status == 1)
        {
            $('#tna_action_update_form .section_hide').removeClass('d-none');
        }else if(template.action_status == 2 && template.late_status == 2){
            $('#tna_action_update_form .section_hide').removeClass('d-none');
            $("#tna_action_update_form #information-section").html(loaderContent);
            $.ajax({
                url: "{{ url('merch/time_action/stage_history') }}/"+template.action_id,
                type: "GET",
                success: function(response){
                    $("#tna_action_update_form #information-section").empty().html(response);
                }
            });
        }else{
            $("#tna_action_update_form #information-section").html(loaderContent);
            $.ajax({
                url: "{{ url('merch/time_action/stage_history') }}/"+template.action_id,
                type: "GET",
                success: function(response){
                    $("#tna_action_update_form #information-section").empty().html(response);
                }
            });
        }
    }
    $('#tna_action_update_modal').modal({
        keyboard: false,
        backdrop: 'static',
    });
    $('#tna_action_update_modal .modal-title').html(template.tna_lib_action);
}
</script>
@endpush