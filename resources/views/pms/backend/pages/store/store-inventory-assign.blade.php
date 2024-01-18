<div class="col-md-12">
    <div class="panel panel-info">
        <div class="col-lg-12 invoiceBody">
            <div class="invoice-details mt25 row">
                <div class="well col-6">
                    <ul class="list-unstyled mb0">
                        <li><strong>{{__('Name') }} :</strong>
                            {{isset($requisition->relUsersList->name)?$requisition->relUsersList->name:''}}</li>

                        <li><strong>{{__('Unit')}} :</strong>
                            {{isset($requisition->relUsersList->employee->unit->hr_unit_short_name)?$requisition->relUsersList->employee->unit->hr_unit_short_name:''}}
                        </li>
                        <li><strong>{{__('Location')}} :</strong>
                            {{isset($requisition->relUsersList->employee->location->hr_location_name)?$requisition->relUsersList->employee->location->hr_location_name:''}}
                        </li>
                        <li><strong>{{__('Department')}} :</strong>
                            {{isset($requisition->relUsersList->employee->department->hr_department_name)?$requisition->relUsersList->employee->department->hr_department_name:''}}
                        </li>
                    </ul>
                </div>
                <div class="col-6">
                    <ul class="list-unstyled mb0 pull-right">

                        <li><strong>{{__('Date')}} :</strong>
                            {{date('d-m-Y',strtotime($requisition->requisition_date))}}</li>
                        <li><strong>{{__('Reference No')}}:</strong> {{$requisition->reference_no}}</li>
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
            <table class="table table-bordered table-hover">
                <thead>
                    <tr class="text-center">
                        <th>SL</th>
                        <th>Sub Category</th>
                        <th>Product</th>
                        <th>UOM</th>
                        <th>Stock Qty</th>
                        <th>Requisition Qty</th>
                        @if($requisition->status==1)
                        <th>Approved Qty</th>
                        @endif
                        <th>Assign By</th>
                    </tr>
                </thead>
                <tbody>
                    @if(isset($requisition))
                    @php
                    $totalStockQty = 0;
                    $totalRequisitionQty = 0;
                    $totalApprovedQty = 0;
                    @endphp
                    @foreach($requisition->items as $key=>$item)
                    @php
                    $stockQty = isset($item->product->relInventoryDetails)? collect($item->product->relInventoryDetails)->when(isset(auth()->user()->employee->as_unit_id), function($query){
                            return $query->where('hr_unit_id',auth()->user()->employee->as_unit_id);
                        })->sum('qty'):0;

                   $assignId = \DB::table('pms.assign_requisition')->where('requisition_no',$requisition->reference_no)->where('product_id', $item->product->id)->pluck('assign_by')->first();

                  

            
                    @endphp
                    <tr>
                        <td class="text-center">{{$key+1}}</td>
                        <td>{{isset($item->product->category->name)?$item->product->category->name:''}}</td>
                        <td>{{isset($item->product->name)?$item->product->name:''}} {{ getProductAttributesFaster(isset($item->product)?$item->product:'') }}</td>
                        <td>{{isset($item->product->productUnit->unit_name)?$item->product->productUnit->unit_name:''}}</td>
                        <td class="text-center">{{$stockQty}}</td>
                        <td class="text-center">{{number_format($item->requisition_qty,0)}}</td>
                        @if($requisition->status==1)
                        <td class="text-center">{{$item->qty}}</td>
                        @endif
                         <td class="text-center">
                          <div class="input-group input-group-md mb-3 d-">
                          <select name="assign_by[]" id="approval_by"
                                            style="width: 100%" class="form-control">
                                            <option value="">Select Name</option>
                                            @foreach($userList as $user)
                                                <option value="{{ $user->id }}"  {{$assignId==$user->id? 'Selected' : ''}}>{{ $user->name }}</option>
                                             @endforeach
                                        </select>
                         </td>
                         </div>
                    </tr>

                    @php

                    $totalStockQty += $stockQty;
                    $totalRequisitionQty += $item->requisition_qty;
                    $totalApprovedQty += $item->qty;
                    @endphp
                    <input type="hidden" name="requisition_no" value="{{$requisition->reference_no}}" />
                    <input type="hidden" name="product_id[]" value="{{$item->product->id}}" />
                    <input type="hidden" name="product_name[]" value="{{isset($item->product->name)?$item->product->name:''}}" />
                    <input type="hidden" name="product_attribute[]" value="{{ getProductAttributesFaster(isset($item->product)?$item->product:'') }}" />
                    @endforeach
                    @endif

                    <tr>
                        <td colspan="4" class="text-right">Total</td>
                        <td class="text-center">{{$totalStockQty}}</td>
                        <td class="text-center">{{$totalRequisitionQty}}</td>
                        <td class="text-center">{{$totalApprovedQty}}</td>
                         <td class="text-center"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
