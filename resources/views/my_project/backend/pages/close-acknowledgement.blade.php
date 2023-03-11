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
                        <a href="{{ url('pms/close-list') }}" class="btn btn-sm btn-primary text-white" data-toggle="tooltip" title="Closed Projects"> <i class="las la-undo">{{ __('Back') }}</i></a>
                    </li>
                </ul>
            </div>

            <div class="page-content">
                <div class="col-md-12">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            <form action="{{ url('pms/close-list/'.$project->id.'/acknowledge') }}" method="post" class="review-form">
                            @csrf
                                <div class="row">
                                    <div class="col-md-12 mb-3">
                                        <h5 class="text-dark mb-2"><strong><i class="lar la-hand-point-right"></i>&nbsp;&nbsp;Project Progress Information</strong> <button type="button" style="float: right;" class="btn btn-sm btn-success submit-button">
                                        <i class="las la-lock"></i>&nbsp;&nbsp;Acknowledge the Closing of the Project
                                    </button></h5>
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr class="text-center">
                                                    <th>Indent No</th>
                                                    <th>Project</th>
                                                    <th>Objective</th>
                                                    <th>Type</th>
                                                    <th>Timeline</th>
                                                    <th>Budget</th>
                                                    <th>Sponsor</th>
                                                    <th>PM</th>
                                                    <th>Phases</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td class="text-center">{{ $project->indent_no }}</td>
                                                    <td>{{ $project->name }}</td>
                                                    <td>{{ $project->project_objective }}</td>
                                                    <td>{{ isset($project->projectType->type) ? $project->projectType->type : '' }}</td>
                                                    <td>
                                                        <strong>{{ date('M jS, Y', strtotime($project->start_date)) }}</strong> to <strong>{{ date('M jS, Y', strtotime($project->end_date)) }}</strong>
                                                    </td>
                                                    <td class="text-right">{{ systemMoneyFormat($project->budget) }}</td>
                                                    <td>{{ isset($project->sponsor->name)?$project->sponsor->name:'' }}</td>
                                                    <td>{{ isset($project->assignUser->name)?$project->assignUser->name:'' }}</td>
                                                    <td>{{ $project->deliverables->pluck('name')->implode(', ') }}</td>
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
                                                    <th style="width: 12%">{{__('Weightage (%)')}}</th>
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
                                                    <td class="text-right">{{systemMoneyFormat($phase->budget)}}</td>
                                                    <td class="text-center">{{ $phase->status_at }}%</td>
                                                    <td class="text-right">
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
                                        <button type="button" style="float: right;" class="btn btn-sm btn-success submit-button">
                                        <i class="las la-lock"></i>&nbsp;&nbsp;Acknowledge the Closing of the Project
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
