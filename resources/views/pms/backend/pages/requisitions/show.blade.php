<div class="col-md-12">
    <div class="panel panel-info">
        <div class="col-lg-12 invoiceBody">
            <div class="invoice-details mt25 row">
                <div class="well col-6">
                    <ul class="list-unstyled mb0">
                        <li><strong>{{__('Name') }} :</strong> {{isset($requisition->relUsersList->name)?$requisition->relUsersList->name:''}}</li>
                        <li><strong>{{__('Employee Unit')}} :</strong> {{isset($requisition->relUsersList->employee->unit->hr_unit_short_name)?$requisition->relUsersList->employee->unit->hr_unit_short_name:''}}</li>
                        <li><strong>{{__('Location')}} :</strong> {{isset($requisition->relUsersList->employee->location->hr_location_name)?$requisition->relUsersList->employee->location->hr_location_name:''}}</li>
                        <li><strong>{{__('Department')}} :</strong> {{isset($requisition->relUsersList->employee->department->hr_department_name)?$requisition->relUsersList->employee->department->hr_department_name:''}}</li>
                    </ul>
                </div>
                <div class="col-6">
                    <ul class="list-unstyled mb0 pull-right">

                        <li><strong>{{__('Date')}} :</strong> {{date('d-m-Y',strtotime($requisition->requisition_date))}}</li>
                        <li><strong>{{__('Requisition Unit')}}:</strong> {{optional($requisition->unit)->hr_unit_short_name}}</li>
                        <li><strong>{{__('Reference No')}}:</strong> {{$requisition->reference_no}}</li>
                        @if(isset($requisition->reference_requisition->reference_no))
                        <li><strong>{{__('Reference Requisition No')}}:</strong> {{$requisition->reference_requisition->reference_no}}</li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            @if($requisition->projectTask)
            <table class="table table-bordered table-hover">
                <thead>
                    <tr class="text-center">
                        <th>Project</th>
                        <th>Phase</th>
                        <th>Milestone</th>
                        <th>Task</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ isset($requisition->projectTask->subDeliverable->deliverable->project)?$requisition->projectTask->subDeliverable->deliverable->project->name:'' }}</td>
                        <td>{{ isset($requisition->projectTask->subDeliverable->deliverable)?$requisition->projectTask->subDeliverable->deliverable->name:'' }}</td>
                        <td>{{ isset($requisition->projectTask->subDeliverable)?$requisition->projectTask->subDeliverable->name:'' }}</td>
                        <td>{{ isset($requisition->projectTask)?$requisition->projectTask->name:'' }}</td>

                    </tr>
                </tbody>
            </table>
            @endif
            @if(!in_array($requisition->type,[1,2,3]))
            <table class="table table-bordered table-hover">
                <thead>
                    <tr class="text-center">
                        <th>SL</th>
                        <th>Category</th>
                        <th>Product</th>
                        <th>UOM</th>
                        @can('requisition-acknowledge')
                        <th>Stock Qty</th>
                        @endcan
                        <th>Requisition Qty</th>
                        <th>Delivered Qty</th>
                        @if($requisition->status==1)
                        <th>Approved Qty</th>
                        @endif

                    </tr>
                </thead>

                <tbody>
                    @php
                    $total_stock_qty = 0;
                    $total_requisition_qty = 0;
                    $total_delivery_qty = 0;
                    $total_approved_qty = 0;
                    @endphp
                    @forelse($requisition->items as $key=>$item)

                    <tr>
                        <td class="text-center">{{$key+1}}</td>
                        <td>{{isset($item->product->category->name)?$item->product->category->name:''}}</td>
                        <td>{{isset($item->product->name)?$item->product->name:''}} {{ getProductAttributesFaster($item->product) }}</td>
                        <td>{{ isset($item->product->productUnit->unit_name)?$item->product->productUnit->unit_name:'' }}</td>
                        @can('requisition-acknowledge')
                        <td class="text-center">
                            @php
                                $stock_qty = $product_stock[$item->product_id] ?? 0;
                                $total_stock_qty += $stock_qty;
                            @endphp
                            {{$stock_qty}}
                        </td>
                        @endcan
                        <td class="text-center">{{$item->requisition_qty}}</td>
                        <td class="text-center">{{$item->delivery_qty}}</td>
                        @if($requisition->status==1)
                        <td class="text-center">{{$item->qty}}</td>
                        @endif
                    </tr>
                    @can('requisition-acknowledge')

                    @endcan
                    @php
                    $total_requisition_qty += $item->requisition_qty;
                    $total_delivery_qty += $item->delivery_qty;
                    $total_approved_qty += $item->qty;
                    @endphp
                    @empty

                    @endforelse
                    <tr>
                        <td colspan="4" class="text-right">Total</td>
                        @can('requisition-acknowledge')
                        <td class="text-center">{{$total_stock_qty}}</td>
                        @endcan
                        <td class="text-center">{{$total_requisition_qty}}</td>
                        <td class="text-center">{{$total_delivery_qty}}</td>
                        @if($requisition->status==1)
                        <td class="text-center">{{$total_approved_qty}}</td>
                        @endif

                    </tr>
                </tbody>
            </table>
            @if(auth()->user()->hasRole('Department-Head'))
                <div>
                    <strong>Estimated Total Amount:</strong>&nbsp;{{systemMoneyFormat(estimatedValue($requisition))}} BDT
                </div>
            @endif

            <div>
                <strong> Notes: </strong>
                {{$requisition->remarks}}
            </div>
            @else
            @if($requisition->type == 3)
            <table class="table table-bordered table-hover">
                <thead>
                    <tr class="text-center">
                        <th>SL</th>
                        <th>Category</th>
                        <th>Material</th>
                        <th>UOM</th>
                        @can('requisition-acknowledge')
                        <th>Stock Qty</th>
                        @endcan
                        <th>Requisition Qty</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                    $total_stock_qty = 0;
                    $total_requisition_qty = 0;
                    @endphp
                    @forelse($requisition->items as $key=>$item)

                    <tr>
                        <td class="text-center">{{$key+1}}</td>
                        <td>{{isset($item->material->category->mcat_name)?$item->material->category->mcat_name:''}}</td>
                        <td>{{isset($item->material->item_name)?$item->material->item_name:''}}</td>
                        <td>{{ isset($item->uom)?$item->uom:'' }}</td>
                        @can('requisition-acknowledge')
                        <td class="text-center">{{isset($item->product->relInventorySummary->qty)?$item->product->relInventorySummary->qty:0}}</td>
                        @endcan
                        <td class="text-center">{{number_format($item->requisition_qty,0)}}</td>
                        {{-- @if($requisition->status==1)
                        <td class="text-center">{{$item->qty}}</td>
                        @endif --}}
                    </tr>
                    @can('requisition-acknowledge')
                    @php

                    $total_stock_qty += isset($item->product->relInventorySummary->qty)?$item->product->relInventorySummary->qty:0;

                    @endphp
                    @endcan
                    @php
                    $total_requisition_qty += $item->requisition_qty;
                    // $total_approved_qty += $item->qty;
                    @endphp
                    @empty

                    @endforelse
                    <tr>
                        <td colspan="4" class="text-right">Total</td>
                        @can('requisition-acknowledge')
                        <td class="text-center">{{$total_stock_qty}}</td>
                        @endcan
                        <td class="text-center">{{$total_requisition_qty}}</td>


                    </tr>
                </tbody>
            </table>
            @else
            <table class="table table-bordered table-hover">
                <thead>
                    <tr class="text-center">
                        <th>SL</th>
                        <th>Particulars</th>
                        <th>Amount (BDT)</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($requisition->items as $key => $item)
                    <tr>
                        <td class="text-center">{{ $key+1 }}</td>
                        <td>{{ $item->particulars }}</td>
                        <td class="text-right">{{number_format($item->amount,2,'.',',')}}</td>
                    </tr>
                    @endforeach
                    <tr>
                        <td colspan="2" class="text-right">Total</td>
                        <td class="text-right">{{number_format($requisition->total_amount,2,'.',',')}}</td>
                    </tr>
                </tbody>
            </table>
            @endif
            @endif


            @if($requisition->status==2 && !empty($requisition->admin_remark))
            <div>
                <strong> Holding Reason: </strong>
                {!!$requisition->admin_remark!!}
            </div>

            @endif
            @if($requisition->status==4 && !empty($requisition->admin_remark))
            <div>
                <strong> Rejection Reason: </strong>
                {!!$requisition->admin_remark!!}
            </div>

            @endif

        </div>
    </div>
</div>
