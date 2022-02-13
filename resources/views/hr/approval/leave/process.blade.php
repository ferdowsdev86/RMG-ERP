<div class="iq-card">
    <div class="iq-card-body">
        <div class="approval-result" id="result-data">
            <form id="process-action" action="{{url('hr/timeattendance/leave-bulk-process-approval')}}" method="post"> 
                @csrf 
                
                <div id="print-section">
                    <div id="incr-print" style="height: calc(60vh - 30px); overflow-y: auto;">
                        <div class="row w-100" style="">
                            <div style="width:30%; padding-left:15px; padding-right:15px; float:left;">
                                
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
                            
                            {{-- <div style="width:32%; float:left; top: -15px; position: relative;">
                                <table class="table no-border f-14" border="0" style="width:100%;margin-bottom:0;font-size:14px;text-align:left"  cellpadding="5">
                                    <tr>
                                        <td class="border-0">
                                            <p style="text-align: center; font-size: 24px; font-weight:700">
                                                MBM Group
                                            </p>
                                             
                                        </td>
                                    </tr>
                                  </table>
                            </div> --}}
                            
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
                                    Leave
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
                                    <th>Leave Start</th>
                                    <th>Leave End</th>
                                    <th>Leave Type</th>
                                    <th>&nbsp;</th>
                                    {{-- <th><input type="checkbox" class="checkBoxGroup" onclick="checkAllGroupRecurit(this)" id="check-all" />
                                    </th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; $checkerConut = 0; @endphp
                                @foreach($getLeave as $leave)
                                <tr id="row-{{ $leave->as_id }}">
                                    <td>{{ ++$i }}</td>
                                    <td><a data-type="jobcard" data-id="{{ $leave->id }}" data-laid="{{ $leave->laid }}" data-as-doj="{{ $leave->as_doj }}" data-name="{{ $leave->as_name }}" data-associate="{{ $leave->associate_id }}" data-year-month="{{ date('Y-m', strtotime($leave->start_date)) }}" data-salary-date="{{ date('Y-m', strtotime($leave->start_date)) }}" id="{{ $leave->associate_id }}" class="select-group process-action">{{ $leave->associate_id }}</a></td>
                                    
                                    <td>{{ $leave->as_name }}</td>
                                    
                                    <td>{{ $unit[$leave->as_unit_id]['hr_unit_short_name']??'' }}</td>
                                    <td>{{ $designation[$leave->as_designation_id]['hr_designation_name']??'' }}</td>
                                    <td>{{ $department[$leave->as_department_id]['hr_department_name']??'' }}</td>
                                    <td>{{ $section[$leave->as_section_id]['hr_section_name']??'' }}</td>
                                    <td>{{ date('Y-m-d', strtotime($leave->as_doj)) }}</td>
                                    <td>{{ date('Y-m-d', strtotime($leave->start_date)) }}</td>
                                    
                                    <td>
                                        {{ date('Y-m-d', strtotime($leave->end_date)) }}
                                        <input type="hidden" id="benefit_{{$leave->associate_id}}" class="payment-amount" value="0" data-checked="0" >
                                        <input type="hidden" name="benefit[{{ $leave->id }}][emp_type]" value="{{ $leave->as_emp_type_id }}">
                                        <input type="hidden" name="benefit[{{ $leave->id }}][assess_process_id]" value="{{ $leave->process_id }}">
                                        <input type="hidden" name="benefit[{{ $leave->id }}][approval_id]" value="{{ $leave->approval_id }}">
                                        <input type="hidden" name="benefit[{{ $leave->id }}][process_name]" value="{{ $leave->process_name }}">
                                    </td>
                                    <td>
                                        {{ $leave->type }}
                                    </td>
                                    {{-- <td>
                                        <div class="action-section" style="position: relative">
                                            <button type="button" class="btn btn-primary btn-sm audit-pass" data-status="1" data-ids="{{ $leave->as_id}}" data-eaids="{{ $leave->associate_id }}" data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-check"></i></button>
                                            
                                        </div>
                                    </td> --}}
                                     <td>
                                        <div class="action-section" style="position: relative">
                                            <button type="button" class="btn btn-primary btn-sm audit-pass" data-status="1" data-ids="{{ $leave->as_id}}" data-id="{{ $leave->id}}" data-eaids="{{ $leave->associate_id }}" data-type="approval" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-check"></i></button>
                                            <button type="button" class="btn btn-danger btn-sm audit-fail" data-status="1" data-ids="{{ $leave->as_id}}" data-id="{{ $leave->id}}" data-eaids="{{ $leave->associate_id }}" data-type="reject" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-times"></i></button>
                                            {{-- <button type="button" class="btn btn-danger btn-sm audit-fail-btn" data-ids="{{ $leave->as_id}}" data-eaids="{{ $leave->associate_id }}" data-toggle="tooltip" data-placement="top" title="" data-original-title='' style="font-size: 5px;"><i class="las la-times"></i></button>
                                            <div class="popover bs-popover-left cancleAuditPopover popover-right" role="tooltip" id="popover-{{$leave->as_id}}" x-placement="left" style="display:none;position:absolute;z-index:5;">
                                                <div class="arrow" style="top: 37px;"></div>
                                                <h3 class="popover-header"> {{ $leave->as_name }} </h3>
                                                <div class="popover-body">
                                                    <textarea id="cancle-{{ $leave->as_id}}" class="form-control cancle-textarea" ></textarea>
                                                </div>
                                                <div class="popover-footer">
                                                    <button type="button" class="btn btn-success btn-sm audit-fail" data-type="reject" data-ids="{{ $leave->as_id}}" data-eaids="{{ $leave->associate_id }}" style="margin-left: 20px; margin-bottom: 4px; font-size: 12px;">Save</button>
                                                </div>
                                            </div> --}}
                                        </div> 
                                    </td>
                                    {{-- <td>
                                        <input type='checkbox' class="checkbox-inc" style="margin: 0 auto;" onclick="checkSingle('{{$leave->associate_id}}')" name="benefit[{{ $leave->id }}][status]" id="check_{{$leave->associate_id}}" />
                                    </td> --}}
                                </tr>
                                @endforeach
                                @if($i == 0)
                                <tr><td colspan="13" class="text-center">No Data found!</td></tr>
                                @endif
                            </tbody>
                            
                            
                        </table>
                    </div> 
                </div>
            </form>
        </div>
    </div>
</div>


<script>
    $(document).ready(function(){
        // getSum();
        // $("#unit-summery").html($(".subhead-left-text").html());
    });     
</script>
