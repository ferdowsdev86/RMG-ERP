<div class="iq-card">
    <div class="iq-card-body">
        <div class="approval-result" id="result-data">
            <form id="process-action" action="{{url('hr/payroll/benefits-bulk-process-approval')}}" method="post"> 
                @csrf 
                
                <div id="print-section">
                    <div id="incr-print" style="height: calc(60vh - 30px); overflow-y: auto;">
                        <div class="row w-100" style="">
                            <div style="width:30%; padding-left:15px; padding-right:15px; float:left;">
                                <p class="subhead-left-text hide"> <b>   Unit Summery : </b>
                                    
                                    @foreach($unitGroupCount as $key => $v)
                                        <b style="cursor: pointer;" class="text-primary" onclick="getApprovalData({{$key}})">{{$unit[$key]['hr_unit_short_name']}}({{$v}})</b>, 
                                    @endforeach
                                </p>
                                <p class="subhead-left-text"> <b>   Unit : </b>
                                    @php
                                        if(isset($input['unit']) && $input['unit'] != null){
                                            foreach($input['unit'] as $un){
                                                echo $unit[$un]['hr_unit_short_name']??'';
                                                echo ', ';
                                            }
                                        }else{
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>
                                <p class="subhead-left-text"> <b>   Location : </b>
                                    @php
                                        if(isset($input['location']) && $input['location'] != null){
                                            foreach($input['location'] as $lo){
                                                echo $location[$lo]['hr_location_short_name']??'';
                                                echo ', ';
                                            }
                                        }else{
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>
                                <p class="subhead-left-text"> <b>   Employee Type : </b>
                                    @php
                                        if(isset($input['emp_type']) && $input['emp_type'] != null){
                                            foreach($input['emp_type'] as $emptype){
                                                echo $empType[$emptype]['hr_emp_type_name']??'';
                                                echo ', ';
                                            }
                                        }else{
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>
                                
                            </div>
                            
                            <div style="width:32%; float:left; top: -15px; position: relative;">
                                <table class="table no-border f-14" border="0" style="width:100%;margin-bottom:0;font-size:14px;text-align:left"  cellpadding="5">
                                    <tr>
                                        <td class="border-0">
                                            <p style="text-align: center; font-size: 24px; font-weight:700">
                                                MBM Group
                                            </p>
                                            <p style="text-align: center; font-size: 14px;">Total Employee : <b class="text-primary">{{ $employeeCount }}</b> </p>
                                            
                                            <p style="text-align: center; font-size: 14px;">Total Amount : <b class="text-primary">{{ $totalPayment }}</b> </p>
                                              
                                        </td>
                                    </tr>
                                  </table>
                            </div>
                            
                            <div style="width:21%; float:left;">
                                <p class="subhead-left-text"> <b> Department : </b>
                                    @php
                                        if(isset($input['department']) && $input['department'] != null){  
                                                echo $department[$input['department']]['hr_department_name']??'';
                                        }else{
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>
                                <p class="subhead-left-text"> <b> Section : </b>
                                    @php
                                        if(isset($input['section']) && $input['section'] != null){  
                                                echo $section[$input['section']]['hr_section_name']??'';
                                        }else{
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>
                                <p class="subhead-left-text"> <b> Sub-section : </b> 
                                    @php
                                        if(isset($input['subSection']) && $input['subSection'] != null){  
                                                echo $subSection[$input['subSection']]['hr_subsec_name']??'';
                                        }else{
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>
                                
                            </div>
                            <div style="width:12%;  float:left;">
                                <p class="subhead-left-text"> <b>   Area : </b> 
                                    @php
                                        if(isset($input['area']) && $input['area'] != null){  
                                                echo $area[$input['area']]['hr_area_name']??'';
                                        }else{
                                            echo 'ALL';
                                        }
                                    @endphp
                                </p>
                                <p class="subhead-left-text"> <b> OT/Non-OT : </b> <span class="subhead-right-text">
                                    @php
                                        if(isset($input['otnonot']) && $input['otnonot'] != null){  
                                            if($input['otnonot'] == 1){
                                                echo 'OT';
                                            }else{
                                                echo 'Non-OT';
                                            }
                                        }else{
                                            echo 'ALL';
                                        }
                                    @endphp
                                    </span>
                                </p>

                                <p class="subhead-left-text"> <b> Status : </b> <b class="subhead-right-text">
                                    @php
                                        if(isset($input['emp_status']) && $input['emp_status'] != null){  
                                            foreach($input['emp_status'] as $status){
                                                echo emp_status_name($status);
                                                echo ', ';
                                            }
                                        }else{
                                            echo 'ALL';
                                        }
                                    @endphp
                                    </b>
                                </p>
                                
                                
                            </div>
                          </div>       
                        <table id="increment-table" class="table table-head table-hover" style="width:100%;border:1px solid #ccc;font-size:9px;position: relative;" cellpadding="2" cellspacing="0" border="1" align="center">
                            <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Unit</th>
                                    <th>Designation</th>
                                    <th>Department</th>
                                    <th>Section</th>
                                    <th>DOJ</th>
                                    <th>Comment</th>
                                    <th class="capitalize">{{ emp_status_name($input['emp_status'][0]) }} date</th>
                                    <th>Last Working</th>
                                    <th>Payment</th>
                                    <th>&nbsp;</th>
                                    <th><input type="checkbox" class="checkBoxGroup" onclick="checkAllGroupRecurit(this)" id="check-all" />
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; $checkerConut = 0; @endphp
                                @foreach($getBenefit as $benefit)
                                <tr id="row-{{ $benefit->as_id }}">
                                    <td>{{ ++$i }}</td>
                                    
                                    <td class="associate-right">
                                        <a class="" data-toggle="tooltip" data-placement="top" title="" data-original-title='Right Click Action'>{{ $benefit->associate_id }}</a>
                                        
                                        <div class="context-menu" id="context-menu-file-{{$benefit->associate_id}}" style="display:none;position:absolute;z-index:5;">
                                            <ul>
                                                <li>
                                                    <a class="textblack" href='{{ url("hr/recruitment/employee/show/$benefit->associate_id") }}' target="_blank" ><i class="lar la-id-card"></i> Employee Info</a>
                                                </li>           
                                                <li>
                                                    <a class="textblack job_card" data-type="jobcard" data-id="{{ $benefit->id }}" data-name="{{ $benefit->as_name }}" data-associate="{{ $benefit->associate_id }}" data-year-month="{{ date('Y-m', strtotime($benefit->status_date)) }}" data-salary-date="{{ $benefit->salary_date }}"><i class="lar la-id-card"></i> Job Card</a>
                                                </li>
                                                <li>
                                                    <a class="eoj_benefit" data-type="benefit" data-id="{{ $benefit->id }}" data-associate="{{ $benefit->associate_id }}" data-enames="{{ $benefit->as_name }}" data-salary-date="{{ $benefit->salary_date }}"><i class="las la-money-check-alt"></i> EOJ Benefit</a>
                                                </li>           
                                                <li>
                                                    <a class="partial_salary" data-type="partial" data-id="{{ $benefit->id }}" data-associate="{{ $benefit->associate_id }}" data-enames="{{ $benefit->as_name }}" data-salary-date="{{ $benefit->salary_date }}"><i class="las la-money-check-alt"></i> Partial Salary</a>
                                                </li>           
                                                
                                            </ul>
                                        </div>
                                    </td>
                                    <td>{{ $benefit->as_name }}</td>
                                    
                                    <td>{{ $unit[$benefit->as_unit_id]['hr_unit_short_name']??'' }}</td>
                                    <td>{{ $designation[$benefit->as_designation_id]['hr_designation_name']??'' }}</td>
                                    <td>{{ $department[$benefit->as_department_id]['hr_department_name']??'' }}</td>
                                    <td>{{ $section[$benefit->as_section_id]['hr_section_name']??'' }}</td>
                                    <td>{{ date('Y-m-d', strtotime($benefit->as_doj)) }}</td>
                                    <td>
                                        {{ $benefit->initial_comment }}
                                    </td>
                                    <td>
                                        {{ $benefit->status_date }}
                                    </td>
                                    <td>
                                        {{ $benefit->salary_date }}
                                    </td>
                                    <td class="text-right " id="input-{{ $benefit->as_id}}">
                                        {{ bn_money($benefit->total_amount > 0?$benefit->total_amount:0) }}
                                        <input type="hidden" id="benefit_{{$benefit->associate_id}}"name="benefit[{{ $benefit->id }}][amount]" class="payment-amount" value="{{ $benefit->total_amount > 0?$benefit->total_amount:0 }}" data-checked="0" >
                                        <input type="hidden" name="benefit[{{ $benefit->id }}][emp_type]" value="{{ $benefit->as_emp_type_id }}">
                                        <input type="hidden" name="benefit[{{ $benefit->id }}][assess_process_id]" value="{{ $benefit->process_id }}">
                                        <input type="hidden" name="benefit[{{ $benefit->id }}][approval_id]" value="{{ $benefit->approval_id }}">
                                        <input type="hidden" name="benefit[{{ $benefit->id }}][process_name]" value="{{ $benefit->process_name }}">
                                    </td>
                                    <td>
                                        <div class="action-section" style="position: relative">
                                            <button type="button" class="btn btn-primary btn-sm audit-pass" data-status="1" data-ids="{{ $benefit->as_id}}" data-eaids="{{ $benefit->associate_id }}" data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-check"></i></button>
                                            <button type="button" class="btn btn-danger btn-sm audit-fail-btn" data-ids="{{ $benefit->as_id}}" data-eaids="{{ $benefit->associate_id }}" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-times"></i></button>
                                            <div class="popover bs-popover-left cancleAuditPopover popover-right" role="tooltip" id="popover-{{$benefit->as_id}}" x-placement="left" style="display:none;position:absolute;z-index:5;">
                                                <div class="arrow" style="top: 37px;"></div>
                                                <h3 class="popover-header"> {{ $benefit->as_name }} </h3>
                                                <div class="popover-body">
                                                    <textarea id="cancle-{{ $benefit->as_id}}" class="form-control cancle-textarea" ></textarea>
                                                </div>
                                                <div class="popover-footer">
                                                    <button type="button" class="btn btn-success btn-sm audit-fail" data-type="reject" data-ids="{{ $benefit->as_id}}" data-eaids="{{ $benefit->associate_id }}" style="margin-left: 20px; margin-bottom: 4px; font-size: 12px;">Save</button>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <input type='checkbox' class="checkbox-inc" style="margin: 0 auto;" onclick="checkSingle('{{$benefit->associate_id}}')" name="benefit[{{ $benefit->id }}][status]" id="check_{{$benefit->associate_id}}" />
                                    </td>
                                </tr>
                                @endforeach
                                @if($i == 0)
                                <tr><td colspan="14" class="text-center">No Data found!</td></tr>
                                @endif
                            </tbody>
                            
                            <tfoot>
                                <tr>
                                    <td colspan="7" style="text-align: right;position: sticky;background: #ececec;bottom: -1px; z-index: 4;"><b>Total Selected Employee</b></td>
                                    <td style="text-align: right;position: sticky;background: #ececec;bottom: -1px; z-index: 4;">
                                        <b class="total-employee">0</b>
                                    </td>
                                    <td colspan="3" style="text-align: right;position: sticky;background: #ececec;bottom: -1px; z-index: 4;"><b>Total Selected Amount</b></td>
                                    <td style="text-align: right;position: sticky;background: #ececec;bottom: -1px; z-index: 4;">
                                        <b class="total-amount">0</b>
                                    </td>
                                    <td class="text-center" colspan="2" style="position: sticky;background: #ececec;bottom: -1px; z-index: 4;">
                                        
                                    </td>
                                </tr>
                                <tr>
                                    <td colspan="6"></td>
                                    <td colspan="4">
                                        <input type="text" id="comment" name="process_comment" class="form-control" placeholder="Enter comment...">
                                        
                                    </td>
                                    <td colspan="4" class="text-right" style="">
                                        @if($i > 0)
                                            <button type="button" class="btn btn-sm btn-danger reject-btn-process process-submit" data-type="reject"><i class="fa fa-save"></i> Reject</button>
                                            <button type="button" class="btn btn-sm btn-success approve-btn-process process-submit" data-type="approval"><i class="fa fa-save"></i> Approve</button>
                                        @endif
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div> 
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    $(document).ready(function(){
        getSum();
        $("#unit-summery").html($(".subhead-left-text").html());
    });     
</script>
