@push('css')
    <style type="">
        .bs-popover-right > .arrow, .bs-popover-auto[x-placement^=right] > .arrow {
            top: 5%;
        }
        .popover {
            max-width: none;
        }

        .bs-popover-bottom > .arrow, .bs-popover-auto[x-placement^=bottom] > .arrow {
        left: 50%;
        }
    </style>
@endpush

<button type="button" class="btn btn-sm order-info" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="color: #089baa;font-weight: bold;"> Order Info </button>

<div class="popover bs-popover-bottom  popover-info-content" role="tooltip" id="popover-" x-placement="bottom"style="display:none;position: absolute; z-index: 5; left: 18.5%; width: auto;top: 15%;" >

    <div class="arrow-left" style=""></div>
    <h3 class="popover-header"> Order Information </h3>
    <div class="panel-body">
          <div class="row">
              <div class="col-sm-12">
                  <table class="table custom-font-table detailTable table-bordered" width="50%" cellpadding="0" cellspacing="0" border="0">
                      <tr>
                        <td>Internal Order No : <b>{{ (!empty($order->order_code)?$order->order_code:null) }}</b></td>
                        <td>PCD : <b>{{ $order->pcd }}</b></td>
                        <td>Order Quantity : <b>{{ (!empty($order->order_qty)?$order->order_qty:null) }}</b></td>
                        <td>Buyer : <b>{!! $getBuyer[$order->mr_buyer_b_id]->b_name??'' !!}</b></td>
                        <td>Reference No : <b>{{ (!empty($order->order_ref_no)?$order->order_ref_no:null) }}</b></td>
                      </tr>
                      <tr>
                        <td>Order Unit : <b>{{ $getUnit[$order->unit_id]['hr_unit_short_name']??'' }}</b></td>
                        <td>Prod Unit : <b>{{ $getUnit[$order->prod_unit]['hr_unit_short_name']??'' }}</b></td>
                        <td>Delivery Date: <b>{{ custom_date_format($order->order_delivery_date) }}</b></td>
                        <td>Season : <b>{!! isset($getSeason[$order->style->mr_season_se_id])?$getSeason[$order->style->mr_season_se_id]->se_name:'' !!} - {{ $order->style->stl_year??'' }}</b></td>
                        <td>Style No : <b>{!! $order->style->stl_no??'' !!}</b></td>
                      </tr>

                  </table>
              </div>

          </div>
        </div>
    
</div>

@push('js')
    <script>
        $(document).on("click", ".order-info", function(e) {
            $(this).parent().find('.popover-info-content').toggle(100);
            
        });
    </script>
@endpush
