<div class="col-md-12">
    <ul class="color-bar">
        <li><span class="color-label bg-success" onClick="toggleLightActiveInactive('success')" data-toggle="tooltip" data-placement="top" title="Complete" ></span></li>
        <li><span class="color-label bg-warning" onClick="toggleLightActiveInactive('warning')" data-toggle="tooltip" data-placement="top" title="Warning" ></span></li>
        <li><span class="color-label bg-danger" onClick="toggleLightActiveInactive('danger')" data-toggle="tooltip" data-placement="top" title="Late" ></span></li>
    </ul>
</div>
<div class="col-md-12">
    <div class="row">
        @if ($order_tna)
            <div class="col-md-12">
                <div class="col-md-12 pt-5">
                    <h4 class="order-title">ORDER ID: {{ $order_tna->order_code }} <br>Delivery Date: {{ date('d-m-Y',strtotime($order_tna->order_delivery_date)) }}</h4>
                </div>
                <div class="responsive-timeline mt-100 relative col-md-12 px-0">
                    @if (count($order_tna->libraries) > 0)
                       
                        @foreach ($order_tna->libraries as $key => $library)
                            @if ($key == 0)
                            <div class="line hline line_one mb-100 relative">
                                @if (count($library) > 0)
                                @php $counter = 0; $light_box_step_position =  count($library) > 5 ? 12.5 : 20;@endphp
                                @foreach ($library as $item)
                                
                                <div class="light-box" style="left:{{ $counter == 0 ? '0' : $counter * $light_box_step_position }}%;width:{{ $light_box_step_position }}%;">
                                    <div class="bulb bg-{{ $item->status }}" data-toggle="tooltip" data-placement="top" title="Click to see details" onClick="showTnaActionModal('{{ json_encode($order_tna) }}','{{ json_encode($item) }}')"></div>
                                    <div class="handle"></div>
                                    <div style="margin-top: 25px;text-align:center;">{{ $item->tna_lib_action }}</div>
                                    @if($item->action_status == 2)
                                        <div style="text-align:center;">@if($item->actual_date) Pre. @endif  Date: {{ date('d-m-Y',strtotime($item->stage_date)) }}</div>
                                        @if($item->actual_date)<div style="text-align:center;">New Date: {{ date('d-m-Y',strtotime($item->actual_date)) }}</div>@endif
                                    @else
                                        <div style="text-align:center;">Date: {{ date('d-m-Y',strtotime($item->stage_date)) }}</div>
                                        @if($item->late_status == 2 && $item->actual_date)
                                        <div style="text-align:center;">Changed Date: {{ date('d-m-Y',strtotime($item->actual_date)) }}</div>
                                        @endif
                                    @endif
                                    @if($item->complete_date)<div style="text-align:center;">Complete Date: {{ date('d-m-Y',strtotime($item->complete_date)) }}</div>@endif
                                    @if($item->action_status == 3)
                                    <div style="text-align:center;">Cancelled</div>
                                    @endif
                                </div>
                                @php $counter++; @endphp
                                @endforeach
                                @endif
                            </div>
                            @elseif ($key == 1) 
                            <div class="line vline line_two"></div>
                            <div class="line hline line_three mb-100 relative">
                                @if (count($library) > 0)
                                @php $counter = 0; $light_box_step_position =  count($library) > 5 ? 12.5 : 20;@endphp
                                @foreach ($library as $item)
                                
                                <div class="light-box" style="right:{{ $counter == 0 ? '0' : $counter * $light_box_step_position }}%;width:{{ $light_box_step_position }}%;">
                                    <div class="bulb bg-{{ $item->status }}" data-toggle="tooltip" data-placement="top" title="Click to see details"  onClick="showTnaActionModal('{{ json_encode($order_tna) }}','{{ json_encode($item) }}')"></div>
                                    <div class="handle"></div>
                                    <div style="margin-top: 25px;text-align:center;">{{ $item->tna_lib_action }}</div>
                                    @if($item->action_status == 2)
                                        <div style="text-align:center;">@if($item->actual_date) Pre. @endif  Date: {{ date('d-m-Y',strtotime($item->stage_date)) }}</div>
                                        @if($item->actual_date)<div style="text-align:center;">New Date: {{ date('d-m-Y',strtotime($item->actual_date)) }}</div>@endif
                                    @else
                                        <div style="text-align:center;">Date: {{ date('d-m-Y',strtotime($item->stage_date)) }}</div>
                                        @if($item->late_status == 2 && $item->actual_date)
                                        <div style="text-align:center;">Changed Date: {{ date('d-m-Y',strtotime($item->actual_date)) }}</div>
                                        @endif
                                    @endif
                                    @if($item->complete_date)<div style="text-align:center;">Complete Date: {{ date('d-m-Y',strtotime($item->complete_date)) }}</div>@endif
                                    @if($item->action_status == 3)
                                    <div style="text-align:center;">Cancelled</div>
                                    @endif
                                </div>
                                @php $counter++; @endphp
                                @endforeach
                                @endif
                            </div>
                            @elseif ($key == 2)
                            <div class="line vline line_four"></div>
                            <div class="line hline line_five mb-100 relative">
                                @if (count($library) > 0)
                                @php $counter = 0; $light_box_step_position =  count($library) > 5 ? 12.5 : 20;@endphp
                                @foreach ($library as $item)
                                
                                <div class="light-box" style="left:{{ $counter == 0 ? '0' : $counter * $light_box_step_position }}%;width:{{ $light_box_step_position }}%;">
                                    <div class="bulb bg-{{ $item->status }}" data-toggle="tooltip" data-placement="top" title="Click to see details" onClick="showTnaActionModal('{{ json_encode($order_tna) }}','{{ json_encode($item) }}')"></div>
                                    <div class="handle"></div>
                                    <div style="margin-top: 25px;text-align:center;">{{ $item->tna_lib_action }}</div>
                                    @if($item->action_status == 2)
                                        <div style="text-align:center;">@if($item->actual_date) Pre. @endif  Date: {{ date('d-m-Y',strtotime($item->stage_date)) }}</div>
                                        @if($item->actual_date)<div style="text-align:center;">New Date: {{ date('d-m-Y',strtotime($item->actual_date)) }}</div>@endif
                                    @else
                                        <div style="text-align:center;">Date: {{ date('d-m-Y',strtotime($item->stage_date)) }}</div>
                                        @if($item->late_status == 2 && $item->actual_date)
                                        <div style="text-align:center;">Changed Date: {{ date('d-m-Y',strtotime($item->actual_date)) }}</div>
                                        @endif
                                    @endif
                                    @if($item->complete_date)<div style="text-align:center;">Complete Date: {{ date('d-m-Y',strtotime($item->complete_date)) }}</div>@endif
                                    @if($item->action_status == 3)
                                    <div style="text-align:center;">Cancelled</div>
                                    @endif
                                </div>
                                @php $counter++; @endphp
                                @endforeach
                                @endif
                            </div>
                            @endif
                        
                        @endforeach 
                        
                    @else
                    <div class="text-center text-danger" style="position: absolute;top: -30px;text-align: center;width: 100%;font-size:16px; font-weight:bold;">This order has no tracking record.</div>
                    <div class="line hline line_one mb-100 relative"></div>
                    @endif
                </div>
            </div>
        @endif
    
    </div>
</div>