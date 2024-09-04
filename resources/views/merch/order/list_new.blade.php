@extends('merch.layout')
@section('title', 'Order List')

@push('css')
  <style>
    a[href]:after { content: none !important; }
    thead {display: table-header-group;}
    th{
        font-size: 12px;
        font-weight: bold;
    }
    
    #example th:nth-child(2) input{
      width: 80px !important;
    }
    #example th:nth-child(4) input{
      width: 46px !important;
    }
    #example th:nth-child(3) select{
      width: 55px !important;
    }
    #example th:nth-child(5) input{
      width: 70px !important;
    }
    
    #example th:nth-child(6) input, #example th:nth-child(7) input{
      width: 55px !important;
    }
    #example th:nth-child(8) input{
      width: 150px !important;
    }
    #example th:nth-child(9) input{
      width: 50px !important;
    }
    #example th:nth-child(10) input{
      width: 60px !important;
    }
    #example th:nth-child(11) input, #example th:nth-child(12) input{
      width: 70px !important;
    }
    .text-warning {
        color: #c49090!important;
    }
    table.dataTable thead>tr>td.sorting, table.dataTable thead>tr>td.sorting_asc, table.dataTable thead>tr>td.sorting_desc, table.dataTable thead>tr>th.sorting, table.dataTable thead>tr>th.sorting_asc, table.dataTable thead>tr>th.sorting_desc {
        padding-right: 16px;
    }
    .dropdown-menu{
      min-width: 60px !important;
    }

    .dropdown-toggle::after{
      display: none;
      content: "none";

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
                  <a href="#">Merchandising</a>
              </li>
              <li>
                  <a href="#">Order</a>
              </li>
              <li class="active">Order List</li>
              <li class="top-nav-btn">
                @if(auth()->user()->hasRole('Developer') || auth()->user()->hasRole('Super Admin'))
                <a class="btn btn-sm btn-success text-white" href="{{ url('merch/orders-activity') }}"><i class="las la-eye"></i> Order Activity</a>
                @endif
                <a class="btn btn-sm btn-primary text-white" href="{{ url('merch/orders/create') }}"><i class="las la-plus"></i> Create Order</a>
              </li>
          </ul><!-- /.breadcrumb -->

      </div>

        <div class="page-content">
            <div class="">
                <div class="panel panel-info">
                    <div class="panel-body">
                      <order-list
                        :unit_select_list="{{ json_encode($unitSelectList) }}"
                        :unit_list="{{ json_encode($unitList) }}"
                        :prod_unit_list="{{ json_encode($prodUnitList) }}"
                        :buyer_list="{{ json_encode($buyerList) }}"
                        :brand_list="{{ json_encode($brandList) }}"
                        :season_list="{{ json_encode($seasonList) }}"
                        :product_list="{{ json_encode($productList) }}"
                        :order_fob="{{ json_encode($orderFob) }}"
                        :order_po_qty="{{ json_encode($orderPoQty) }}"
                        :booking="{{ json_encode($booking) }}"
                        :edit_order="{{ json_encode($edit_order) }}"
                        :order_to_po="{{ json_encode($order_to_po) }}"
                        :bom_generate="{{ json_encode($bom_generate) }}"
                        :order_view="{{ json_encode($order_view) }}"
                        :costing_view="{{ json_encode($costing_view) }}"
                        :order_copy="{{ json_encode($order_copy) }}"
                        :unlock_order="{{ json_encode($unlock_order) }}"
                        :order_quick_view="{{ json_encode($order_quick_view) }}"
                        :order_costing="{{ json_encode($order_costing) }}"
                        :place_to_po="{{ json_encode($place_to_po) }}"
                        :order_bom_view="{{ json_encode($order_bom_view) }}"
                        :po_list="{{ json_encode($po_list) }}"
                        :booking_report="{{ json_encode($booking_report) }}"
                        :buyer_permission="{{ json_encode($buyerPermission) }}"
                        :lc_contract_no="{{ json_encode($lc_contract_no) }}"
                      />
                    </div>
                </div>
            </div>
        </div><!-- /.page-content -->
    </div>
</div>
<div class="modal right fade" id="right_modal_navbar" data-keyboard="false" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="right_modal_navbar">
  <div class="modal-dialog modal-lg navbar-modal" role="document" >
      <div class="modal-content">
          <div class="modal-header fixed-head">
              <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
                  <i class="las la-chevron-left"></i>
              </a>
              <h5 class="modal-title right-modal-title text-center" id="navbar-title-right"> &nbsp; </h5>
          </div>
          <div class="modal-body">
              <div class="modal-content-result row px-2" id="content-result"></div>
          </div>
      </div>
  </div>
</div>
@include('merch.common.right-modal')


<div class="modal fade apps-modal unlock-modal" id="operationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
  <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="height:auto;width: 45%;left: 15%; background: #fff;border-radius: 10px;min-height: 100px;">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
          <div class="content-area p-4">
            <form id="multi-file-upload-ajax" method="POST" action="javascript:void(0)"
                accept-charset="utf-8" enctype="multipart/form-data">
                @csrf
              <div class="col-md-12 text-center">
                <h5 class="font-weight-bold">Are you sure to unlock this (<span id="orderID"></span>) order</h5>
                <input type="hidden" id="unlock_order_id" name="order_id">
              </div>
              <hr>
              <div class="submit-invoice invoice-save-btn text-center">
                <button type="button" onclick="$('.unlock-modal').modal('hide');" class="btn btn-outline-danger mr-3"> <i class="lar la-times-circle"></i> Cancel</button> 
                <button type="button" onclick="unlockOrder()" class="btn btn-outline-success"> <i class="las la-check-circle"></i> Yes</button> 
              </div>

            </form>
          </div>

      </div>
  </div>
</div>

@include('common.drop-down-menu')

@endsection

@push('js')

<script type="text/javascript">
$(document).on('click', '.add-new', function() {
    type = $(this).data('type');
    
    var url = '';
    var id = $(this).data('orderid');
    if(type === 'Order Edit'){
      url = '/merch/orders/'+id+'/edit';
    }else if(type === 'Order View'){
      url = '/merch/orders/'+id;
    }else if(type === 'PO List'){
      url = '/merch/orders/order-wise-po-info/'+id;
    }else if(type === 'Booking Report'){
      url = '/merch/orders/order-wise-booking-list/'+id;
    }

    let orderCode = $(this).data('ordercode');
    let header = type;

    if(url !== ''){
      $('#right_modal_item').modal('show');
      $('#modal-title-right').html(header);
      $("#right_modal_item #content-result").html(loaderContent);
      $.ajax({
          type: "GET",
          data: { view_type: type },
          url: "{{ url('/')}}"+url,
          success: function(response)
          {
            // console.log(response);
            if(response !== 'error'){
              $('#right_modal_item #content-result').html(response);
              $('.filter').select2({
                  dropdownParent: $('#right_modal_item')
              });
            
            }else{
              $('#right_modal_item #content-result').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
            }
            if(type === 'Order Edit') {
              if($('#ord-type').val()=='2'){
                $("#size_section").show();
              }else{
                $("#size_section").hide();
              }
              setTimeout(setPCDDate, 1000);
            }
          },
          error: function (reject) {
            console.log(reject);
          }
      });
    }
});
$(document).on('change', '#delivery-date', function(){
    let date = $("#delivery-date").val();
    let cd = new Date(date);
    let day = cd.getDate();
    let exMaxDate = new Date(date);
    exMaxDate.setDate(exMaxDate.getDate() - 21);
    let maxPcd = moment(exMaxDate).format("YYYY-MM-DD");
    let exMinDate = new Date(date);
    exMinDate.setDate(exMinDate.getDate() - 75);
    let minPcd = moment(exMinDate).format("YYYY-MM-DD");
    let cMy = moment(new Date(date)).format("YYYY-MM");
    let pd = subtractMonths(new Date(date), 1);
    let pMy = moment(pd).format("YYYY-MM");

    let maxPcdForMonth = moment(exMaxDate).format("YYYY-MM");
	  let minPcdForMonth = moment(exMinDate).format("YYYY-MM");
    
    let mes = '[N.B. : Your PCD date should be the minimum '+minPcd+' and maximum '+maxPcd+', based on the order ex-factory date.]';
    if(date !== ''){
      if(day > 10){
        $('#year-month').val(cMy);
             maxPcdForMonth = cMy;
      }else{
        $('#year-month').val(pMy);
             maxPcdForMonth = pMy;
      }
      $("#pcd").val('');
      $("#pcd").attr('max', maxPcd);
      $("#pcd").attr('min', minPcd);

     if(exMinDate.getDate() >= 25) 
			{
			   minPcdForMonth = moment(addMonths(new Date(exMinDate), 1)).format("YYYY-MM");
			}
      $("#year-month").attr('readonly',false);
			$("#year-month").attr('max', maxPcdForMonth);
			$("#year-month").attr('min', minPcdForMonth);



      $("#pcd-nb").html(mes)
    }else{
      console.log('clear')
    }
    // checkResearvation();
});
function subtractMonths(date, months) {
    date.setMonth(date.getMonth() - months);
    return date;
}
function addMonths(date, months) {
	  date.setMonth(date.getMonth() + months);
	  return date;
}

function setPCDDate() {
   let date = $("#delivery-date").val();
    let cd = new Date(date);
    let day = cd.getDate();
    let exMaxDate = new Date(date);
    exMaxDate.setDate(exMaxDate.getDate() - 21);
    let maxPcd = moment(exMaxDate).format("YYYY-MM-DD");
    let exMinDate = new Date(date);
    exMinDate.setDate(exMinDate.getDate() - 75);
    let minPcd = moment(exMinDate).format("YYYY-MM-DD");
    let cMy = moment(new Date(date)).format("YYYY-MM");
    let pd = subtractMonths(new Date(date), 1);
    let pMy = moment(pd).format("YYYY-MM");

    let maxPcdForMonth = moment(exMaxDate).format("YYYY-MM");
	  let minPcdForMonth = moment(exMinDate).format("YYYY-MM");
    
    let mes = '[N.B. : Your PCD date should be the minimum '+minPcd+' and maximum '+maxPcd+', based on the order ex-factory date.]';
    if(date !== ''){
      if(day > 10){
        $('#year-month').val(cMy);
           maxPcdForMonth = cMy;
      }else{
        $('#year-month').val(pMy);
           maxPcdForMonth = pMy;
      }
         
     if(exMinDate.getDate() >= 25) 
			{
			   minPcdForMonth = moment(addMonths(new Date(exMinDate), 1)).format("YYYY-MM");
			   console.log(minPcdForMonth,);
			}

      $("#year-month").attr('readonly',false);
			$("#year-month").attr('max', maxPcdForMonth);
			$("#year-month").attr('min', minPcdForMonth);

      $("#pcd").attr('max', maxPcd);
      $("#pcd").attr('min', minPcd);
      $("#pcd-nb").html(mes)
    }else{
      console.log('clear')
    }
}

$(document).on('change','#unit-name, #year-month, #reference-no,#order_qty, #delivery-date,#pcd,#ord-type,#product-no', function(){
  let currentUnit = $('#current-unit').val();
  let changedUnit = $('#unit-name').val();
  if(changedUnit !== ''){
    let buyer = $('#buyer-id').val();
    let styleId = $('#style-id').val();
    let yearMonth = $('#year-month').val();
    let oQty = $('#order_qty').val();
    let result = yearMonth.split('-');
    let orderYear = result[0];
    let orderMonth = result[1];
    let resQty = 0;
    if( currentUnit !== changedUnit){
      $('#unit-change-status').val(1);
    }else{
      $('#unit-change-status').val(0);
    }
    $.ajax({
       url: "{{url('merch/check-reservation-for-unit-change')}}",
        type: "POST",
        data:{
          buyer_id:buyer,
          unit_id:changedUnit,
          style_id: styleId,
          year:orderYear,
          month:orderMonth,
          _token:"{{ csrf_token() }}"
        },
        dataType: 'json',
        success: function(data){
          console.log(data,yearMonth)
          if(yearMonth === data.resYarMonth){
            resQty = data.resQty + oQty;
          }else{
            resQty = data.resQty;
          }
          if(resQty != 0){
            let changedUnitResQty = parseFloat(resQty);
            $("#res-quantity").val(changedUnitResQty);
            $("#res-id").val(data.res_id);
          }else{
            $("#res-quantity").val(0);
            $("#res-id").val(0);
            $.notify("No Reservation. Please Create Reservation first!!", 'error');
          }
            
        },
        error: function(error)
        {
          console.log(error)
        }
    });
  }
});
// data table
var dt;
$(document).ready(function(){ 
    var searchable = [1,3,4,5,6,7,8,9,10,11];
    var selectable = [2];
    var exportColName = ['Sl','Order No','Unit','Buyer', 'Brand', 'Season', 'Product Type','Style No','Order Qty.', 'Order Year Month', 'Delivery Date', 'PCD', 'FOB'];
    var dropdownList = {
        '2' :[@foreach($unitList as $e) <?php echo "'$e'," ?> @endforeach]
        // '4' :[@foreach($buyerList as $e) <?php echo "'$e'," ?> @endforeach],
        // {{-- '5' :[@foreach($brandList as $e) <?php echo "'$e'," ?> @endforeach], --}}
        // {{-- '5' :[@foreach($seasonList as $e) <?php echo "'$e'," ?> @endforeach], --}}
        
    };

    var exportCol = [0,1,2,3,4,5,6,7,8,9,10,11,12];
    dt = $('#example').DataTable({
        order: [], //reset auto order
        lengthMenu: [[15, 25, 50, 100, -1], [15, 25, 50, 100, "All"]],
        processing: true,
        language: {
          processing: '<i class="fa fa-spinner fa-spin orange bigger-500" style="font-size:60px;margin-top:50px;z-index:100;"></i>'
        },
        responsive: true,
        serverSide: true,
        pagingType: "full_numbers", 
        ajax: {
           url: '{!! url("merch/orders-list-data") !!}',
           type: "POST",
           headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
           } 
        }, 
        dom: "lBftrip",
        buttons: [   
          {
              extend: 'csv', 
              className: 'btn btn-sm btn-success',
              title: 'Order list',
              header: true,
              footer: false,
              exportOptions: {
                  columns: exportCol,
                  format: {
                      header: function ( data, columnIdx ) {
                          return exportColName[columnIdx];
                      }
                  }
              },
              "action": allExport,
              messageTop: ''
          }, 
          {
              extend: 'excel', 
              className: 'btn btn-sm btn-warning',
              title: 'Order list',
              header: true,
              footer: false,
              exportOptions: {
                  columns: exportCol,
                  format: {
                      header: function ( data, columnIdx ) {
                          return exportColName[columnIdx];
                      }
                  }
              },
              "action": allExport,
              messageTop: ''
          }, 
          {
              extend: 'pdf', 
              className: 'btn btn-sm btn-primary', 
              title: 'Order list',
              header: true,
              footer: false,
              exportOptions: {
                  columns: exportCol,
                  format: {
                      header: function ( data, columnIdx ) {
                          return exportColName[columnIdx];
                      }
                  }
              },
              "action": allExport,
              messageTop: ''
          }, 
          {
              extend: 'print', 
              className: 'btn btn-sm btn-default',
              title: '',
              header: true,
              footer: false,
              exportOptions: {
                  columns: exportCol,
                  format: {
                      header: function ( data, columnIdx ) {
                          return exportColName[columnIdx];
                      }
                  }
              },
              "action": allExport,
              messageTop: customReportHeader('Order list', { })
          } 
        ],
        columns: [  
            { data: 'DT_RowIndex', name: 'DT_RowIndex' },
            { data: 'order_code', name: 'order_code' },
            { data: 'hr_unit_name', name: 'hr_unit_name' },
            { data: 'b_name',  name: 'b_name' },
            { data: 'br_name', name: 'br_name' },
            { data: 'se_name', name: 'se_name' },
            { data: 'prd_type_name', name: 'prd_type_name' },
            { data: 'stl_no', name: 'stl_no' },
            { data: 'order_qty', name: 'order_qty' },
            { data: 'ord_year_month', name: 'ord_year_month' },
            { data: 'order_delivery_date', name: 'order_delivery_date' },
            { data: 'pcd', name: 'pcd' },
            { data: 'fob', name: 'fob' },
            { data: 'order_type_name', name: 'order_type_name' },
            { data: 'costing_status', name: 'costing_status' },
            { data: 'po_status', name: 'po_status' },
            // { data: 'status', name: 'status' },
            { data: 'action', name: 'action', orderable: false, searchable: false },

        ],
        createdRow: (row, data, dataIndex, cells) => {
                // $(cells[10]).addClass([data.po_status_color,'text-center']);
                // $(cells[10]).addClass([data.costing_status_color,'text-center']);
                // $(cells[12]).addClass([data.status_color,'text-center']);
                $(cells[10]).addClass('text-center');
                $(cells[13]).addClass('text-center');
            },

        initComplete: function () {   
            var api =  this.api();

            // Apply the search 
            api.columns(searchable).every(function () {
                var column = this; 
                var input = document.createElement("input"); 
                input.setAttribute('placeholder', $(column.header()).text());
                input.setAttribute('style', 'width: 120px; height:25px; border:1px solid whitesmoke;');

                $(input).appendTo($(column.header()).empty())
                .on('keyup', function (e) {
                    if(e.keyCode == 13){
                        column.search($(this).val(), false, false, true).draw();
                    }
                    // column.search($(this).val(), false, false, true).draw();
                });

                $('input', this.column(column).header()).on('click', function(e) {
                    e.stopPropagation();
                });
            });
            api.columns(selectable).every( function (i, x) {
                var column = this;

                var select = $('<select style="width: 140px; height:25px; border:1px solid whitesmoke; font-size: 12px; font-weight:bold;"><option value="">'+$(column.header()).text()+'</option></select>')
                    .appendTo($(column.header()).empty())
                    .on('change', function(e){
                        var val = $.fn.dataTable.util.escapeRegex(
                            $(this).val()
                        );
                        
                        column.search(val ? '^'+val+'$' : '', true, false ).draw();
                        column.search(val ? val.toUpperCase().replace("'S","").replace( /&/g, '&amp;' ): '', true, false ).draw();
                        e.stopPropagation();
                    });

                $.each(dropdownList[i], function(j, v) {
                    select.append('<option value="'+v+'">'+v+'</option>')
                });
            // }, 1000);
            });
        }
   });
  
  dt.on( 'draw', function () {
    var totalRaw = dt.rows().count();
    if(totalRaw < 3){
      $('tr td:nth-child(16) .dropdown-menu').each(function (){
        $(this).addClass('dropdown-inline-flex')
      })
    }else{
      $('tr td:nth-child(16) .dropdown-menu').each(function (){
        $(this).removeClass('dropdown-inline-flex')
      })
    }
  });
}); 
$(document).on('click', '#itemBtn', function(event) {
  $("#app-loader").show();
  var curStep = jQuery(this).closest("#itemForm"),
    curInputs = curStep.find("input[type='text'], input[type='number'],input[type='hidden'],input[type='date'], input[type='month'],input[type='checkbox'],input[type='radio'],textarea,select"),
    isValid = true;
    
  $(".form-group").removeClass("has-error");
  for (var i = 0; i < curInputs.length; i++) {
    if (!curInputs[i].validity.valid) {
      isValid = false;
      $(curInputs[i]).closest(".form-group").addClass("has-error");
    }
  }
  var verb = 'POST';
  var pageType = $("#page-type").val();
  if(pageType === 'order-update'){
    var orderId = $("#order-id").val();
    var resQty = $("#res-quantity").val();
    var poQty = $("#po-qty").val();
    var orderQty = $("#order_qty").val();
    if(parseFloat(poQty) > parseFloat(orderQty)){
      $("#order_qty").notify('Total PO Quantity '+poQty, 'error');
      $("#app-loader").hide();
      return false;
    }
    if(($('#buyer-id').val()!= '140') && parseFloat(orderQty) > parseFloat(resQty)){
      $("#order_qty").notify('Reservation balance '+resQty+' is less than order quantity', 'error');
      $("#app-loader").hide();
      return false;
    }
    var url = '/merch/orders/'+orderId;
  }
  
  if (isValid){
     $.ajax({
        type: verb,
        url: url,
        data: curInputs.serialize(), // serializes the form's elements.
        success: function(response)
        {
          $("#app-loader").hide();
          // console.log(response)
          $.notify(response.message, response.type);
          if(response.type === 'success'){
              $('.close').click();
              if (response.updatedData && response.updatedData.id) {
                const orderTypeMap = {
                  "1": "Bulk",
                  "2": "Sample",
                  "3": "Combine",
                  "4": "Chemical",
                  "5": "SMS"
                };
                const order_type = orderTypeMap[response.updatedData.order_type] || '';
                $('#id_' + response.updatedData.id + ' .order_qty').html(response.updatedData.order_qty);
                $('#id_' + response.updatedData.id + ' .pcd').html(response.updatedData.pcd);
                $('#id_' + response.updatedData.id + ' .order_delivery_date').html(response.updatedData.order_delivery_date);
                $('#id_' + response.updatedData.id + ' .order_type').html(order_type);
                $('#id_' + response.updatedData.id + ' .unit_id').html(response.updatedData.unit_name);
                $('#id_' + response.updatedData.id + ' .prod_unit').html(response.updatedData.prod_unit_name);
              }
          }else{
            if(typeof response.error_type !== 'undefined'){
              if(response.error_type === 'pcd'){
                $("#pcd").notify(response.short_message, response.type);
              }
            }
          } 
        },
        error: function (reject) {
          $("#app-loader").hide();
          if( reject.status === 400) {
              var data = $.parseJSON(reject.responseText);
              $.notify(data.message, data.type);
          }else if(reject.status === 422){
            var data = $.parseJSON(reject.responseText);
            var errors = data.errors;
            // console.log(errors);
            for (var key in errors) {
              var value = errors[key];
              $.notify(value[0], 'error');
            }
             
          }
        }
     });
  }else{
      $("#app-loader").hide();
      $.notify("Some field are required", 'error');
  }
});
function showApprovalHistory(order_id,history_type) //
{
    $("#right-modal-title").html('Order Costing Approval History');
    $('#right_modal_navbar').modal('show');
    $("#right_modal_navbar #content-result").html(loaderContent);
    $.ajax({
        url: "{{ url('merch/orders/approval-history') }}/"+order_id+'/'+history_type,
        type: "GET",
        success: function(response){
            $("#right_modal_navbar #content-result").empty().html(response);
        }
    });
}

function showUnlockOrderModal(order_id)
{
  $('#orderID').text(order_id);
  $('#unlock_order_id').val(order_id);
  $('.unlock-modal').modal({
    keyboard: false,
        backdrop: 'static',
  });
  
}

function unlockOrder()
{
  if($('#unlock_order_id').val())
  {
    $.ajax({
        url: "{{ url('merch/orders/unlock-order') }}/"+$('#unlock_order_id').val(),
        type: "GET",
        success: function(response){
            if(response.status == 'success')
            {
              $('#orderID').text('');
              $('#unlock_order_id').val('');
              $('.unlock-modal').modal('hide');
              dt.ajax.reload(null, false);
            }
            $.notify(response.message,response.status);
        }
    });
  }
}
function checkOrderType(){
  if($('#ord-type').val()=='2'){
    $("#size_section").show();
    $('#size_qty_modal_item').modal('show');
  }else{
    $("#size_section").hide();
  }
  
}
@if(!empty(Request::get('view')))
var orderId = "{{ Request::get('view') }}";
setTimeout(function(){
  $("#order-view-"+orderId+".add-new").click();
}, 1000)
@endif
</script>
@endpush