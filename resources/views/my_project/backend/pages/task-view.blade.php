<div class="col-md-12">
    <div class="panel panel-info">
        <div class="col-lg-12 invoiceBody">
            <div class="invoice-details mt25 row">
                <div class="well col-6">
                    <ul class="list-unstyled mb0">
                        <li><strong>{{__('Name') }} :</strong>
                            {{isset($task->subDeliverable->deliverable->project->name)?$task->subDeliverable->deliverable->project->name:''}}
                        </li>
                        <li><strong>{{__('Unit')}} :</strong>
                            {{isset($task->subDeliverable->deliverable->project->sponsor->employee->unit->hr_unit_short_name)?$task->subDeliverable->deliverable->project->sponsor->employee->unit->hr_unit_short_name:''}}
                        </li>
                        <li><strong>{{__('Location')}} :</strong>
                            {{isset($task->subDeliverable->deliverable->project->work_location)?$task->subDeliverable->deliverable->project->work_location:''}}
                        </li>

                        <li><strong>{{__('Type')}} :</strong>
                            {{isset($task->subDeliverable->deliverable->project->type)?$task->subDeliverable->deliverable->project->type:''}}
                        </li>
                    </ul>
                </div>
                <div class="col-6">
                    <ul class="list-unstyled mb0 pull-right">
                        <li><strong>{{__('Sponsor Name')}}:</strong>
                            {{isset($task->subDeliverable->deliverable->project->sponsor->name)?$task->subDeliverable->deliverable->project->sponsor->name:''}}
                        </li>

                        <li><strong>{{__('Start Date')}} :</strong>
                            {{ isset($task->subDeliverable->deliverable->project->start_date)? date('d-m-Y',strtotime($task->subDeliverable->deliverable->project->start_date)):''}}
                        </li>
                        <li><strong>{{__('End Date')}} :</strong>
                            {{ isset($task->subDeliverable->deliverable->project->end_date)? date('d-m-Y',strtotime($task->subDeliverable->deliverable->project->end_date)):''}}
                        </li>
                        <li><strong>{{__('Budget')}} :</strong>
                            {{isset($task->subDeliverable->deliverable->project->budget)? systemMoneyFormat($task->subDeliverable->deliverable->project->budget) :''}}
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr class="text-center">
                        <th>Phase</th>
                        <th>Milestone</th>
                        <th>Task</th>
                        <th>Weightage</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Budget</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @if($task)
                    <tr>
                        <td>{{$task->subDeliverable->deliverable->name}}</td>
                        <td>{{$task->subDeliverable->name}}</td>
                        <td>{{$task->name}}</td>
                        <td class="text-center">{{$task->weightage}}</td>
                        <td>{{date('d-m-Y',strtotime($task->initiate_time_line))}}</td>
                        <td>{{date('d-m-Y',strtotime($task->end_time_line))}}</td>
                        <td class="text-right">{{systemMoneyFormat($task->budget)}}</td>
                        <td class="text-center">{{ucwords($task->status)}}</td>
                    </tr>
                    @endif
                </tbody>
            </table>

        </div>
    </div>
</div>