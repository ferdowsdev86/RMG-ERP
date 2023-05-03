@extends('hr.layout')
@section('title', $type)
@section('main-content')
@push('css')
    <style>
        
    </style>
@endpush
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="#">Human Resource</a>
                </li>
                <li>
                    <a href="{{ url('hr/operation/support-process') }}">Operation</a>
                </li>
                <li class="active capitalize">{{ $type }}</li>
                <li class="top-nav-btn">
                    <a class="btn btn-outline-primary btn-sm pull-right" href="{{ url('hr/operation/support-process') }}"><i class="las la-sync-alt"></i> Process Activity</a>
                </li>
            </ul><!-- /.breadcrumb -->
        </div>

        <div class="panel panel-info">
          <div class="panel-body">
            <div class="data-indexing" id="data-indexing">
                <form role="form" method="post" action="{{ url('hr/operation/support-process-submit') }}" class="attendanceReport" id="attendanceReport" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        @if(!in_array($type, ['maternity-active']))
                        <div class="col-3">
                            <div class="form-group has-float-label has-required select-search-group">
                                <select name="unit" class="form-control capitalize select-search" id="unit" required="">
                                    @foreach($units as $key => $value)
                                    <option value="{{ $key }}" @if(isset(request()->unit) && request()->unit == $key) selected @endif>{{ $value }}</option>
                                    @endforeach
                                </select>
                              <label for="unit">Unit</label>
                            </div>
                        </div>
                        @endif
                        <input type="hidden" name="type" id="type" value="{{ $type }}">
                        @if(in_array($type, ['salary', 'holiday-roster', 'shift-issue', 'lefty-process', 'rocket-account']))
                        @php
                            if(in_array($type, ['holiday-roster'])){
                                $month = date('Y-m');
                                $min = $month;
                            }else{
                                $month = date('Y-m', strtotime('-1 month'));
                                $min = $month;
                            }
                            
                        @endphp
                        <input type="hidden" value="0" id="report-status">
                        <div class="col-3">
                            <div class="form-group has-float-label has-required">
                              <input type="month" class="report_date form-control" id="month" name="month_year" placeholder=" Month-Year"required="required" value="{{ $month }}" min="{{ $min }}" autocomplete="off" />
                              <label for="month">Month</label>
                            </div>
                        </div>
                        @else
                        <input type="hidden" value="1" id="report-status">
                        <div class="col-2">
                            <div class="form-group has-float-label has-required">
                              <input type="date" class="report_date form-control" id="from_date" name="from_date" placeholder="YYYY-MM-DD" max="{{ date('Y-m-d') }}"  required="required" value="{{ date('Y-m-d') }}" autocomplete="off" />
                              <label for="from_date">From Date</label>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="form-group has-float-label has-required">
                              <input type="date" class="report_date form-control" id="to_date" name="to_date" placeholder="YYYY-MM-DD"  max="{{ date('Y-m-d') }}" required="required" value="{{ date('Y-m-d') }}" autocomplete="off" />
                              <label for="to_date">To Date</label>
                            </div>
                        </div>
                        @endif
                        @if(in_array($type, ['rocket-account']))
                        <div class="col-3">
                            <div class="form-group has-float-label has-required">
                                <input type="file" class="form-control" style="line-height: 16px;" id="file_upload" name="file" required />
                                <label for="file_upload" >File Upload</label>
                            </div>
                            <a href="{{ url('/assets/excel/hr/sampleAddAccount.xlsx') }}" download>
                                Sample Download
                            </a>
                        </div>
                        @endif
                        <div class="col-3">
                            <div class="form-group">
                              <button type="submit" class="btn btn-primary nextBtn btn-lg pull-right" type="button" id="unitFromBtn"><i class="fa fa-search"></i> Process</button>
                            </div>
                        </div>  
                    </div>
                </form>
            </div>
            <div>
                @if ($message = Session::get('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{$message}}
                </div>
                @endif


                @if ($message = Session::get('error'))
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    {{$message}}
                </div>
                @endif
            </div>      

          </div>
        </div>
        
    </div>
</div>

@push('js')
<script>

</script>
@endpush
@endsection
