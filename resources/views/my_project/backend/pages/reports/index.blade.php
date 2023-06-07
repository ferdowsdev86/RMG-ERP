@extends('my_project.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')

@endsection
@section('main-content')
@php
    $deliverables = collect($project->deliverables)->sortBy('serial');
@endphp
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

                        @include('my_project.backend.layouts.options', ['project' => $project,'btn' => 'sm'])

                        <a href="{{ route('my_project.grid') }}" class="btn btn-sm btn-primary text-white"
                           data-toggle="tooltip" title="Project Grid View"> <i
                                    class="las la-border-all">{{ __('Grid View') }}</i></a>

                        <a href="{{ route('my_project.my-project.index') }}" class="btn btn-sm btn-primary text-white"
                           data-toggle="tooltip" title="Project List View"> <i
                                    class="las la-list-ul">{{ __('List View') }}</i></a>
                    </li>
                </ul>
            </div>
            <div class="page-content">
                <div class="">
                    <div class="panel panel-info">
                        <div class="panel-body">
                            <div class="card">
                                <div class="card-head text-center font-weight-bold text-uppercase h4">
                                    Overall Progress Summary
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered" width="100%">
                                        <thead>
                                        <tr>
                                            <th width="5%" class="text-center">SL</th>
                                            <th width="35%" class="text-center">Phase Name</th>
                                            <th width="15%" class="text-center">Phase Weight</th>
                                            <th width="15%" class="text-center">Total</th>
                                            <th width="15%" class="text-center">Present Progress</th>
                                            <th width="15%" class="text-center">Last Week's Progress</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td colspan="3" width="55%" class="p-0">
                                                <table width="100%" class="table table-striped m-0">
                                                    <tbody>
                                                    @foreach($deliverables as $key => $deliverable)
                                                        <tr>
                                                            <td width="5%" class="text-center">{{ $key+1 }}</td>
                                                            <td width="35%">{{ $deliverable->name }}</td>
                                                            <td width="15%"
                                                                class="text-center">{{ $deliverable->weightage }} (%)
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </td>
                                            <td width="15%"
                                                class="text-center">{{ $deliverables->sum('weightage') }} (%)
                                            </td>
                                            <td width="15%" class="text-center">
                                               
                                                    <a class="btn btn-default btn-block btn-xs">
                                                         {{ $projectProgress['done'] }} (%)
                                                    </a>
                                            </td>
                                            <td width="15%" class="text-center">
                                                {{ $lastWeekProgress?$lastWeekProgress->status_at:0 }} (%)
                                            </td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-head text-center font-weight-bold text-uppercase h4">
                                    Sanctioned Budget VS Incurred Cost
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered table-striped" width="100%">
                                        <thead>
                                        <tr class="text-center">
                                            <th width="5%">SL</th>
                                            <th>Phase Name</th>
                                            <th>Tentative Cost</th>
                                            <th>Section Amount</th>
                                            <th>Cost Incurred</th>
                                            <th>Consumed Fund</th>
                                            <th>Remaining Fund</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @php
                                            $consumedBudget = consumedBudget($project->id);
                                        @endphp
                                        @foreach($deliverables as $key => $deliverable)
                                            @php
                                                $deliverableWiseBudget = deliverableWiseBudget($project->id, $deliverable->id);
                                            @endphp
                                            <tr>
                                                <td class="text-center">{{ $key+1 }}</td>
                                                <td>{{ $deliverable->name }}</td>
                                                <td class="text-right">{{ number_format($deliverable->budget,2) }}</td>
                                                @if($key===0)
                                                    <td class="text-right"
                                                        rowspan="{{ $deliverables->count() }}">
                                                        {{ number_format($project->budget,2) }}</td>
                                                @endif
                                                <td class="text-right">{{ number_format($deliverableWiseBudget,2) }}</td>
                                                @if($key===0)
                                                    <td class="text-center"
                                                        rowspan="{{ $deliverables->count() }}">{!!
                                systemDoubleValue(($consumedBudget > 0 && $project->budget > 0 ? ($consumedBudget / $project->budget) : 0) * 100, 2) !!} (%)
                                                    </td>
                                                    <td class="text-center"
                                                        rowspan="{{ $deliverables->count() }}"> {!! systemDoubleValue(100 - (floatval(($consumedBudget > 0 && $project->budget > 0 ? ($consumedBudget / $project->budget) : 0)) * 100),2) !!} (%)
                                                    </td>
                                                @endif
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-head text-center font-weight-bold text-uppercase h4">
                                    Phase Progress Summary
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered table-striped" width="100%">
                                        <thead>
                                        <tr class="text-center">
                                            <th width="5%">SL</th>
                                            <th>Phase Name</th>
                                            <th>No. of Tasks</th>
                                            <th>Completed</th>
                                            <th>in progress</th>
                                            <th>Not Yet Started</th>
                                            <th>Progress</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($deliverables as $key => $deliverable)
                                            <tr>
                                                <td class="text-center">{{ $key+1 }}</td>
                                                <td>{{ $deliverable->name }}</td>
                                                @php
                                                    $tasks = 0;
                                                    $completed = 0;
                                                    $inprogress = 0;
                                                    $notStarted = 0;
                                                    foreach($deliverable->subDeliverables as $subDeliverable){
                                                        $tasks = $tasks + $subDeliverable->projectTasks->count();
                                                        $completed = $completed + $subDeliverable->projectTasks->where('status',
                                                            'done')->count();
                                                        $inprogress = $inprogress + $subDeliverable->projectTasks->where('status',
                                                            'processing')->count();$notStarted = $notStarted +
                                                        $subDeliverable->projectTasks->where('status', 'pending')->count();
                                                    }
                                                @endphp
                                                <td class="text-center">{{ $tasks }}</td>
                                                <td class="text-center">{{ $completed }}</td>
                                                <td class="text-center">{{ $inprogress }}</td>
                                                <td class="text-center">{{ $notStarted }}</td>
                                                <td class="text-center">{{ systemDoubleValue($deliverable->status_at,2) }}
                                                    (%)
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="card">
                                <div class="card-head text-center font-weight-bold text-uppercase h4">
                                    Days Comparison Between Plan VS Passed
                                </div>
                                <div class="card-body">
                                    <table class="table table-bordered table-striped" width="100%">
                                        <thead>
                                        <tr class="text-center">
                                            <th width="5%">SL</th>
                                            <th>Phase Name</th>
                                            <th>Planned Days</th>
                                            <th>Passed Days</th>
                                            <th>Remaining Days</th>
                                            <th>Remaining Days</th>
                                            <th>Remaining Works</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($deliverables as $key => $deliverable)
                                            @php
                                                $plannedDay = ((strtotime($deliverable->end_at) -
                                                    strtotime($deliverable->start_at))/ (24*60*60))+1;
                                                $passedDay = (round((time() - strtotime($deliverable->start_at))/ (24*60*60))+1) > 0?
                                                (round((time()- strtotime($deliverable->start_at))/ (24*60*60))+1):0;

                                                $remainingDay=(((strtotime($deliverable->end_at) -
                                                    strtotime($deliverable->start_at))/ (24*60*60))+1)-((round((time() -
                                                        strtotime($deliverable->start_at))/ (24*60*60))+1) > 0? (round((time() -
                                                        strtotime($deliverable->start_at))/ (24*60*60))+1):0);

                                                    $remainingWorks = (100 - $deliverable->status_at);
                                            @endphp
                                            <tr>
                                                <td class="text-center">{{ $key+1 }}</td>
                                                <td>{{ $deliverable->name }}</td>
                                                <td class="text-center">{!! $plannedDay !!}</td>

                                                <td class="text-center">{!! $passedDay !!}</td>
                                                <td class="text-center">{!! $remainingDay !!}</td>
                                                <td class="text-center">{!! round(($passedDay > 0 && $plannedDay > 0 ? ($passedDay/$plannedDay) : 0)*100>0?100-(($passedDay/$plannedDay)*100):100)!!}
                                                    (%)
                                                </td>
                                                <td class="text-center">{!! $remainingWorks==100? $remainingWorks: systemDoubleValue($remainingWorks,2) !!}
                                                    (%)
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
