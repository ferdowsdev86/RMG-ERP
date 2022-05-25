@extends('merch.layout')
@section('title', 'TNA Report One')

@push('css')
<style type="text/css">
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
    height: 186px;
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
    height: 185px;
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
    height: 188px !important;
    position: absolute;
}
.mt-100{
    margin-top: 170px;
}
.mb-100{
    margin-bottom: 170px;
}
.line_one{border-radius: 5px 5px 0 5px;}
.line_three{border-radius: 5px 0 5px 0;}
.line_five{border-radius: 0 5px 5px 5px;}
.line_two{
    top: 25px;
    right: 0;
}
.line_four{
    top: 225px;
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
    cursor: pointer;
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
/* span.lib-label {
    text-align: left;
    display: grid;
    padding-top: 2px;
}
.status-complete {
    background-color: #1b6104;
}
.status-complete:hover,.status-complete.active {
    box-shadow: 0 0 5px 5px rgba(7, 175, 7, 1);
}

.status-late {
    background-color: #f76f0e;
}
.status-late:hover,.status-late.active {
    box-shadow: 0 0 5px 5px rgba(247, 111, 14, 1);
}

.status-lateday {
    background: repeating-linear-gradient(
        45deg, #f76f0e, #f76f0e 0px, #f76f0e 5px, #d05318 15px);
}
.status-lateday:hover,.status-lateday.active {
    box-shadow: 0 0 5px 5px rgba(247, 111, 14, 1);
}

.status-active {
    background-color: #07af07;
}
.status-active:hover,.status-active.active {
    box-shadow: 0 0 5px 5px rgba(7, 175, 7, 1);
}

.status-upcoming {
    background-color: #b7efa6;
    color: #000;
}
.status-upcoming:hover,.status-upcoming.active {
    box-shadow: 0 0 5px 5px rgba(183, 239, 166, 1);
}

.status-offset {
    background-color: #dfe6a4;
}
.status-offset:hover,.status-offset.active {
    box-shadow: 0 0 5px 5px rgba(223, 230, 164, 1);
}

.status-due {
    background-color: #da3d19;
}
.status-due:hover,.status-due.active {
    box-shadow: 0 0 5px 5px rgba(218, 61, 25, 1);
}

.status-duedelay {
    background: repeating-linear-gradient(
        45deg,
        #da3d19,
        #da3d19 0px,
        #d03a0d 5px,
        #b53309 15px
    )
}
.status-duedelay:hover,.status-duedelay.active {
    box-shadow: 0 0 5px 5px rgba(218, 61, 25, 1);
}

.status-delivery {
    background-color: #2c6aa0;
    color: #fff;
    padding: 0 5px !important;
}
.status-delivery:hover,.status-delivery.active {
    box-shadow: 0 0 5px 5px rgba(44, 106, 160, 1);
} */

/************* Start :: Light Box **************/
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

                <li class="active">TNA Report One</li>

                <li class="top-nav-btn">
                    <div id="unit-summery" class="inline"></div>
                    <button type="button" class="btn btn-sm btn-primary hidden-print print-hidden eligible-print" onclick="printDiv('print-section')" data-toggle="tooltip" data-placement="top" title="" data-original-title="Print Report" style="display:none"><i class="las la-print"></i> </button>
                    <a class="btn view no-padding clear-filter" href="{{ url('merch/time_action/report_one') }}" data-toggle="tooltip" data-placement="top" title="" data-original-title="Clear Filter">
                        <i class="las la-redo-alt" style="color: #f64b4b; border-color:#be7979"></i>
                    </a>

                    <a class="btn view no-padding filter" data-toggle="tooltip" data-placement="top" title="" data-original-title="Advanced Filter" onclick="$('#right_modal_navbar').modal('show')">
                        <i class="fa fa-filter"></i>
                    </a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>


        <div class="page-content">
            <div class="">
                <div class="panel panel-info pb-5">
                    <div class="panel-body pb-5" id="panel-body-section">
                        <div class="row" id="content-section">
                            {{-- <div class="col-md-12">
                                <ul class="color-bar">
                                    <li><span class="color-label bg-success" onClick="toggleLightActiveInactive('success')" data-toggle="tooltip" data-placement="top" title="Complete" ></span></li>
                                    <li><span class="color-label bg-warning" onClick="toggleLightActiveInactive('warning')" data-toggle="tooltip" data-placement="top" title="Warning" ></span></li>
                                    <li><span class="color-label bg-danger" onClick="toggleLightActiveInactive('danger')" data-toggle="tooltip" data-placement="top" title="Late" ></span></li>
                                </ul>
                            </div>
                            <div class="col-sm-12">
                                <div class="col-md-12 pt-5">
                                    <h4 class="order-title">ORDER ID: 21SULEV002</h4>
                                </div>
                                <div class="responsive-timeline mt-100 relative col-md-12 px-0">
                                    <div class="line hline line_one mb-100 relative">
                                        <div class="light-box" style="left:0;width:20%;">
                                            <div class="bulb bg-success"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Completed</div>
                                        </div>
                                        <div class="light-box" style="left:20%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Active</div>
                                        </div>
                                        <div class="light-box" style="left:40%;width:20%;">
                                            <div class="bulb bg-warning"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Offset</div>
                                        </div>
                                        <div class="light-box" style="left:60%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late</div>
                                        </div>
                                        <div class="light-box" style="left:80%;width:20%;">
                                            <div class="bulb bg-danger"></div>
                                            <div class="handle"></div>
                                            <div style="margin-top: 30px;">Late Day</div>
                                        </div>
                                    </div>
                                    <div class="line vline line_two"></div>
                                    <div class="line hline line_three mb-100 relative">

                                    </div>
                                    <div class="line vline line_four"></div>
                                    <div class="line hline line_five relative">

                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal right fade" id="right_modal_navbar" data-keyboard="false" data-backdrop="static" role="dialog" aria-labelledby="right_modal_navbar">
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
<div class="modal fade" id="tna_action_update_modal" tabindex="-1" role="dialog" aria-labelledby="model-1" aria-hidden="true">
    <div class="modal-dialog" role="document">

      <!-- Modal Content -->
      <div class="modal-content">

        <!-- Modal Header -->
        <div class="modal-header bg-primary">
          <h3 class="modal-title text-white" id="model-1"></h3>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <i aria-hidden="true" class="ki ki-close text-white"></i>
          </button>
        </div>
        <!-- /modal header -->
        <form id="tna_action_update_form" method="post">
            <!-- Modal Body -->
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-12" id="information-section"></div>
                    <div class="col-md-12 pt-5" id="history-section"></div>
                </div>
            </div>
            <!-- /modal body -->

            <!-- Modal Footer -->
            <div class="modal-footer">
            <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary btn-sm d-none section_hide" onClick="updateTnaActionData()" id="save-btn">Save</button>
            </div>
            <!-- /modal footer -->
        </form>
      </div>
      <!-- /modal content -->

    </div>
  </div>
@endsection
@push('js')
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
function advFilter()
{
    if($('#filterForm #order').val()){
        $("#content-section").html(loaderContent);
        var data = $("#filterForm").serialize() + '&' + $("#formReport").serialize();
        $.ajax({
            url: "{{ url('merch/time_action/report_one_data') }}",
            type: "POST",
            data: data,
            success: function(response){
                $("#content-section").empty().html(response);
                $('#right_modal_navbar').modal('hide');
            }
        });
    }else{
        $.notify('Please select order','error');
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
    $('#tna_action_update_form #history-section').empty();

    html += `<table class="table table-borderless">
            <tbody>
                <tr><td><b>Order</b></td><td><b>: ${tna.order_code}</b></td></tr>    
                <tr><td><b>Style No</b></td><td><b>: ${tna.stl_no}</b></td></tr>    
                <tr><td><b>Buyer</b></td><td><b>: ${tna.b_name}</b></td></tr>    
                <tr><td><b>Quantity</b></td><td><b>: ${tna.order_qty}</b></td></tr>    
                <tr><td><b>Delivery Date</b></td><td><b>: ${tna.order_delivery_date}</b></td></tr>    
            </tbody>
        </table>`;
    if(template.type == 3)
    {
        html += '<p class="text-center font-weight-bolder">Booking No: #202244</p>';
    }else if(template.type == 4)
    {
        html += '<p class="text-center font-weight-bolder">LC No: I3984893883</p>';
    }else if(template.type == 5)
    {
        html += '<p class="text-center font-weight-bolder">Shipment No: #984893883</p>';
    }else if(template.type == 7)
    {
        html += '<p class="text-center font-weight-bolder">Tracking No: #984893883</p>';
    }

    $('#tna_action_update_form #information-section').empty().html(html);

    if(template.type == 2)
    {
        if(template.action_status == 0)
        {
            msg = '<h4 class="text-center font-weight-bolder">Order costing not done yet.</h4>';
        }else if(template.action_status == 1)
        {
            msg = '<h4 class="text-success text-center font-weight-bolder">Order costing done.</h4>';
        }
        $('#tna_action_update_form #history-section').html(msg);
    }
    if(library_type.includes(parseFloat(template.type))){ // '5'='Fabric Ship', '6'='Fabric Inhouse'

        $("#tna_action_update_form #history-section").html(loaderContent);
        $.ajax({
            url: "{{ url('merch/time_action/stage_history') }}/"+template.action_id,
            type: "GET",
            success: function(response){
                $("#tna_action_update_form #history-section").empty().html(response);
            }
        });
    }
    $('#tna_action_update_modal').modal({
        keyboard: false,
        backdrop: 'static',
    });
    $('#tna_action_update_modal .modal-title').html(template.tna_lib_action);
}
</script>
@endpush