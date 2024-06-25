@extends('merch.layout')
@section('title', 'Style List')
@section('main-content')
@push('css')
  <style>
    a[href]:after { content: none !important; }
    thead {display: table-header-group;}
    th{
        font-size: 12px;
        font-weight: bold;
    }

    #example th:nth-child(3) input{
      width: 90% !important;
    }
    #example th:nth-child(5) input{
      width: 90% !important;
    }
    #example th:nth-child(4) input{
      width: 90% !important;
    }
    #example th:nth-child(6) input{
      width: 80px !important;
    }
    /*#example th:nth-child(12) select{
      width: 120px !important;
    }*/
    #example th:nth-child(7) input{
      width: 90% !important;
    }
    #example th:nth-child(8) input{
      width: 90% !important;
    }
    #example th:nth-child(9) input{
      width: 50px !important;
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
    li.style-notice-main::before {
      display: none;
    }
    strong.style-notice, strong.style-notice a, strong.style-notice i {
      display: inline-block;
      font-size: 14px;
    }
</style>
@endpush
  <div class="main-content">
      <div class="main-content-inner">
          <div class="col">
              <div class="breadcrumbs ace-save-state" id="breadcrumbs">
                  <ul class="breadcrumb">
                      <li>
                          <i class="ace-icon fa fa-home home-icon"></i>
                          <a href="#">Merchandising</a>
                      </li>
                      <li>
                          <a href="#">Style</a>
                      </li>
                      <li class="active">Style List</li>
                      <li class="style-notice-main active text-center" style="flex-grow: 1; text-align: center;">
                        <strong class="style-notice text-danger">
                        <i class="las la-quote-left"></i> New version released of style list. If you get any issue on this version <a class="text-primary" style="text-decoration: underline;" href="{{ url('merch/style/style_list_new') }}">click here</a>
                        to show previous version <i class="las la-quote-right"></i>
                        </strong>
                      </li>
                      <li class="top-nav-btn">
                        <a class="btn btn-sm btn-primary" href="{{ url('merch/style/create') }}" data-toggle="tooltip" data-placement="top" title=""
                        data-original-title="New Style"><i class="las la-plus"></i></a>
                        </li>
                  </ul><!-- /.breadcrumb -->

              </div>

              <div class="panel">

                <div class="panel-body">
                  <div class="style_section">

                    <div class="worker-list">
                      <style-list
                        :product_list="{{ json_encode($productList) }}"
                        :season_list="{{ json_encode($seasonList) }}"
                        :buyer_list="{{ json_encode($buyerList) }}"
                        :brand_list="{{ json_encode($brandList) }}"
                        :style_fob="{{ json_encode($styleFob) }}"
                        :agents="{{ json_encode($agents) }}"
                        :edit_style="{{ json_encode($edit_style) }}"
                        :place_to_order="{{ json_encode($place_to_order) }}"
                        :style_costing="{{ json_encode($style_costing) }}"
                        :bom_generate="{{ json_encode($bom_generate) }}"
                        :style_view="{{ json_encode($style_view) }}"
                        :style_unlock="{{ json_encode($style_unlock) }}"
                        :style_copy="{{ json_encode($style_copy) }}"
                        :style_bom_view="{{ json_encode($style_bom_view) }}"
                        :style_profile="{{ json_encode($style_profile) }}"
                        :order_list="{{ json_encode($order_list) }}"
                      />
                    </div>
                  </div>
                </div>
              </div>
          </div>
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
<div class="modal fade apps-modal unlock-modal" id="operationModal" tabindex="-1" role="dialog" aria-labelledby="appsModalLabel" aria-hidden="true" data-backdrop="false" >
  <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content" style="height:auto;width: 45%;left: 15%;border-radius: 10px;min-height: 100px;">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i></button>
          <div class="content-area p-4">
            <form id="multi-file-upload-ajax" method="POST" action="javascript:void(0)"
                accept-charset="utf-8" enctype="multipart/form-data">
                @csrf
              <div class="col-md-12 text-center">
                <h5 class="font-weight-bold">Are you sure to unlock this (<span id="styleID"></span>) style</h5>
                <input type="hidden" id="unlock_style_id" name="style_id">
              </div>
              <hr>
              <div class="submit-invoice invoice-save-btn text-center">
                <button type="button" onclick="$('.unlock-modal').modal('hide');" class="btn btn-outline-danger mr-3"> <i class="lar la-times-circle"></i> Cancel</button> 
                <button type="button" onclick="unlockStyle()" class="btn btn-outline-success"> <i class="las la-check-circle"></i> Yes</button> 
              </div>

            </form>
          </div>

      </div>
  </div>
</div>

@include('merch.common.right-modal')

@include('common.drop-down-menu')

<div class="modal right fade" id="right_modal_child" tabindex="-1" role="dialog" aria-labelledby="right_modal_child">
  <div class="modal-dialog modal-lg right-modal-width" role="document" > 
    <div class="modal-content">
      <div class="modal-header">
        <a class="view prev_btn" data-toggle="tooltip" data-dismiss="modal" data-placement="top" title="" data-original-title="Back">
          <i class="las la-chevron-left"></i>
        </a>
        <h5 class="modal-title right-modal-title text-center" id="modal-title-right-child"> &nbsp; </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="modal-content-result-child" id="content-result-child"></div>

      </div>
      
    </div>
  </div>
</div>
@push('js')

<script type="text/javascript">

var dt;
$(document).ready(function(){
    var searchable = [2,3,4,5,6,7,8];
    var selectable = [11];
    var dropdownList = {
      '11':['pending', 'IE Incomplete', 'Approval Process', 'Costing Approved', 'Costing Rejected', 'Incomplete']
    };
    var exportColName = ['Sl','Image','Product Type','Style Reference 1', 'Season', 'Buyer','Brand','Style Reference 2','Sewing SMV','FOB','Local Agent'];
    // var dropdownList = {

    //     '5' :[@foreach($buyerList as $e) <?php echo "\"$e\"," ?> @endforeach],
    //     //'5' :[@foreach($seasonList as $e) <?php echo "\"$e\"," ?> @endforeach]
    // };
    var exportCol = [0,1,2,3,4,5,6,7,8,9,10];
    dt = $('#example').DataTable({
        responsive: true,
          order: [], //reset auto order
          processing: true,
          language: {
              processing: '<i class="fa fa-spinner fa-spin orange bigger-500" style="font-size:60px;margin-top:50px;z-index:100;"></i>'
          },
          responsive: true,
          serverSide: true,
          pagingType: "full_numbers",
          ajax: {
               url: '{!! url("merch/style/style_list_data") !!}',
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
                  title: 'Style list',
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
                  title: 'Style list',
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
                  title: 'Style list',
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
                  messageTop: customReportHeader('Style list', { })
              }
          ],
          columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex' },
                {data: 'stl_img_link', name: 'stl_img_link'},
                // {data: 'stl_type',  name: 'stl_type'},se_name
                {data: 'prd_type_name',  name: 'prd_type_name'},
                {data: 'stl_no', name: 'stl_no'},
                {data: 'se_name', name: 'se_name'},
                {data: 'b_name', name: 'b_name'},
                {data: 'br_name', name: 'br_name'},
                {data: 'stl_product_name',  name: 'stl_product_name'},
                {data: 'stl_smv', name: 'stl_smv'},
                {data: 'agent_fob', name: 'agent_fob'},
                {data: 'agent_name', name: 'agent_name'},
                {data: 'status', name: 'status'},
                // {data: 'status_with_color', name: 'status_with_color'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
                // {data: 'hidden_action', name: 'hidden_action', visible: false},
            ],

            createdRow: (row, data, dataIndex, cells) => {
                $(cells[11]).addClass(data.status_color);
                $(cells[11]).addClass('text-center');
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
                    .on('keyup', function () {
                        column.search($(this).val(), false, false, true).draw();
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
        $('tr td:nth-child(13) .dropdown-menu').each(function (){
          $(this).addClass('dropdown-inline-flex')
        })
      }else{
        $('tr td:nth-child(13) .dropdown-menu').each(function (){
          $(this).removeClass('dropdown-inline-flex')
        })
      }
    });
});

function showCostingApprovalHistory(stl_id) //
{
    $("#right-modal-title").html('Style Costing Approval History');
    $('#right_modal_navbar').modal('show');
    $("#content-result").html(loaderContent);
    $.ajax({
        url: "{{ url('merch/style/style-costing-history') }}/"+stl_id,
        type: "GET",
        success: function(response){
            $("#content-result").empty().html(response);
        }
    });
}
function showUnlockStyleModal(style_id)
{
  $('#styleID').text(style_id);
  $('#unlock_style_id').val(style_id);
  $('.unlock-modal').modal({
    keyboard: false,
        backdrop: 'static',
  });
  
}

function unlockStyle()
{
  if($('#unlock_style_id').val())
  {
    $.ajax({
        url: "{{ url('merch/style/unlock-style') }}/"+$('#unlock_style_id').val(),
        type: "GET",
        success: function(response){
            if(response.status == 'success')
            {
              $('#styleID').text('');
              $('#unlock_style_id').val('');
              $('.unlock-modal').modal('hide');
              dt.ajax.reload(null, false);
            }
            $.notify(response.message,response.status);
        }
    });
  }
}

$(document).on('click', '.add-new', function() {
    type = $(this).data('type');
    var url = '';
    var id = $(this).data('stlid');
    if(type === 'Order List'){
      url = '/merch/style/style-wise-order-list/'+id;
    }
    if(url !== ''){
      $('#right_modal_item').modal('show');
      $('#modal-title-right').html(type);
      $("#right_modal_item #content-result").html(loaderContent);
      $.ajax({
          type: "GET",
          data: { view_type: type },
          url: "{{ url('/')}}"+url,
          success: function(response)
          {
            if(response !== 'error'){
              $('#right_modal_item #content-result').html(response);
              $('.filter').select2({
                  dropdownParent: $('#right_modal_item')
              });
            }else{
              $('#right_modal_item #content-result').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
            }
          },
          error: function (reject) {
            console.log(reject);
          }
      });
    }
});
$(document).on('click', '.add-new-child', function() {
    type = $(this).data('type');
    var url = '';
    var id = $(this).data('orderid');
    if(type === 'PO List'){
      url = '/merch/orders/order-wise-po-list/'+id;
    }
    if(url !== ''){
      $('#right_modal_child').modal('show');
      $('#modal-title-right-child').html(type);
      $("#right_modal_child #content-result-child").html(loaderContent);
      $.ajax({
          type: "GET",
          data: { view_type: type },
          url: "{{ url('/')}}"+url,
          success: function(response)
          {
            if(response !== 'error'){
              $('#right_modal_child #content-result-child').html(response);
              $('.filter').select2({
                  dropdownParent: $('#right_modal_child')
              });
            }else{
              $('#right_modal_child #content-result-child').html('<h4 class="text-center">Something wrong, please close and try again!</h4>');
            }
          },
          error: function (reject) {
            console.log(reject);
          }
      });
    }
});
</script>

@endpush
@endsection


