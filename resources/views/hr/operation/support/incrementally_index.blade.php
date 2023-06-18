@extends('hr.layout')
@section('title', $type)
@section('main-content')
@push('css')
    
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
                <form action="{{ url('hr/operation/support-incremental') }}" type="get" class="form-horizontal needs-validation form" novalidate="novalidate">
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
                        
                        <div class="col-3">
                            <div class="form-group">
                              <button class="btn btn-primary nextBtn btn-lg pull-right" type="submit" id="unitFromBtn"><i class="fa fa-search"></i> Process</button>
                            </div>
                        </div>  
                    </div>
                </form>
            </div>
            

          </div>
        </div>
        
    </div>
</div>


@endsection
