<style type="text/css">
    h5 {
        color: black !important;
    }
</style>
<div class="col-md-12">
    <div class="panel panel-info">
        <ul class="nav nav-tabs" id="myTab" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home"
                   aria-selected="true"><h5>Project Declare</h5></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="profile-tab" data-toggle="tab" href="#profile" role="tab"
                   aria-controls="profile"
                   aria-selected="false"><h5>Project Details</h5></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab"
                   aria-controls="contact"
                   aria-selected="false"><h5>Phases</h5></a>
            </li>
            {{-- <li class="nav-item">
                <a class="nav-link" id="goal-tab" data-toggle="tab" href="#goal" role="tab" aria-controls="Goal"
                aria-selected="false"><h5>Goal</h5></a>
            </li> --}}
        </ul>
        <div class="tab-content" id="myTabContent">
            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                <table class="table table-bordered table-hover">
                    <tbody>
                    @if(isset($project->portfolio->name))
                        <tr>
                            <th>Portfolio</th>
                            <td>{{ isset($project->portfolio->name)?$project->portfolio->name:''}}
                            </td>
                        </tr>
                    @endif
                    @if(isset($project->program->name))
                        <tr>
                            <th>Program</th>
                            <td>{{ isset($project->program->name)?$project->program->name:''}}
                            </td>
                        </tr>
                    @endif

                    @if($project->project_weightage > 0 && $project->project_weightage <100)
                        <tr>
                            <th>Project Weightage (%)</th>
                            <td>{{ isset($project->project_weightage)?$project->project_weightage:''}}
                            </td>
                        </tr>
                    @endif

                    <tr>
                        <th>Sponsor Name</th>
                        <td>{{ isset($project->sponsor->name)?$project->sponsor->name:''}}
                        </td>
                    </tr>
                    <tr>
                        <th>Unit</th>
                        <td>{{ isset($project->unit->hr_unit_name)?$project->unit->hr_unit_name:''}}
                        </td>
                    </tr>
                    <tr>
                        <th>Project Type</th>
                        <td>{{ isset($project->type)?$project->type:''}}</td>
                    </tr>
                    <tr>
                        <th>Budget Tolerance (%)</th>
                        <td>{{ isset($project->requisition_tolerance)?$project->requisition_tolerance:''}}</td>
                    </tr>
                    <tr>
                        <th>Timeline Tolerance</th>
                        <td>{{ isset($project->days_tolerance)?$project->days_tolerance:''}} days</td>
                    </tr>

                    <tr>
                        <th width="25%">Name</th>
                        <td>{{ isset($project->name)?$project->name:''}}</td>
                    </tr>
                    <tr>
                        <th>Project Budget</th>
                        <td>{{ isset($project->budget)?systemMoneyFormat($project->budget):''}}</td>
                    </tr>
                    <tr>
                        <th>Project Objective</th>
                        <td>{!! isset($project->project_objective)?$project->project_objective:''!!}
                        </td>
                    </tr>
                    <tr>
                        <th>Deliverables</th>
                        <td>
                            @if(isset($project->departments[0]))
                                @foreach($project->departments as $values)
                                    <li>{{$values->hr_department_name}}</li>
                                @endforeach
                            @endif
                        </td>
                    </tr>

                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                <table class="table table-bordered table-hover">
                    <tbody>
                    <tr>
                        <th width="30%">Lead Department</th>
                        <td>
                        {{isset($project->leadDepartments->hr_department_name)?$project->leadDepartments->hr_department_name:''}}
                        </th>
                    </tr>
                    <tr>
                        <th>Reponsible Department</th>
                        <td>
                            @if(isset($project->departments[0]))
                                @foreach($project->departments as $values)
                                    <li>{{$values->hr_department_name}}</li>
                                @endforeach
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Project Board</th>
                        <td>
                            @if(isset($project->boards[0]))
                                @foreach($project->boards as $values)
                                    <li>{{isset($values->member->name)?$values->member->name:''}}</li>
                                @endforeach
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Timeline</th>
                        <td>{{date('M jS y',strtotime($project->start_date)) .' - '. date('M jS y',strtotime($project->end_date))}}
                        </td>
                    </tr>
                    <tr>
                        <th>Project Risks</th>
                        <td>
                            @if(json_decode($project->risk, true))
                                @foreach(json_decode($project->risk, true) as $values)
                                    <li>{{$values}}</li>
                                @endforeach
                            @endif
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                        <tr class="text-center">
                            <th>#</th>
                            <th>Phase Name</th>
                            <th>Weightage (%)</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Budget</th>
                            <th>Status</th>
                        </tr>
                        </thead>

                        <tbody>
                        @if(isset($project->deliverables[0]))
                            @php
                                $totalBudget = 0;
                            @endphp
                            @foreach($project->deliverables as $key=>$item)

                                <tr>
                                    <td class="text-center">{{$key+1}}</td>
                                    <td>{{$item->name}}</td>
                                    <td class="text-center">{{$item->weightage}}</td>
                                    <td class="text-center">{{date('d-m-Y',strtotime($item->start_at))}}</td>
                                    <td class="text-center">{{date('d-m-Y',strtotime($item->end_at))}}</td>
                                    <td class="text-right">{{systemMoneyFormat($item->budget)}}</td>
                                    <td class="text-center">{{$project->status=='approved'? ($item->is_closed==1?'Closed':'Ongoing'):'Not Yet Started'}}</td>
                                </tr>

                                @php
                                    $totalBudget += $item->budget;
                                @endphp

                            @endforeach
                            <tr>
                                <td colspan="5" class="text-right">Total</td>
                                <td colspan="" class="text-right">{{systemMoneyFormat($totalBudget)}}</td>
                                <td></td>
                            </tr>

                        @endif
                        </tbody>
                    </table>

                </div>
            </div>
            {{--  <div class="tab-pane fade" id="goal" role="tabpanel" aria-labelledby="goal-tab">
                 <table class="table table-bordered table-hover">
                     <thead>
                         <tr class="text-center">
                             <th>#</th>
                             <th>Goal </th>
                             <th>Description</th>
                             <th>Expectation</th>
                         </tr>
                     </thead>

                     <tbody>
                         @if(isset($project->goals[0]))
                         @foreach($project->goals as $key=>$goal)
                         <tr>
                             <td>{{$key+1}}</td>
                             <td>{{$goal->goal}}</td>
                             <td>{{$goal->description}}</td>
                             <td>{{$goal->expectation}}</td>
                         </tr>
                         @endforeach
                         @endif
                     </tbody>
                 </table>
             </div> --}}
        </div>

    </div>
</div>