@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$data['title'])

@section('main-content')
<div class="main-content">
    <div class="main-content-inner">
        <div class="breadcrumbs ace-save-state" id="breadcrumbs">
            <ul class="breadcrumb">
                <li>
                    <i class="ace-icon fa fa-home home-icon"></i>
                    <a href="{{  route('pms.dashboard') }}">{{ __('Home') }}</a>
                </li>
                <li><a href="#">PMS</a></li>
                <li class="active">Accounts</li>
                <li class="active">{{ $data['title'] }}</li>
                <li class="top-nav-btn">
                    @can('entry-create')
                        @if(isset($data['entryTypes'][0]))
                        @foreach($data['entryTypes'] as $key => $entryType)
                            <a class="btn btn-sm btn-success pull-right ml-2" style="float: right" data-toggle="modal" data-target="#companyModal" onclick="$('#type').val('{{ $entryType->label }}')"><i class="las la-plus-circle"></i>&nbsp;{{ $entryType->name }}</a>
                        @endforeach
                        @endif
                    @endcan
                </li>
            </ul>
        </div>
        <entry-list :attributes="{{ json_encode($data) }}">
    </div>
</div>

<div class="modal fade" id="companyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <input type="hidden" name="type" id="type" value="">
                <div class="form-group">
                    <label for="unit_id"><strong>Choose Unit</strong></label>
                    <select name="unit_id" id="unit_id" class="form-control">
                        @if(!$data['units']->isEmpty())
                        @foreach($data['units'] as $key => $unit)
                            <option value="{{ $unit->hr_unit_id }}" data-company_id="{{$unit->company_id}}">{{ $unit->hr_unit_name }}</option>
                        @endforeach
                        @endif
                    </select>
                </div>
                <div class="form-group text-right">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="la la-times"></i>&nbsp;Close</button>
                    <button type="button" class="btn btn-success" onclick="window.open('{{ url('accounting/entries/create') }}?type='+$('#type').val()+'&unit='+$('#unit_id').val()+'&company='+$('#unit_id option:selected').data('company_id'), '_parent')">Proceed&nbsp;<i class="las la-arrow-alt-circle-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
<script type="text/javascript">
$(document).ready(function(){
    $('body').addClass('sidebar-main');
});
</script>
@endsection
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    .show-print{display: none;}
</style>
@endsection

{{--
@extends('accounting.backend.layouts.master-layout')
@section('title', config('app.name', 'laravel'). ' | '.$title)
@section('page-css')
<style type="text/css">
    .col-form-label{
        font-size: 14px;
        font-weight: 600;
    }
    .show-print{display: none;}
</style>
@include('yajra.css')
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
                <li><a href="#">PMS</a></li>
                <li class="active">Accounts</li>
                <li class="active">{{__($title)}}</li>
                <li class="top-nav-btn">
                    @can('entry-create')
                        @if(isset($entryTypes[0]))
                        @foreach($entryTypes as $key => $entryType)
                            <a class="btn btn-sm btn-success pull-right ml-2" style="float: right" data-toggle="modal" data-target="#companyModal" onclick="$('#type').val('{{ $entryType->label }}')"><i class="las la-plus-circle"></i>&nbsp;{{ $entryType->name }}</a>
                        @endforeach
                        @endif
                    @endcan
                </li>
            </ul>
        </div>

        <div class="page-content">
            <div class="panel panel-info mt-2 p-3">
                
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="companyModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <input type="hidden" name="type" id="type" value="">
                <div class="form-group">
                    <label for="unit_id"><strong>Choose Unit</strong></label>
                    <select name="unit_id" id="unit_id" class="form-control">
                        @if(!$units->isEmpty())
                        @foreach($units as $key => $unit)
                            <option value="{{ $unit->hr_unit_id }}" data-company_id="{{$unit->company_id}}">{{ $unit->hr_unit_name }}</option>
                        @endforeach
                        @endif
                    </select>
                </div>
                <div class="form-group text-right">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="la la-times"></i>&nbsp;Close</button>
                    <button type="button" class="btn btn-success" onclick="window.open('{{ url('accounting/entries/create') }}?type='+$('#type').val()+'&unit='+$('#unit_id').val()+'&company='+$('#unit_id option:selected').data('company_id'), '_parent')">Proceed&nbsp;<i class="las la-arrow-alt-circle-right"></i></button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('page-script')
@include('yajra.js')
<script src="{{ asset('assets/js/simple-print.min.js') }}"></script>
<script type="text/javascript">
    function getShortDetails(element) {
        $.dialog({
            title: (element.attr('data-entry-type'))+" Voucher #"+(element.attr('data-code')),
            content: "url:{{ url('accounting/entries') }}/"+(element.attr('data-id'))+"?short-details",
            animation: 'scale',
            columnClass: 'col-md-12',
            closeAnimation: 'scale',
            backgroundDismiss: true
        });
    }

    $(document).on('click','#printBtn',function()
    {
        var base_url = window.location.origin;
        var print = new SimplePrint({
            styles: [base_url + "/assets/css/bootstrap-5-2-0.css", base_url + "/assets/css/print/finance/journal.css"],
        });

        print.render(document.getElementById("printArea"));
    });
</script>
@include('accounting.backend.pages.approval-scripts')
@endsection
--}}