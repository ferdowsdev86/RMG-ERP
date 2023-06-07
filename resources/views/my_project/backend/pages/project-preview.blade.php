@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
@endsection
@section('main-content')

<style type="text/css">
    h5 {
        color: black !important;
    }
</style>

<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li>
                    <a href="{{route('my_project.grid')}}">PMD</a>
                </li>
                <li class="active">{{__($title)}}</li>

                <li class="top-nav-btn">
                    @include('my_project.backend.layouts.options', [
                        'project' => $project,
                        'btn' => 'sm'
                    ])

                    <a href="{{ route('my_project.status', $project->id) }}" class="btn btn-sm btn-primary text-white"
                            data-toggle="tooltip" title="Project Grid View"> <i class="las la-undo">{{ __('Back') }}</i></a>
                </li>
            </ul>
        </div>
                <div class="page-content">
                    <div class="">
                        <div class="panel panel-info deliverableView">
                            <div class="panel-body">
                                <div class="col-md-12">
                                    <div class="panel panel-info">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel-body">
                                                    <h5 class="h5 mb-2">
                                                        @can('project-manage-create')
                                                        @if($project->status === "waiting_for_submit")
                                                        <a href="{{ route('my_project.project-submit',$project->id) }}"
                                                            data-toggle="tooltip" title="Submit project for approval"
                                                            class="btn btn-sm btn-info text-white float-right"
                                                            data-original-title="Submit project for approval">
                                                            <i class="las la-paper-plane projectSubmitBtn"></i>Submit Project
                                                            for Approval
                                                        </a>
                                                        @endif
                                                        @endcan
                                                    </h5>
                                                </div>
                                                <hr>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="panel-heading">
                                                    <h5 class="h5"># Project Declare</h5>
                                                </div>
                                                <table class="table table-bordered ">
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
                                                            <th>Project Weightage</th>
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
                                                                @if(isset($project->scopes[0]))
                                                                @foreach($project->scopes as $values)
                                                                    <li>{{$values->scope}}</li>
                                                                @endforeach
                                                                @endif
                                                            </td>
                                                        </tr>
                                                        
                                                    </tbody>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="panel-heading">
                                                    <h5 class="h5"># Project Details</h5>
                                                </div>
                                                <table class="table table-bordered ">
                                                    <tbody>
                                                        <tr>
                                                            <th width="30%">Final Asset</th>
                                                            <td>
                                                                {{ isset($project->finalAsset->name) ? $project->finalAsset->name.' '.getProductAttributesFaster($project->finalAsset) : '' }}
                                                            </th>
                                                        </tr>
                                                        <tr>
                                                            <th width="30%">Lead Department</th>
                                                            <td>{{isset($project->leadDepartments->hr_department_name)?$project->leadDepartments->hr_department_name:''}}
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
                                                        
                                                        @if(isset($project->assignUser->id))
                                                        <tr>
                                                            <th>Project Manager</th>
                                                            <td>
                                                               {{ $project->assignUser->name }}
                                                            </td>
                                                        </tr>
                                                        @endif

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

                                        </div>


                                        <div class="panel-heading">
                                            <h5 class="h5"># Phases</h5>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table table-bordered ">
                                                <thead>
                                                    <tr class="text-center">
                                                        <th>#</th>
                                                        <th>Phase Name</th>
                                                        <th>Weightage (%) </th>
                                                        <th>Start At</th>
                                                        <th>End At</th>
                                                        <th>Budget</th>
                                                        <th>Progress</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    @if(collect($project->deliverables)->sortBy('serial')->count() > 0)
                                                    @php
                                                    $totalBudget = 0;
                                                    @endphp
                                                    @foreach(collect($project->deliverables)->sortBy('serial') as $key=>$item)

                                                    <tr>
                                                        <td class="text-center">{{$key+1}}</td>
                                                        <td>{{$item->name}}</td>
                                                        <td class="text-center">{{$item->weightage}}</td>
                                                        <td class="text-center">{{date('d-m-Y',strtotime($item->start_at))}}
                                                        </td>
                                                        <td class="text-center">{{date('d-m-Y',strtotime($item->end_at))}}</td>
                                                        <td class="text-right">{{systemMoneyFormat($item->budget)}}</td>
                                                        <td class="text-center">
                                                            {{ $item->status_at }}%
                                                        </td>
                                                    </tr>

                                                    @php
                                                    $totalBudget += $item->budget;
                                                    @endphp

                                                    @endforeach
                                                    <tr>
                                                        <td colspan="5" class="text-right">Total</td>
                                                        <td colspan="" class="text-right">{{ systemMoneyFormat($totalBudget) }}
                                                        </td>
                                                        <td></td>
                                                    </tr>

                                                    @endif
                                                </tbody>
                                            </table>

                                        </div>
                                        {{-- <div class="panel-heading">
                                            <h5 class="h5"># Goals</h5>
                                        </div>
                                        <table class="table table-bordered ">
                                            <thead>
                                                <tr>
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
                                        </table> --}}

                                        <div class="panel-body">
                                            <hr>
                                            <h5 class="h5">
                                                @can('project-manage-create')
                                                @if($project->status === "waiting_for_submit")
                                                <a href="{{ route('my_project.project-submit',$project->id) }}"
                                                    data-toggle="tooltip" title="Submit project for approval"
                                                    class="btn btn-sm btn-info text-white float-right mb-2"
                                                    data-original-title="Submit project for approval">
                                                    <i class="las la-paper-plane projectSubmitBtn"></i>Submit Project for
                                                    Approval
                                                </a>
                                                @endif
                                                @endcan
                                            </h5>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endsection
        @section('page-script')
        @endsection