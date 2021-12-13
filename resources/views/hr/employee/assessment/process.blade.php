<div class="iq-card">
    <div class="iq-card-body">
        <div class="approval-result" id="result-data">
          <form id="assessment-action" action="{{url('hr/employee/assessment-bulk-process-approval')}}" method="post"> 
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
                                        <p style="text-align: center; font-size: 14px;">Total Employee : <b class="total-employee text-primary">0</b> </p>
                                        
                                          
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
                            
                            
                        </div>
                      </div>       
                    <table id="increment-table" class="table table-head table-hover m-0" style="width:98%;border:1px solid #ccc;font-size:9px;position: relative;" cellpadding="2" cellspacing="0" border="1" align="center">
                        <thead>
                            <tr class="text-center">
                                <th rowspan="2" width="10" >SL</th>
                                <th rowspan="2">Employee</th>
                                <th rowspan="2" width="40">Unit</th>
                                <th rowspan="2">Designation</th>
                                <th rowspan="2">Department</th>
                                <th rowspan="2">Section</th>
                                <th rowspan="2">DOJ</th>
                                <th colspan="2">Last Evaluation</th>
                                <th colspan="2">Initial Review</th>
                            @foreach($layer as $l)
                                @php
                                    $approvalLength = explode(',',$l->approval_emp_type);
                                @endphp
                                <th colspan="3">{{ $l->label_name }} @if(count($approvalLength) > 2)Approve @else Review @endif</th>
                            @endforeach
                                <th rowspan="2"><input type="checkbox" class="checkBoxGroup" onclick="checkAllGroupAssessment(this)" id="check-all"  checked /></th>
                            </tr>
                            <tr>
                                <th style="top:25px;">Date</th>
                                <th style="top:25px;">Grade</th>
                                <th style="top:25px;">Comment</th>
                                <th style="top:25px;">Grade</th>
                                @foreach($layer as $l)
                                <th style="top:25px;">Comment</th>
                                <th style="top:25px;">Grade</th>
                                <th style="top:25px;">Feedback<a data-toggle="tooltip" data-placement="top" title="" data-original-title="A=Excellent, G=Good, R=Report" class="btn btn-sm pl-0 pr-0"><i class="fa fa-info-circle" style="font-size: 15px;"></i></a></th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 0; $checkerConut = 0; @endphp
                            @foreach($getAssessment as $assessment)
                            <tr>
                                <td>{{ ++$i }}</td>
                                <td>
                                    <a id="{{ $assessment->associate_id }}" class="select-group" href='{{ url("hr/recruitment/employee/show/$assessment->associate_id") }}' target="_blank">
                                    {{ $assessment->associate_id }}<br>{{ $assessment->as_name }}
                                    </a>
                                    {{-- <a onClick="selectedGroup(this.id)" id="{{ $assessment->associate_id }}" class="select-group">
                                    {{ $assessment->associate_id }}<br>{{ $assessment->as_name }}
                                    </a> --}}
                                </td>
                                <td>{{ $unit[$assessment->as_unit_id]['hr_unit_short_name']??'' }}</td>
                                <td>{{ $designation[$assessment->as_designation_id]['hr_designation_name']??'' }}</td>
                                <td>{{ $department[$assessment->as_department_id]['hr_department_name']??'' }}</td>
                                <td>{{ $section[$assessment->as_section_id]['hr_section_name']??'' }}</td>
                                <td>{{ date('d-m-y', strtotime($assessment->as_doj)) }}</td>
                                <td>
                                    @if($assessment->previous_assessment != null)
                                    @if($assessment->previous_assessment->type == 'yearly')
                                        Yearly - {{ $assessment->previous_assessment->type_category }}
                                    @elseif($assessment->previous_assessment->type == 'half-year' || $assessment->previous_assessment->type == 'quarter-year')
                                        {{ $assessment->previous_assessment->type_category }} - {{ $assessment->previous_assessment->year }}
                                    @elseif($assessment->previous_assessment->type == 'range')
                                        {{ $assessment->previous_assessment->start_month }} to {{ $assessment->previous_assessment->end_month }}
                                    @endif
                                    @endif
                                </td>
                                <td>
                                    @if($assessment->previous_assessment != null)
                                        <a data-toggle="tooltip" data-placement="top" title="" data-original-title="{{ $assessment->previous_assessment->final_comment }}">{{ $assessment->previous_assessment->final_result }}</a>
                                    @endif
                                </td>
                                <td>
                                    {{ $assessment->comment }}
                                </td>
                                <td>
                                    {{ $assessment->result }}
                                </td>
                                @php $access = 0; @endphp
                                @foreach($layer as $l)
                                
                                    @php $showFlag = 0; @endphp
                                    @foreach($assessment->process as $p)
                                        @if($l->id == $p->process_id)
                                            @if($p->status == 0 && auth()->user()->canany([$p->permission]))
                                                @if($access != 1)
                                                    @php
                                                    $access = 1;
                                                    ++$checkerConut;
                                                    @endphp
                                                @endif
                                                <td>
                                                    <input id="comment_{{$assessment->associate_id}}" type="text" name="assessment['{{ $assessment->associate_id }}']['comment']" class="form-control" style="width:110px;margin:auto;height:25px;font-size: 11px;" >
                                                </td>
                                                <td>
                                                <input type="hidden" name="assessment[{{ $assessment->associate_id }}][approval]" value="{{ $p->permission }}">

                                                <input type="hidden" name="assessment[{{ $assessment->associate_id }}][id]" value="{{ $assessment->id }}">
                                                <input type="hidden" name="assessment[{{ $assessment->associate_id }}][assess_process_id]" value="{{ $p->id }}">
                                                <input type="hidden" name="assessment[{{ $assessment->associate_id }}][emp_type]" value="{{ $assessment->as_emp_type_id }}">
                                                
                                                <input type="hidden" name="assessment[{{ $assessment->associate_id }}][app_emp_type]" value="{{ $l->approval_emp_type }}">

                                                <input id="inc_{{$assessment->associate_id}}" type="hidden" class="form-control result-assessment" style="width:60px;margin:auto;height:25px;font-size: 11px;" value="{{ $assessment->final_result }}" data-checked="1" > 
                                                <select name="assessment['{{ $assessment->associate_id }}']['result']" class="form-control" id="resback_{{ $assessment->associate_id }}">
                                                    <option value=""> -Select- </option>
                                                    <option value="A" @if($assessment->final_result == 'A') selected @endif> A </option>
                                                    <option value="B" @if($assessment->final_result == 'B') selected @endif> B </option>
                                                    <option value="C" @if($assessment->final_result == 'C') selected @endif> C </option>
                                                    <option value="D" @if($assessment->final_result == 'D') selected @endif> D </option>
                                                    <option value="F" @if($assessment->final_result == 'F') selected @endif> F </option>
                                                </select> 

                                                </td>
                                                <td>
                                                    {{-- <input id="feedback_{{$assessment->associate_id}}" type="text" name="assessment['{{ $assessment->associate_id }}']['feedback']" class="form-control result-assessment" style="width:60px;margin:auto;height:25px;font-size: 11px;" value="">   --}}
                                                    <select name="assessment['{{ $assessment->associate_id }}']['feedback']" class="form-control" id="feedback_{{$assessment->associate_id}}">
                                                        <option value=""> -Select- </option>
                                                        <option value="A"> A </option>
                                                        <option value="G"> G </option>
                                                        <option value="R"> R </option>
                                                    </select>
                                                </td>
                                            @else
                                                <td>{{ $p->comment }}</td>
                                                <td>
                                                    {{ $p->result }}
                                                </td>
                                                <td>-</td>
                                            @endif

                                            @php
                                                $showFlag = 1;
                                                break;
                                            @endphp   
                                        @endif
                                    @endforeach
                                    @if($showFlag == 0)
                                    <td colspan="3">
                                        <p class="text-center">-</p>
                                    </td>
                                    @endif
                                
                                @endforeach
                                <td>
                                    @if($access == 1)
                                    <input type='checkbox' class="checkbox-inc" style="margin: 0 auto;" onclick="checkSingle('{{ $assessment->associate_id }}')" name="assessment[{{ $assessment->associate_id }}][status]" id="check_{{ $assessment->associate_id }}" checked />
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                        @if($i > 0)
                        <tfoot>
                            <tr>
                                <td colspan="15" class="text-right" style="">
                                    @if($checkerConut > 0)
                                        <button type="submit" class="btn btn-sm btn-success"><i class="fa fa-save"></i> Approve</button>
                                    @endif
                                </td>
                            </tr>
                        </tfoot>
                    @else
                        <tr><td colspan="15" class="text-center">No Employee found!</td></tr>
                    @endif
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
