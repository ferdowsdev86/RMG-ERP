<div class="iq-card">
    <div class="iq-card-body">
        <div class="approval-result" id="result-data">
          <form id="recruitment-action" action="{{url('hr/recruitment/recruit-bulk-process-approval')}}" method="post"> 
            @csrf 
            
            <div id="print-section">
                <div id="incr-print" style="height: calc(60vh - 30px); overflow-y: auto;">
                    <div class="row w-100" style="">
                        <div style="width:30%; padding-left:15px; padding-right:15px; float:left;">
                            <p class="subhead-left-text hide"> <b>   Unit Summary : </b>
                                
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
                                        
                                        <p style="text-align: center; font-size: 14px;">Total Amount : <b class="total-amount text-primary">0</b> </p>
                                          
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
                    <table id="increment-table" class="table table-head table-hover" style="width:98%;border:1px solid #ccc;font-size:9px;position: relative;" cellpadding="2" cellspacing="0" border="1" align="center">
                        <thead>
                            <tr>
                                <th >SL</th>
                                <th >Name</th>
                                <th >Previous Organization</th>
                                <th >Education</th>
                                <th >Unit</th>
                                <th >Designation</th>
                                <th >Department</th>
                                <th >Section</th>
                                <th >DOJ</th>
                                <th >Initial Proposed</th>
                            @foreach($layer as $l)
                                @php
                                    $approvalLength = explode(',',$l->approval_emp_type);
                                    
                                @endphp
                                <th>{{ $l->label_name }} @if(count($approvalLength) > 2)Approve @else Review @endif</th>
                            @endforeach
                                <th><input type="checkbox" class="checkBoxGroup" onclick="checkAllGroupRecurit(this)" id="check-all"  checked /></th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 0; $checkerConut = 0; @endphp
                            @foreach($getRecruit as $recruit)
                            <tr>
                                <td>{{ ++$i }}</td>
                                <td><a onClick="selectedGroup(this.id)" id="{{ $recruit->worker_id }}" class="select-group">{{ $recruit->worker_name }}</a></td>
                                <td>{{ $recruit->last_org }}</td>
                                <td>{{ $levelList[$recruit->education_level_id]??'' }} - <br> {{ $recruit->education_institute_name }}</td>
                                <td>{{ $unit[$recruit->worker_unit_id]['hr_unit_short_name']??'' }}</td>
                                <td>{{ $designation[$recruit->worker_designation_id]['hr_designation_name']??'' }}</td>
                                <td>{{ $department[$recruit->worker_department_id]['hr_department_name']??'' }}</td>
                                <td>{{ $section[$recruit->worker_section_id]['hr_section_name']??'' }}</td>
                                <td>{{ date('Y-m-d', strtotime($recruit->worker_doj)) }}</td>
                                <td>{{ $recruit->worker_salary }}</td>
                                @php $access = 0; @endphp
                                @foreach($layer as $l)
                                <td>
                                    @php $showFlag = 0; @endphp
                                    @foreach($recruit->process as $p)
                                        @if($l->id == $p->process_id)
                                            @if($p->status == 0 && auth()->user()->canany([$p->permission]))
                                                @if($access != 1)
                                                    @php
                                                    $access = 1;
                                                    ++$checkerConut;
                                                    @endphp
                                                @endif
                                                <input type="hidden" name="recruit[{{ $recruit->worker_id }}][approval]" value="{{ $p->permission }}">

                                                <input type="hidden" name="recruit[{{ $recruit->worker_id }}][id]" value="{{ $recruit->worker_id }}">
                                                <input type="hidden" name="recruit[{{ $recruit->worker_id }}][rec_process_id]" value="{{ $p->id }}">
                                                <input type="hidden" name="recruit[{{ $recruit->worker_id }}][emp_type]" value="{{ $recruit->worker_emp_type_id }}">
                                                
                                                <input type="hidden" name="recruit[{{ $recruit->worker_id }}][app_emp_type]" value="{{ $l->approval_emp_type }}">

                                                <input id="inc_{{$recruit->worker_id}}" type="text" name="recruit[{{ $recruit->worker_id }}][amount]" class="form-control text-center recruit-amount" id="" value="{{ $p->salary }}" style="width:120px;margin:auto;height:25px;font-size: 11px;" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*)\./g, '$1');" data-checked="1">
                                                
                                            @else
                                                {{ $p->salary }}
                                            @endif

                                            @php
                                                $showFlag = 1;
                                                break;
                                            @endphp   
                                        @endif

                                    @endforeach
                                    @if($showFlag == 0)
                                    <p class="text-center">-</p>
                                    @endif
                                </td>
                                    
                                @endforeach
                                <td>
                                    @if($access == 1)
                                    <input type='checkbox' class="checkbox-inc" style="margin: 0 auto;" onclick="checkSingle('{{$recruit->worker_id}}')" name="recruit[{{ $recruit->worker_id }}][status]" id="check_{{$recruit->worker_id}}" checked />
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            
                        </tbody>
                        @if($i > 0)
                        <tfoot>
                            
                            <tr>
                                <td colspan="10" style="text-align: right;position: sticky;background: #ececec;bottom: -1px; z-index: 100;"><b>Total</b></td>
                                <td colspan="{{ count($layer) }}" style="text-align: center;position: sticky;background: #ececec;bottom: -1px; z-index: 100;">
                                    <b class="total-amount">0</b>
                                </td>
                                <td class="text-center" colspan="5" style="position: sticky;background: #ececec;bottom: -1px; z-index: 100;">
                                    
                                </td>
                            </tr>
                            <tr>
                                <td colspan="13" class="text-right" style="">
                                    @if($checkerConut > 0)
                                        <button type="submit" class="btn btn-sm btn-success"><i class="fa fa-save"></i> Approve</button>
                                    @endif
                                </td>
                            </tr>
                        </tfoot>
                    @else
                        <tr><td colspan="13" class="text-center">No Recruitment found!</td></tr>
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
