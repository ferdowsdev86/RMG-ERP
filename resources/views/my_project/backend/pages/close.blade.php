@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
    <style type="text/css">

    </style>
@endsection
@section('main-content')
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
                        <a href="{{ url('pms/my-project') }}" class="btn btn-sm btn-primary text-white" data-toggle="tooltip" title="List of Projects"> <i class="las la-undo">{{ __('Back') }}</i></a>
                    </li>
                </ul>
            </div>

            <div class="page-content">
                <div class="col-md-12">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            <form action="{{ url('pms/my-project/'.$project->id.'/close') }}" method="post" class="review-form">
                                @csrf
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <h5 class="text-dark mb-2"><strong><i class="lar la-hand-point-right"></i>&nbsp;&nbsp;Project Progress Information</strong> <button type="button" style="float: right;" class="btn btn-sm btn-success submit-button">
                                                <i class="las la-lock"></i>&nbsp;&nbsp;Close the Project
                                            </button></h5>
                                        <table class="table table-bordered">

                                            <tbody>
                                            <tr>
                                                <th>Indent No</th>
                                                <td>{{ isset($project->indent_no)?$project->indent_no:''}}
                                                </td>
                                            </tr>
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
                                                    @if(isset($project->scopes[0]))
                                                        @foreach($project->scopes as $values)
                                                            <li>{{$values->scope}}</li>
                                                        @endforeach
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>PM</th>
                                                <td>{{ isset($project->assignUser->name)?$project->assignUser->name:'' }}
                                                </td>
                                            </tr>

                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <h5 class="text-dark mb-2"><strong><i class="lar la-hand-point-right"></i>&nbsp;&nbsp;Project Phases</strong></h5>
                                        <table class="table table-striped table-bordered table-head" border="1">
                                            <thead>
                                            <tr class="text-center">
                                                <th style="width: 3%">{{__('#')}}</th>
                                                <th style="width: 20%">{{__('Phase Name')}}</th>
                                                <th style="width: 12%">{{__('Weightage')}}</th>
                                                <th style="width: 15%">{{__('Duration')}}</th>
                                                <th style="width: 10%">{{__('Budget')}}</th>
                                                <th style="width: 10%">{{__('Progress')}}</th>
                                                <th style="width: 30%">{{__('Milestones')}}</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @if($project->deliverables->count() > 0)
                                                @foreach($project->deliverables as $key => $phase)
                                                    <tr>
                                                        <td class="text-center">{{ $key+1 }}</td>
                                                        <td>{{ $phase->name }}</td>
                                                        <td class="text-center">{{ $phase->weightage }}</td>
                                                        <td>
                                                            <strong>{{ date('M jS, y', strtotime($phase->start_at)) }}</strong> to <strong>{{ date('M jS, y', strtotime($phase->end_at)) }}</strong>
                                                        </td>
                                                        <td class="text-right">{{ systemMoneyFormat($phase->budget) }}</td>
                                                        <td class="text-center">{{ $phase->status_at }}%</td>
                                                        <td class="text-left">
                                                            {{ $phase->subDeliverables->pluck('name')->implode(', ') }}
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @endif
                                            </tbody>
                                        </table>
                                    </div>

                                    {{-- <div class="col-md-12 mb-3">
                                        <h5 class="text-dark mb-2"><strong><i class="lar la-hand-point-right"></i>&nbsp;&nbsp;Project Goal Outcomes</strong></h5>
                                        <table class="table table-striped table-bordered table-head" border="1">
                                            <thead>
                                                <tr>
                                                    <th width="10%">Goal</th>
                                                    <th width="20%">Description</th>
                                                    <th width="20%">Expectation</th>
                                                    <th width="25%">Achievement</th>
                                                    <th width="5%">Ratings</th>
                                                    <th width="20%">Reviews</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @if($project->goals->count() > 0)
                                                @foreach($project->goals as $key => $goal)
                                                <tr>
                                                    <td>{{ $goal->goal }}</td>
                                                    <td>{{ $goal->description }}</td>
                                                    <td>{{ $goal->expectation }}</td>
                                                    <td>
                                                        <textarea name="achievements[{{ $goal->id }}]" class="form-control" style="height: 185px;resize: none"></textarea>
                                                    </td>
                                                    <td class="text-center">
                                                        @for($i=1;$i<=5;$i++)
                                                        <label style="cursor: pointer">
                                                            <input type="radio" name="ratings[{{ $goal->id }}]" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }} style="cursor: pointer">&nbsp;&nbsp;<strong>{{ $i }}</strong>
                                                        </label>
                                                        <br>
                                                        @endfor
                                                    </td>
                                                    <td>
                                                        <textarea name="reviews[{{ $goal->id }}]" class="form-control" style="height: 185px;resize: none"></textarea>
                                                    </td>
                                                </tr>
                                                @endforeach
                                                @endif
                                            </tbody>
                                        </table>
                                    </div> --}}
                                    <div class="col-md-12 mb-3">
                                        <button type="button" style="float:right" class="btn btn-sm btn-success submit-button">
                                            <i class="las la-lock"></i>&nbsp;&nbsp;Close the Project
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('page-script')
    <script src="{{asset('assets/js/all.js')}}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $('.submit-button').click(function(event) {
                swal({
                    title: "{{__('Are you sure to close the Project #'.$project->name.'?')}}",
                    text: "Once you Close this project, this project will not be available for any update or task modification.",
                    icon: "warning",
                    dangerMode: true,
                    buttons: {
                        cancel: true,
                        confirm: {
                            text: "Confirm",
                            value: true,
                            visible: true,
                            closeModal: true
                        },
                    },
                }).then((value) => {
                    if(value){
                        $('.review-form').submit();
                    }
                });
            });
        });
    </script>
@endsection
