<div class="iq-card-body em-card-body p-3">
   @if(count($styles) > 0 || count($orders) > 0 || count($purchaseOrders) > 0)
      @if(count($styles) > 0)
      <h5  class=" p-2 font-weight-bolder text-uppercase">Style</h5>
      <ul class="emp-lists m-0 p-0">
         @foreach($styles as $key => $style)
         <li class="mb-2 p-2">
            <a class="d-flex  align-items-center" href="{{url('merch/style/style_profile/')}}/{{$style->stl_id}}">
               <div class="user-img img-fluid"><img src="{{style_picture($style)}}" alt="story-img" class="rounded-sm avatar-40"></div>
               <div class="media-support-info ml-3">
                  <h6>{{$style->stl_no}}</h6>
                  <p class="mb-0 font-size-12">{{$buyerList[$style->mr_buyer_b_id]}}</p>
               </div>
            </a>
         </li> 
         @endforeach                           
      </ul>
      {{-- <a href="{{ url('/search') }}/?search={{$keyword}}" class="btn btn-primary d-block mt-3"><i class="ri-add-line"></i> View All results </a> --}}
      
      @endif
      @if(count($orders) > 0)
      <h5  class=" p-2 font-weight-bolder text-uppercase">Order</h5>
      <ul class="emp-lists m-0 p-0">
         @foreach($orders as $key => $order)
         <li class="mb-2 p-2">
            <a class="d-flex  align-items-center" href="{{url('merch/orders/'.$order->order_id.'?view_type=search')}}">
               
               <div  class="bg-success rounded-sm" style="width: 35px; height: 35px;color:white;font-size:14px;display: flex;justify-content: center;align-items: center;">
                  {{'O'}}
            </div>
               <div class="media-support-info ml-3">
                  <h6>{{$order->order_code}}</h6>
                  <p class="mb-0 font-size-12">{{$order->stl_no}}</p>
               </div>
            </a>
         </li> 
         @endforeach                           
      </ul>
      {{-- <a href="{{ url('/search') }}/?search={{$keyword}}" class="btn btn-primary d-block mt-3"><i class="ri-add-line"></i> View All results </a> --}}
      
      @endif
      @if(count($purchaseOrders) > 0)
      <h5  class=" p-2 font-weight-bolder text-uppercase">Po</h5>
      <ul class="emp-lists m-0 p-0">
         @foreach($purchaseOrders as $key => $po)
         <li class="mb-2 p-2">
            <a class="d-flex  align-items-center" href="{{url('merch/po-profile/')}}/{{$po->po_id}}">
               <div  class="bg-primary rounded-sm" style="width: 35px; height: 35px;color:white;font-size:14px;display: flex;justify-content: center;align-items: center;">
                  {{'P'}}
            </div>
               <div class="media-support-info ml-3">
                  <h6>{{$po->po_no}}</h6>
                  <p class="mb-0 font-size-12">{{$po->order_code}}</p>
               </div>
            </a>
         </li> 
         @endforeach                           
      </ul>
      {{-- <a href="{{ url('/search') }}/?search={{$keyword}}" class="btn btn-primary d-block mt-3"><i class="ri-add-line"></i> View All results </a> --}}
      
      @endif
   @else
   <p class="p-0 text-center">No result found!</p>
   @endif
</div>