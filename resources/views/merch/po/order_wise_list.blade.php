@php  
  $getColor = material_color_by_id();
  $getCountry = country_by_id();
  $getPort = port_by_id();
  $productSize = size_by_id();
@endphp
<style>
  table.table {
    border-color: #dee2e6;
  }
</style>
<div class="panel panel-success">
    <div class="panel-body pb-2">
      {{-- order info --}}
      {{-- @include('merch.common.order_info') --}}
      {{-- size breakdown --}}
      <div class="size-breakdown-section">
        @if(count($getPoList) > 0)
          @php $totalPoQty = 0; $flagS = 0; @endphp
          @foreach($getPoList as $po)
            @php $flag = 0; $totalPoQty += $po->po_qty; @endphp
            <div class="row">
              <div class="col-sm-12 pr-0">
                <div class="iq-card">
                    
                    <div class="iq-card-body p-2">
                      
                      <div class="size-group">
                          <div class="row">
                            <div class="offset-sm-1 col-sm-10">
                              <ul class="speciality-list m-0 p-0 justify-content-between d-flex">
                                <li class="d-flex mb-2 align-items-center w-25-left">
                                  <div class="po-info img-fluid"><a href="#" class="iq-bg-primary"><i class="las la-shopping-basket"></i></a></div>
                                  <div class="media-support-info ml-3">
                                      <h6>PO Number</h6>
                                      <p class="mb-0">{{ $po->po_no }}</p>
                                  </div>
                                </li>
                                <li class="d-flex mb-2 align-items-center w-25-left">
                                  <div class="po-info img-fluid"><a href="#" class="iq-bg-warning"><i class="las la-palette"></i></a></div>
                                  <div class="media-support-info ml-3">
                                      <h6>Color</h6>
                                      <p class="mb-0">{{ $getColor[$po->clr_id]->clr_name??'' }}</p>
                                  </div>
                                </li>
                                <li class="d-flex mb-2 align-items-center w-25-left">
                                  <div class="po-info img-fluid"><a href="#" class="iq-bg-info"><i class="las la-globe"></i></a></div>
                                  <div class="media-support-info ml-3">
                                      <h6>Country & Port</h6>
                                      <p class="mb-0">{{ $getCountry[$po->po_delivery_country]->cnt_name??'' }} - {{ $getPort[$po->port_id]->port_name??'' }}</p>
                                  </div>
                                </li>
                                <li class="d-flex mb-2 align-items-center w-25-left">
                                  <div class="po-info img-fluid"><a href="#" class="iq-bg-success"><i class="las la-calendar"></i></a></div>
                                  <div class="media-support-info ml-3">
                                      <h6>Ex-fty Date</h6>
                                      <p class="mb-0">{{ custom_date_format($po->po_ex_fty )}}</p>
                                  </div>
                                </li>
                                <li class="d-flex mb-2 align-items-center w-25-left">
                                  <div class="po-info img-fluid"><a href="#" class="iq-bg-dark"><i class="las la-calendar"></i></a></div>
                                  <div class="media-support-info ml-3">
                                      <h6>PO Quantity</h6>
                                      <p class="mb-0">{{ $po->po_qty }}</p>
                                  </div>
                                </li>
                                
                            </ul>
                              <table class="table table-striped table-bordered table-head">
                                @if(isset($getPOSize[$po->po_id]))
                                @foreach($getPOSize[$po->po_id]->chunk(5) as $getSize)
                                <thead>
                                  @if($flag == 0)
                                    @php $flag = 1; @endphp
                                    <tr>
                                    @foreach($getSize as $size)
                                      <th>Size</th>
                                      <th>Quantity</th>
                                    @endforeach
                                    </tr>
                                  @endif
                                </thead>
                                <tbody>
                                  <tr>
                                    @foreach($getSize as $k => $qty)
                                    <td>{{ $productSize[$k]->mr_product_pallete_name }}</td>
                                    <td>
                                      {{ $qty }}
                                    </td>
                                    @endforeach
                                </tr>
                                </tbody>
                                @endforeach
                                @endif
                              </table>
                            </div>
                          </div>
                      </div>
                    </div>
                </div>
              </div>
              
            </div>
          @endforeach
          <div class="iq-card">
            <div class="iq-card-heading">
              <h4 class="text-center">Total Size Breakdown Summary</h4>
            </div>    
            <div class="iq-card-body p-2">
              
              <div class="size-group">
                  <div class="row">
                    <div class="offset-sm-1 col-sm-10">
                      <ul class="speciality-list m-0 p-0 justify-content-between d-flex">
                        <li class="d-flex mb-2 align-items-center w-25-left">
                          <div class="po-info img-fluid"><a href="#" class="iq-bg-primary"><i class="las la-shopping-basket"></i></a></div>
                          <div class="media-support-info ml-3">
                              <h6>Total PO</h6>
                              <p class="mb-0">{{ count($getPoList) }}</p>
                          </div>
                        </li>
                        <li class="d-flex mb-2 align-items-center w-25-left">
                              <div class="po-info img-fluid"><a href="#" class="iq-bg-info"><i class="las la-globe"></i></a></div>
                              <div class="media-support-info ml-3">
                                  <h6>Order Qty</h6>
                                  <p class="mb-0">{{ $order->order_qty }}</p>
                              </div>
                            </li>
                        <li class="d-flex mb-2 align-items-center w-25-left">
                          <div class="po-info img-fluid"><a href="#" class="iq-bg-dark"><i class="las la-calendar"></i></a></div>
                          <div class="media-support-info ml-3">
                              <h6>Total PO Quantity</h6>
                              <p class="mb-0">{{ $totalPoQty }}</p>
                          </div>
                        </li>
                        
                    </ul>
                      <table class="table table-striped table-bordered table-head">
                        @if(count($uniqueSizeQty) > 0)
                          @foreach($uniqueSizeQty->chunk(5) as $sizeqty)
                          <thead>
                            @if($flagS == 0)
                              @php $flagS = 1; @endphp
                              <tr>
                              @foreach($sizeqty as $s)
                                <th>Size</th>
                                <th>Quantity</th>
                              @endforeach
                              </tr>
                            @endif
                          </thead>
                          <tbody>
                            <tr>
                              @foreach($sizeqty as $k => $qty)
                              <td>{{ $productSize[$k]->mr_product_pallete_name }}</td>
                              <td>
                                {{ $qty }}
                              </td>
                              @endforeach
                          </tr>
                          </tbody>
                          @endforeach
                          @endif  
                      </table>
                    </div>
                  </div>
              </div>
            </div>
          </div>
          <br>
          {{-- Color wise summary --}}
          <div class="offset-sm-1 col-sm-10 text-center">
            <div class="iq-card-heading">
              <h4 class="text-center">Color Wise Breakdown Summary</h4>
            </div>
            <button type="button" class="btn btn-primary" id="excel"><i class="fa fa-excel">Excel</i></button>
            <br>
          </div>
          <div id="print-div">
            <div class="iq-card-heading d-none">
              <h4 class="text-center">Color Wise Breakdown Summary</h4>
            </div>
            @foreach($colorWiseSizeQty as $key => $cs1)
              <div class="iq-card">
                <div class="iq-card-body p-2">
                  <div class="size-group">
                    <div class="row">
                      <div class="offset-sm-1 col-sm-10">
                        <table class="table" border="1" width="100%" style="width:100%">
                            <tr>
                              <th><span style="color: #099fb0;">Color:</span> {{ $key }}</th>
                              <th><span style="color: #099fb0;">Total PO:</span> {{ $cs1->total_po }}</th>
                              <th><span style="color: #099fb0;">Total Quantity:</span> {{ $cs1->total_qty }}</th>
                            </tr>                    
                        </table>
                        <table class="table table-striped table-bordered table-head" border="1">
                          <thead>
                            <tr>
                              @for($i = 0; $i < 5; $i++) 
                                <th>Size</th>
                                <th>Quantity</th>
                              @endfor
                            </tr>
                          </thead>        
                          <tbody>
                            @php $colCount = 0; @endphp
                            @foreach($cs1->sizes as $item)
                                @if($colCount % 5 == 0)
                                    </tr><tr>
                                @endif
                                <td>{{ $item->size }}</td>
                                <td>{{ $item->size_qty }}</td>
                                @php
                                    $colCount++;
                                @endphp
                            @endforeach
                        </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <br />
            @endforeach
          </div>
        @else
          <h4 class="text-center">No PO Found! </h4>
        @endif
      </div>
    </div> 
</div>

<script>
  (function(global){
    $('#excel').click(function(){
        var url='data:application/vnd.ms-excel,' + encodeURIComponent($('#print-div').html()) 
        location.href=url
        return false
    });
  })(window);
</script>